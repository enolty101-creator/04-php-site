<?php
declare(strict_types=1);

session_start();

$pageTitle = 'Messages';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$isAuthenticated = ($_SESSION['messages_authenticated'] ?? false) === true;
$authError = '';
$storageError = '';
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken)) {
        $authError = 'Your session could not be verified. Please try again.';
    } elseif ($isAuthenticated && ($_POST['action'] ?? '') === 'logout') {
        unset($_SESSION['messages_authenticated']);
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: messages.php', true, 303);
        exit;
    } elseif (!$isAuthenticated) {
        $password = $_POST['password'] ?? '';
        if (is_string($password) && hash_equals($messagesPassword, $password)) {
            session_regenerate_id(true);
            $_SESSION['messages_authenticated'] = true;
            header('Location: messages.php', true, 303);
            exit;
        }

        $authError = 'The password was not correct. Please try again.';
    } else {
        $authError = 'That request could not be processed.';
    }

    $isAuthenticated = ($_SESSION['messages_authenticated'] ?? false) === true;
}

if ($isAuthenticated) {
    $messagesFile = __DIR__ . '/storage/messages.jsonl';

    if (is_file($messagesFile)) {
        $fileHandle = @fopen($messagesFile, 'rb');
        if ($fileHandle === false) {
            error_log('Messages page could not open the contact submissions file.');
            http_response_code(500);
            $storageError = 'Saved messages could not be read right now.';
        } elseif (!@flock($fileHandle, LOCK_SH)) {
            error_log('Messages page could not lock the contact submissions file for reading.');
            fclose($fileHandle);
            http_response_code(500);
            $storageError = 'Saved messages could not be read right now.';
        } else {
            $lineNumber = 0;
            while (($line = fgets($fileHandle)) !== false) {
                $lineNumber++;
                if (trim($line) === '') {
                    continue;
                }

                try {
                    $record = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException $exception) {
                    error_log('Invalid JSON in contact submissions file at line ' . $lineNumber . '.');
                    http_response_code(500);
                    $storageError = 'One or more saved messages could not be read.';
                    continue;
                }

                $requiredFields = ['timestamp', 'name', 'email', 'phone', 'service', 'message'];
                $validRecord = is_array($record);
                foreach ($requiredFields as $field) {
                    if (!is_array($record) || !isset($record[$field]) || !is_string($record[$field])) {
                        $validRecord = false;
                        break;
                    }
                }

                $sortTimestamp = $validRecord ? strtotime($record['timestamp']) : false;
                if (!$validRecord || $sortTimestamp === false) {
                    error_log('Invalid contact submission record at line ' . $lineNumber . '.');
                    http_response_code(500);
                    $storageError = 'One or more saved messages could not be read.';
                    continue;
                }

                $record['_sort_timestamp'] = $sortTimestamp;
                $messages[] = $record;
            }

            if (!feof($fileHandle)) {
                error_log('Messages page encountered an error while reading the contact submissions file.');
                http_response_code(500);
                $storageError = 'Saved messages could not be read completely.';
            }

            flock($fileHandle, LOCK_UN);
            fclose($fileHandle);
        }
    } elseif (file_exists($messagesFile)) {
        error_log('Messages page found an invalid contact submissions path.');
        http_response_code(500);
        $storageError = 'Saved messages could not be read right now.';
    }

    usort(
        $messages,
        static fn (array $first, array $second): int => $second['_sort_timestamp'] <=> $first['_sort_timestamp']
    );
}

$serviceLabels = array_column($services, 'title', 'slug');
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">Private inbox</p>
            <h1>Contact <span>messages.</span></h1>
            <p>Review the submissions sent through the Prime Cleaners contact form.</p>
        </div>
    </section>

    <section class="section-pad messages-section">
        <div class="container">
            <?php if (!$isAuthenticated): ?>
                <div class="messages-login">
                    <h2>Sign in to view messages</h2>
                    <p>This page is for local learning use. Enter the password configured in <code>includes/config.php</code>.</p>
                    <?php if ($authError !== ''): ?>
                        <p class="form-alert form-alert-error" role="alert"><?= e($authError) ?></p>
                    <?php endif; ?>
                    <form action="messages.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <div class="form-field">
                            <label for="password">Password</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" required>
                        </div>
                        <button class="button button-primary" type="submit">View messages</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="messages-heading">
                    <div>
                        <p class="eyebrow">Submissions</p>
                        <h2>Contact inbox <span class="count-badge"><?= e((string) count($messages)) ?></span></h2>
                    </div>
                    <form action="messages.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="logout">
                        <button class="button button-primary" type="submit">Log out</button>
                    </form>
                </div>

                <?php if ($authError !== ''): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($authError) ?></p>
                <?php endif; ?>
                <?php if ($storageError !== ''): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($storageError) ?></p>
                <?php endif; ?>

                <div class="messages-table-wrap">
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th scope="col">Received</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Service</th>
                                <th scope="col">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($messages === []): ?>
                                <tr><td class="empty-messages" colspan="6">There are no messages yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($messages as $message): ?>
                                    <?php $serviceLabel = $serviceLabels[$message['service']] ?? $message['service']; ?>
                                    <tr>
                                        <td><?= e($message['timestamp']) ?></td>
                                        <td><?= e($message['name']) ?></td>
                                        <td><?= e($message['email']) ?></td>
                                        <td><?= e($message['phone'] !== '' ? $message['phone'] : '—') ?></td>
                                        <td><?= e($serviceLabel) ?></td>
                                        <td class="message-cell"><?= e($message['message']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
