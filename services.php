<?php
declare(strict_types=1);

$pageTitle = 'Services';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">A clean that works for you</p>
            <h1>Make space for<br><span>what matters.</span></h1>
            <p>Choose the kind of help that suits your home and your schedule. We’ll take care of the details together.</p>
        </div>
    </section>

    <section class="section-pad services-list-section">
        <div class="container">
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <?= renderServiceCard($service) ?>
                <?php endforeach; ?>
            </div>
            <div class="service-note">
                <p>Every home is different. We’ll confirm the details and agree what’s included before your visit.</p>
                <a class="button button-primary" href="contact.php">Ask about a clean</a>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
