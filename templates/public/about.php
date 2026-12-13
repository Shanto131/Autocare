<?php
/**
 * About page.
 */
?>
<!-- Photo banner -->
<section class="lux-about-hero mb-5">
    <div class="lux-about-photo" role="img" aria-label="Premium vehicle in a modern automotive studio"></div>
    <div class="lux-about-shade"></div>

    <div class="lux-about-hero-content">
        <p class="lux-eyebrow"><span></span> THE STORY BEHIND THE SERVICE</p>
        <h1>Driven by care.<br><em>Defined by detail.</em></h1>
        <p>A considered vehicle service experience that brings people, vehicles and service information together.</p>
    </div>
</section>

<!-- Who we are -->
<section class="row g-4 align-items-center mb-5 lux-about-story">
    <div class="col-lg-6">
        <p class="lux-section-kicker">WHO WE ARE</p>
        <h2 class="lux-heading">A smarter standard<br><em>for vehicle care.</em></h2>
        <p class="lux-lead">
            AUTOCARE is a vehicle service management platform designed to make
            service coordination easier and more transparent.
        </p>
        <p class="lux-body-copy">
            Customers can keep vehicle details together, request appointments and review service history.
            Mechanics can manage assigned jobs, while administrators coordinate the service catalogue,
            users and appointments. Each role has a clear place in one connected workflow.
        </p>
    </div>
    <div class="col-lg-6">
        <div class="lux-about-image">
            <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=85"
                 alt="Automotive technician carefully servicing a vehicle" loading="lazy">
            <span>CARE THAT GOES THE EXTRA MILE</span>
        </div>
    </div>
</section>

<!-- Our principles -->
<section class="mb-5">
    <div class="mb-4">
        <p class="lux-section-kicker">WHAT GUIDES US</p>
        <h2 class="lux-heading lux-heading-small">Our principles, in practice.</h2>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <article class="lux-value-card h-100">
                <span>01 / RESPONSIBILITY</span>
                <h3>Care with purpose.</h3>
                <p>Keep service information organised and make each step clear to the people involved.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="lux-value-card h-100">
                <span>02 / TRANSPARENCY</span>
                <h3>Clarity at every stage.</h3>
                <p>Make appointment status, service details and completed records easier to follow.</p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="lux-value-card h-100">
                <span>03 / TEAMWORK</span>
                <h3>Better, together.</h3>
                <p>Connect customers, mechanics and administrators through role-based tools.</p>
            </article>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="lux-process mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <p class="lux-section-kicker">A SIMPLE PROCESS</p>
            <h2 class="lux-heading lux-heading-light lux-heading-small">From booking<br>to road-ready.</h2>
        </div>
        <div class="col-lg-8">
            <div class="lux-process-step">
                <span>01</span>
                <div>
                    <h3>Register your vehicle</h3>
                    <p>Add your vehicle details to your customer account.</p>
                </div>
            </div>
            <div class="lux-process-step">
                <span>02</span>
                <div>
                    <h3>Request a service</h3>
                    <p>Select a service and submit an appointment request.</p>
                </div>
            </div>
            <div class="lux-process-step">
                <span>03</span>
                <div>
                    <h3>Follow the progress</h3>
                    <p>Check appointment updates and review completed service records.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to action -->
<section class="lux-final-cta mb-4">
    <div>
        <p class="lux-section-kicker">READY FOR THE ROAD AHEAD?</p>
        <h2 class="lux-heading lux-heading-small mb-2">Your vehicle deserves considered care.</h2>
        <p class="mb-0">Explore the available services or create your AUTOCARE account.</p>
    </div>
    <a class="btn btn-autocare btn-lg" href="<?= e(url('/services.php')) ?>">Explore services <span aria-hidden="true">↗</span></a>
</section>
