<?php
declare(strict_types=1);

$pageTitle = 'Home';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <p class="eyebrow">A little more breathing room</p>
                <h1>Come home to <span>clean.</span></h1>
                <p class="hero-lead">Thoughtful, reliable cleaning for the spaces where life happens. We take care of the details, so you can get back to what matters.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="services.php">Explore our services</a>
                    <a class="text-link" href="contact.php">Get in touch <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="trust-note"><span class="trust-dot" aria-hidden="true"></span> Friendly local team. Care in every corner.</div>
            </div>
            <div class="hero-art" role="img" aria-label="Illustration of a bright, freshly cleaned living room">
                <div class="sun-shape"></div>
                <div class="plant plant-one"><i></i><i></i><i></i><b></b></div>
                <div class="window"><span></span><span></span><span></span><span></span></div>
                <div class="sofa"><div class="sofa-back"></div><div class="sofa-seat"></div><div class="sofa-arm left"></div><div class="sofa-arm right"></div><div class="sofa-leg left"></div><div class="sofa-leg right"></div><div class="cushion"></div></div>
                <div class="sparkle sparkle-one" aria-hidden="true">✦</div>
                <div class="sparkle sparkle-two" aria-hidden="true">✧</div>
                <div class="art-caption">A fresh start, every time.</div>
            </div>
        </div>
    </section>

    <section class="intro-section section-pad">
        <div class="container intro-grid">
            <div>
                <p class="eyebrow">The Prime Cleaners difference</p>
                <h2>More than tidy.<br><span>It feels like home.</span></h2>
            </div>
            <p class="intro-text">We believe a clean space can change the way a day feels. Our team brings dependable service, a gentle touch, and a checklist made for your home—not somebody else’s.</p>
        </div>
    </section>

    <section class="service-preview section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">How we can help</p>
                    <h2>Care that fits your life</h2>
                </div>
                <a class="text-link" href="services.php">See all services <span aria-hidden="true">&rarr;</span></a>
            </div>
            <div class="card-grid">
                <article class="service-card">
                    <span class="card-number">01</span>
                    <h3>Home cleaning</h3>
                    <p>Regular or one-off visits to keep your favourite place feeling its best.</p>
                    <a href="services.php" aria-label="Learn more about home cleaning">Learn more <span aria-hidden="true">&rarr;</span></a>
                </article>
                <article class="service-card">
                    <span class="card-number">02</span>
                    <h3>Deep refresh</h3>
                    <p>A little extra attention for the corners, surfaces, and spaces that need it.</p>
                    <a href="services.php" aria-label="Learn more about deep refresh cleaning">Learn more <span aria-hidden="true">&rarr;</span></a>
                </article>
                <article class="service-card">
                    <span class="card-number">03</span>
                    <h3>Move-in / move-out</h3>
                    <p>Step into your next chapter with a clean, welcoming space.</p>
                    <a href="services.php" aria-label="Learn more about move-in and move-out cleaning">Learn more <span aria-hidden="true">&rarr;</span></a>
                </article>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-inner">
            <div>
                <p class="eyebrow">Ready for a fresh start?</p>
                <h2>Let’s make room for your day.</h2>
            </div>
            <a class="button button-light" href="contact.php">Talk to our team</a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
