<?php
declare(strict_types=1);

$pageTitle = 'Service details';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = $_GET['slug'] ?? '';
$service = null;

if (is_string($slug)) {
    foreach ($services as $item) {
        if ($item['slug'] === $slug) {
            $service = $item;
            $pageTitle = $item['title'];
            break;
        }
    }
}

if ($service === null) {
    http_response_code(404);
    $pageTitle = 'Service not found';
}

require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <?php if ($service !== null): ?>
        <section class="page-hero">
            <div class="container page-hero-inner">
                <p class="eyebrow">Service details</p>
                <h1><?= e($service['icon']) ?> <?= e($service['title']) ?></h1>
                <p><?= e($service['description']) ?></p>
            </div>
        </section>
        <section class="section-pad">
            <div class="container service-detail">
                <div>
                    <p class="eyebrow">A fresh space, made simple</p>
                    <h2>Thoughtful care for your space.</h2>
                    <p><?= e($service['description']) ?> We’ll confirm the details and agree what’s included before your visit.</p>
                </div>
                <aside class="contact-card">
                    <p class="eyebrow">Starting from</p>
                    <p class="detail-price"><?= e(formatPrice($service['price'])) ?></p>
                    <p>Get in touch and we’ll help plan a clean that suits your needs.</p>
                    <a class="button button-primary" href="contact.php">Ask about this service</a>
                </aside>
            </div>
        </section>
    <?php else: ?>
        <section class="page-hero">
            <div class="container page-hero-inner">
                <p class="eyebrow">Oops, we can’t find that service</p>
                <h1>That service isn’t here.</h1>
                <p>Please check the link or browse our available cleaning services.</p>
                <a class="button button-primary" href="services.php">Browse services</a>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
