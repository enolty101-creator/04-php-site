<?php
declare(strict_types=1);

$pageTitle = 'About';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero">
        <div class="container page-hero-inner">
            <p class="eyebrow">A team that cares</p>
            <h1>Good people.<br><span>Thoughtful cleaning.</span></h1>
            <p>We started Prime Cleaners with a simple idea: looking after a space should feel personal, dependable, and easy.</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container story-grid">
            <div class="story-art" role="img" aria-label="A sunlit green leaf representing a fresh, cared-for home">
                <div class="leaf-shape"><span></span></div>
                <div class="story-art-label">Care in every detail</div>
            </div>
            <div class="story-copy">
                <p class="eyebrow">Our story</p>
                <h2>Clean spaces, kinder days.</h2>
                <p>Life gets busy. We’re here to make one part of it feel lighter. Our small, friendly team takes time to understand what matters to you and treats every home with respect.</p>
                <p>From the first hello to the final check, we aim to make the whole experience feel straightforward and reassuring. No fuss—just considered care and a space you can enjoy.</p>
                <a class="button button-primary" href="contact.php">Say hello</a>
            </div>
        </div>
    </section>

    <section class="team-section section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Meet the people behind the polish</p>
                    <h2>A friendly face, every visit</h2>
                </div>
            </div>
            <div class="team-grid">
                <?php foreach ($team as $member): ?>
                    <article class="team-card">
                        <span class="team-initial" aria-hidden="true"><?= e(strtoupper(substr($member['name'], 0, 1))) ?></span>
                        <h3><?= e($member['name']) ?></h3>
                        <p class="team-role"><?= e($member['role']) ?></p>
                        <p><?= e($member['bio']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="values-section section-pad">
        <div class="container">
            <div class="section-heading centered">
                <div>
                    <p class="eyebrow">What matters to us</p>
                    <h2>The little things add up</h2>
                </div>
            </div>
            <div class="card-grid">
                <article class="value-card"><span class="value-icon" aria-hidden="true">01</span><h3>Dependable</h3><p>Clear communication and care you can count on, visit after visit.</p></article>
                <article class="value-card"><span class="value-icon" aria-hidden="true">02</span><h3>Considerate</h3><p>We respect your routines, your belongings, and the way you like things done.</p></article>
                <article class="value-card"><span class="value-icon" aria-hidden="true">03</span><h3>Thorough</h3><p>We pay attention to the details that make a clean feel truly complete.</p></article>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
