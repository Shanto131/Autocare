<?php
/**
 * Home page.
 *
 * @var array $services Up to six services (service_name, description, price, icon)
 */
?>
<!-- Big photo banner -->
<section class="lux-hero mb-5">
    <div class="lux-hero-image" role="img" aria-label="Luxury performance car in a premium automotive studio"></div>
    <div class="lux-hero-overlay"></div>

    <div class="lux-hero-content">
        <p class="lux-eyebrow"><span></span> THE AUTOCARE EXPERIENCE</p>
        <h1>Precision care.<br><em>Exceptional journeys.</em></h1>
        <p class="lux-hero-copy">
            A more considered way to care for your vehicle. Book with confidence,
            follow every stage and keep your service history in one place.
        </p>

        <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-autocare btn-lg" href="<?= e(url('/register.php')) ?>">Book your service <span aria-hidden="true">↗</span></a>
            <a class="btn btn-lux-outline btn-lg" href="<?= e(url('/services.php')) ?>">Explore services</a>
        </div>

        <div class="lux-hero-note"><span class="lux-note-line"></span> YOUR VEHICLE. OUR RESPONSIBILITY.</div>
    </div>

    <div class="lux-hero-index"><strong>01</strong><span> / 03</span></div>
</section>

<!-- Welcome text -->
<section class="lux-intro mb-5">
    <div class="row g-4 align-items-end">
        <div class="col-lg-6">
            <p class="lux-section-kicker">WELCOME TO AUTOCARE</p>
            <h2 class="lux-heading">Automotive care,<br><em>elevated.</em></h2>
        </div>
        <div class="col-lg-6">
            <p class="lux-lead mb-0">
                From the first appointment to the final service record, AUTOCARE brings
                customers, mechanics and administrators together through one organised experience.
            </p>
        </div>
    </div>
</section>

<!-- Photo gallery -->
<section class="lux-gallery mb-5" aria-label="Automotive service photography">
    <figure class="lux-gallery-main">
        <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1400&q=85"
             alt="Professional mechanic working in an automotive workshop" loading="lazy">
        <figcaption><span>01</span> Craftsmanship in every detail</figcaption>
    </figure>
    <figure>
        <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=900&q=85"
             alt="Vehicle maintenance in a modern garage" loading="lazy">
        <figcaption><span>02</span> Thoughtful maintenance</figcaption>
    </figure>
    <figure>
        <img src="https://images.unsplash.com/photo-1504222490345-c075b6008014?auto=format&fit=crop&w=900&q=85"
             alt="Close-up detail of a vehicle wheel" loading="lazy">
        <figcaption><span>03</span> Precision at every turn</figcaption>
    </figure>
</section>

<!-- Services from the database -->
<section class="mb-5 lux-services-section">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="lux-section-kicker">CURATED VEHICLE CARE</p>
            <h2 class="lux-heading lux-heading-small mb-0">Services designed around you.</h2>
        </div>
        <a href="<?= e(url('/services.php')) ?>" class="lux-text-link">Discover all services <span aria-hidden="true">↗</span></a>
    </div>

    <?php if ($services): ?>
        <div class="row g-3">
            <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="card lux-service-card h-100">
                        <div class="card-body">
                            <div class="lux-service-top">
                                <span class="lux-service-icon" aria-hidden="true"><?= e($service['icon']) ?></span>
                                <span class="lux-service-number">AUTOCARE / SERVICE</span>
                            </div>

                            <h3 class="h5 mt-4"><?= e($service['service_name']) ?></h3>
                            <p class="mb-4"><?= e($service['description'] ?: 'Professional vehicle service to help keep you moving.') ?></p>

                            <div class="lux-service-bottom">
                                <strong><?= e(formatCurrency($service['price'])) ?></strong>
                                <span>Starting service price</span>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Our service catalogue is being updated. Please check again soon.</div>
    <?php endif; ?>
</section>

<!-- "The AUTOCARE standard" -->
<section class="lux-promise mb-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-5">
            <p class="lux-section-kicker">THE AUTOCARE STANDARD</p>
            <h2 class="lux-heading lux-heading-light">Confidence in<br><em>every kilometre.</em></h2>
            <p class="lux-promise-copy">A connected service experience built around clarity, care and accountability.</p>
        </div>
        <div class="col-lg-7">
            <div class="lux-promise-grid">
                <article>
                    <span>01</span>
                    <h3>Effortless booking</h3>
                    <p>Choose your vehicle, service and preferred appointment time.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Clear progress</h3>
                    <p>Follow appointment updates as your service moves forward.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Service history</h3>
                    <p>Keep completed service information connected to your vehicle.</p>
                </article>
                <article>
                    <span>04</span>
                    <h3>One connected team</h3>
                    <p>Customers, mechanics and administrators work through one system.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- Call to action -->
<section class="lux-final-cta mb-4">
    <div>
        <p class="lux-section-kicker">YOUR NEXT JOURNEY STARTS HERE</p>
        <h2 class="lux-heading lux-heading-small mb-2">Give your vehicle the attention it deserves.</h2>
        <p class="mb-0">Create your account and arrange your next service with AUTOCARE.</p>
    </div>
    <a class="btn btn-autocare btn-lg" href="<?= e(url('/register.php')) ?>">Get started <span aria-hidden="true">↗</span></a>
</section>
