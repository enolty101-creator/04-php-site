<?php
declare(strict_types=1);

session_start();

$pageTitle = 'Contact';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'service' => '',
    'message' => '',
];

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$showSuccess = ($_GET['sent'] ?? '') === '1'
    && ($_SESSION['contact_success'] ?? false) === true;
if ($showSuccess) {
    unset($_SESSION['contact_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $default) {
        $submittedValue = $_POST[$field] ?? '';
        if (!is_string($submittedValue)) {
            $values[$field] = '';
            $errors[$field] = 'Please enter a valid value.';
            continue;
        }

        $values[$field] = trim($submittedValue);
    }

    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken)) {
        $errors['csrf_token'] = 'Your session could not be verified. Please try again.';
    }

    if (!isset($errors['name']) && $values['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    }

    if (!isset($errors['email'])) {
        if ($values['email'] === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        }
    }

    if (!isset($errors['service'])) {
        $serviceSlugs = array_column($services, 'slug');
        if ($values['service'] === '') {
            $errors['service'] = 'Please choose a service.';
        } elseif (!in_array($values['service'], $serviceSlugs, true)) {
            $errors['service'] = 'Please choose one of the listed services.';
        }
    }

    if (!isset($errors['message'])) {
        $messageLength = mb_strlen($values['message'], 'UTF-8');
        if ($messageLength < 10 || $messageLength > 1000) {
            $errors['message'] = 'Your message must be between 10 and 1000 characters.';
        }
    }

    if ($errors === []) {
        $storageDirectory = __DIR__ . '/storage';
        if ((!is_dir($storageDirectory) && !@mkdir($storageDirectory, 0750, true))
            || !is_dir($storageDirectory)
        ) {
            error_log('Contact form could not create the storage directory.');
            http_response_code(500);
            $errors['_form'] = 'We could not save your message right now. Please try again later.';
        } else {
            $submission = [
                'timestamp' => date(DATE_ATOM),
                'name' => $values['name'],
                'email' => $values['email'],
                'phone' => $values['phone'],
                'service' => $values['service'],
                'message' => $values['message'],
            ];
            $jsonLine = json_encode(
                $submission,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            ) . PHP_EOL;
            $bytesWritten = @file_put_contents(
                $storageDirectory . '/messages.jsonl',
                $jsonLine,
                FILE_APPEND | LOCK_EX
            );

            if ($bytesWritten === false) {
                error_log('Contact form could not append a message to the storage file.');
                http_response_code(500);
                $errors['_form'] = 'We could not save your message right now. Please try again later.';
            } else {
                $_SESSION['contact_success'] = true;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: contact.php?sent=1', true, 303);
                exit;
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">We’re happy to help</p>
            <h1>Let’s talk about<br><span>your space.</span></h1>
            <p>Tell us what you’re looking for and we’ll help you find the right kind of clean.</p>
        </div>
    </section>

    <section class="section-pad contact-section">
        <div class="container contact-grid">
            <div class="contact-copy">
                <p class="eyebrow">Get in touch</p>
                <h2>We’d love to hear from you.</h2>
                <p>For questions, service details, or to talk through what your home needs, send us a message. We’ll get back to you as soon as we can.</p>
                <a class="contact-email" href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>
            </div>
            <div class="contact-form-card">
                <h2>Send us a message</h2>
                <?php if ($showSuccess): ?>
                    <p class="form-alert form-alert-success" role="status">Thanks for reaching out. Your message has been sent.</p>
                <?php endif; ?>
                <?php if (isset($errors['_form'])): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($errors['_form']) ?></p>
                <?php endif; ?>
                <?php if (isset($errors['csrf_token'])): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($errors['csrf_token']) ?></p>
                <?php endif; ?>

                <form action="contact.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                    <div class="form-field">
                        <label for="name">Name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            value="<?= e($values['name']) ?>"
                            required
                            <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
                        >
                        <?php if (isset($errors['name'])): ?>
                            <p class="field-error" id="name-error"><?= e($errors['name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            value="<?= e($values['email']) ?>"
                            required
                            <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>
                        >
                        <?php if (isset($errors['email'])): ?>
                            <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="phone">Phone <span class="optional">(optional)</span></label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            autocomplete="tel"
                            value="<?= e($values['phone']) ?>"
                            <?= isset($errors['phone']) ? 'aria-invalid="true" aria-describedby="phone-error"' : '' ?>
                        >
                        <?php if (isset($errors['phone'])): ?>
                            <p class="field-error" id="phone-error"><?= e($errors['phone']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="service">Service</label>
                        <select
                            id="service"
                            name="service"
                            required
                            <?= isset($errors['service']) ? 'aria-invalid="true" aria-describedby="service-error"' : '' ?>
                        >
                            <option value="">Choose a service</option>
                            <?php foreach ($services as $service): ?>
                                <option
                                    value="<?= e($service['slug']) ?>"
                                    <?= $values['service'] === $service['slug'] ? 'selected' : '' ?>
                                ><?= e($service['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['service'])): ?>
                            <p class="field-error" id="service-error"><?= e($errors['service']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="message">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            minlength="10"
                            maxlength="1000"
                            required
                            <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>
                        ><?= e($values['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <p class="field-error" id="message-error"><?= e($errors['message']) ?></p>
                        <?php endif; ?>
                    </div>

                    <button class="button button-primary" type="submit">Send message</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
