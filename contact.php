<?php
$pageTitle = 'Contact';
require_once __DIR__ . '/includes/config.php';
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
                <p>For questions, service details, or to talk through what your home needs, send us an email. We’ll get back to you as soon as we can.</p>
                <a class="contact-email" href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?></a>
            </div>
            <aside class="contact-card">
                <span class="contact-card-icon" aria-hidden="true">✉</span>
                <h3>A good place to start</h3>
                <p>Let us know which service you’re interested in, a little about your space, and when you’d like us to visit.</p>
                <a class="button button-primary" href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>">Email our team</a>
                <p class="small-note">This link opens your default email app.</p>
            </aside>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
