@extends('layouts.DonorMaster')

@section('title', 'Surplus - Home')

@section('content')

<style>
/* =========================================================
   SURPLUS DONOR HOME
========================================================= */

:root {
    --surplus-green: #39a900;
    --surplus-dark-green: #2e8500;
    --surplus-yellow: #f7b733;
    --surplus-orange: #f28123;
    --surplus-light: #f7fbf4;
    --surplus-pale: #e9f8df;
    --surplus-dark: #181818;
    --surplus-black: #111111;
    --surplus-white: #ffffff;
}

/* =========================================================
   HERO
========================================================= */

.donor-hero {
    position: relative;
    overflow: hidden;
}

.donor-hero .carousel-item {
    height: 600px;
    position: relative;
    overflow: hidden;
}

.donor-hero .carousel-item img {
    width: 100%;
    height: 600px;
    object-fit: cover;
    transform: scale(1.06);
    transition: transform 7s ease;
}

.donor-hero .carousel-item.active img {
    transform: scale(1);
}

.donor-hero .carousel-item::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0, 0, 0, 0.78) 0%,
        rgba(0, 0, 0, 0.55) 45%,
        rgba(0, 0, 0, 0.15) 100%
    );
}

.donor-caption {
    position: absolute;
    z-index: 5;
    left: 8%;
    top: 50%;
    transform: translateY(-50%);
    max-width: 650px;
    color: white;
}

.donor-tag {
    display: inline-block;
    background: var(--surplus-green);
    color: white;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 9px 18px;
    border-radius: 50px;
    margin-bottom: 20px;
}

.donor-caption h1 {
    font-size: clamp(42px, 5vw, 70px);
    font-weight: 800;
    line-height: 1.08;
    margin-bottom: 20px;
}

.donor-caption h1 span {
    color: var(--surplus-yellow);
}

.donor-caption p {
    font-size: 18px;
    line-height: 1.7;
    max-width: 600px;
    margin-bottom: 30px;
    color: rgba(255,255,255,0.92);
}

.donor-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.donor-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 25px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
}

.donor-btn-primary {
    background: var(--surplus-green);
    color: white;
}

.donor-btn-primary:hover {
    background: var(--surplus-dark-green);
    color: white;
    transform: translateY(-3px);
}

.donor-btn-secondary {
    background: var(--surplus-orange);
    color: white;
}

.donor-btn-secondary:hover {
    background: #d96913;
    color: white;
    transform: translateY(-3px);
}

.donor-btn-light {
    background: white;
    color: var(--surplus-dark);
}

.donor-btn-light:hover {
    background: var(--surplus-yellow);
    color: var(--surplus-black);
    transform: translateY(-3px);
}

/* Carousel controls */

.donor-hero .carousel-control-prev,
.donor-hero .carousel-control-next {
    width: 55px;
    height: 55px;
    top: 50%;
    transform: translateY(-50%);
    margin: 0 25px;
    background: rgba(57, 169, 0, 0.75);
    border-radius: 50%;
    opacity: 1;
    z-index: 10;
}

.donor-hero .carousel-control-prev:hover,
.donor-hero .carousel-control-next:hover {
    background: var(--surplus-dark-green);
}

.donor-hero .carousel-indicators {
    z-index: 10;
}

.donor-hero .carousel-indicators button {
    width: 30px;
    height: 5px;
    border-radius: 5px;
}

/* =========================================================
   QUICK ACTIONS
========================================================= */

.quick-actions {
    position: relative;
    z-index: 20;
    margin-top: -55px;
    padding-bottom: 60px;
}

.quick-card {
    height: 100%;
    background: white;
    border-radius: 15px;
    padding: 28px 25px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.10);
    border-top: 4px solid transparent;
    transition: all 0.3s ease;
}

.quick-card:hover {
    transform: translateY(-8px);
    border-top-color: var(--surplus-green);
    box-shadow: 0 18px 40px rgba(0,0,0,0.14);
}

.quick-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: var(--surplus-pale);
    color: var(--surplus-green);
    font-size: 25px;
    margin-bottom: 18px;
}

.quick-card h5 {
    font-weight: 800;
    color: var(--surplus-black);
    margin-bottom: 10px;
}

.quick-card p {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 15px;
}

.quick-link {
    color: var(--surplus-green);
    text-decoration: none;
    font-weight: 700;
}

.quick-link:hover {
    color: var(--surplus-orange);
}

/* =========================================================
   ABOUT SECTION
========================================================= */

.about-section {
    padding: 80px 0;
    background: var(--surplus-light);
}

.about-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.12);
}

.about-image-wrapper img {
    width: 100%;
    min-height: 430px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.about-image-wrapper:hover img {
    transform: scale(1.05);
}

.about-badge {
    position: absolute;
    left: 25px;
    bottom: 25px;
    background: var(--surplus-green);
    color: white;
    padding: 13px 20px;
    border-radius: 10px;
    font-weight: 700;
    box-shadow: 0 8px 20px rgba(0,0,0,0.18);
}

.section-label {
    display: inline-block;
    color: var(--surplus-green);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 12px;
}

.about-content h2 {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    line-height: 1.2;
    color: var(--surplus-black);
    margin-bottom: 20px;
}

.about-content h2 span {
    color: var(--surplus-green);
}

.about-content p {
    color: #666;
    font-size: 16px;
    line-height: 1.8;
}

.about-list {
    list-style: none;
    padding: 0;
    margin: 25px 0;
}

.about-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    color: #444;
    font-weight: 600;
}

.about-list i {
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--surplus-pale);
    color: var(--surplus-green);
    border-radius: 50%;
    font-size: 12px;
}

/* =========================================================
   WHY SURPLUS
========================================================= */

.why-section {
    padding: 85px 0;
    background: white;
}

.section-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 50px;
}

.section-heading h2 {
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 800;
    color: var(--surplus-black);
    margin-bottom: 15px;
}

.section-heading h2 span {
    color: var(--surplus-green);
}

.section-heading p {
    color: #6c757d;
    line-height: 1.7;
}

.reason-card {
    height: 100%;
    padding: 35px 28px;
    background: var(--surplus-light);
    border-radius: 18px;
    text-align: center;
    border: 1px solid #edf2e9;
    transition: all 0.3s ease;
}

.reason-card:hover {
    transform: translateY(-8px);
    background: white;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.reason-icon {
    width: 75px;
    height: 75px;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--surplus-pale);
    color: var(--surplus-green);
    font-size: 30px;
}

.reason-card:nth-child(2) .reason-icon {
    background: #fff5df;
    color: var(--surplus-yellow);
}

.reason-card:nth-child(3) .reason-icon {
    background: #fff0e7;
    color: var(--surplus-orange);
}

.reason-card h4 {
    font-weight: 800;
    margin-bottom: 12px;
    color: var(--surplus-black);
}

.reason-card p {
    color: #6c757d;
    line-height: 1.7;
    margin-bottom: 0;
}

/* =========================================================
   HOW IT WORKS
========================================================= */

.how-section {
    padding: 85px 0;
    background: var(--surplus-light);
}

.step-card {
    text-align: center;
    padding: 25px 18px;
    position: relative;
}

.step-number {
    width: 55px;
    height: 55px;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--surplus-green);
    color: white;
    border-radius: 50%;
    font-size: 20px;
    font-weight: 800;
    box-shadow: 0 8px 20px rgba(57,169,0,0.25);
}

.step-card h5 {
    font-weight: 800;
    color: var(--surplus-black);
    margin-bottom: 10px;
}

.step-card p {
    color: #6c757d;
    line-height: 1.6;
    font-size: 14px;
}

/* =========================================================
   CTA
========================================================= */

.donor-cta {
    position: relative;
    overflow: hidden;
    padding: 80px 0;
    background: linear-gradient(
        135deg,
        var(--surplus-green),
        var(--surplus-dark-green)
    );
    color: white;
}

.donor-cta::before,
.donor-cta::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
}

.donor-cta::before {
    width: 280px;
    height: 280px;
    top: -120px;
    right: -70px;
}

.donor-cta::after {
    width: 220px;
    height: 220px;
    bottom: -120px;
    left: -60px;
}

.cta-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.cta-content h2 {
    font-size: clamp(32px, 4vw, 48px);
    font-weight: 800;
    margin-bottom: 15px;
}

.cta-content p {
    max-width: 650px;
    margin: 0 auto 30px;
    font-size: 17px;
    line-height: 1.7;
    color: rgba(255,255,255,0.9);
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 991px) {

    .donor-hero .carousel-item,
    .donor-hero .carousel-item img {
        height: 520px;
    }

    .donor-caption {
        left: 7%;
        right: 7%;
    }

    .donor-caption h1 {
        font-size: 48px;
    }

    .quick-actions {
        margin-top: -35px;
    }
}

@media (max-width: 767px) {

    .donor-hero .carousel-item,
    .donor-hero .carousel-item img {
        height: 570px;
    }

    .donor-caption {
        left: 25px;
        right: 25px;
        text-align: center;
    }

    .donor-caption h1 {
        font-size: 40px;
    }

    .donor-caption p {
        font-size: 16px;
    }

    .donor-buttons {
        justify-content: center;
    }

    .donor-btn {
        width: 100%;
    }

    .donor-hero .carousel-control-prev,
    .donor-hero .carousel-control-next {
        display: none;
    }

    .quick-actions {
        margin-top: 0;
        padding-top: 45px;
    }

    .about-section,
    .why-section,
    .how-section {
        padding: 60px 0;
    }

    .about-image-wrapper {
        margin-bottom: 35px;
    }
}

@media (max-width: 575px) {

    .donor-caption h1 {
        font-size: 34px;
    }

    .donor-tag {
        font-size: 11px;
        padding: 8px 14px;
    }

    .about-image-wrapper img {
        min-height: 300px;
    }

    .about-badge {
        left: 15px;
        bottom: 15px;
        font-size: 13px;
    }
}
</style>


<!-- =========================================================
     HERO SECTION
========================================================= -->

<section class="donor-hero">

    <div id="header-carousel"
         class="carousel slide"
         data-bs-ride="carousel"
         data-bs-interval="6000">

        <div class="carousel-indicators">
            <button type="button"
                    data-bs-target="#header-carousel"
                    data-bs-slide-to="0"
                    class="active"></button>

            <button type="button"
                    data-bs-target="#header-carousel"
                    data-bs-slide-to="1"></button>
        </div>


        <div class="carousel-inner">

            <!-- SLIDE 1 -->

            <div class="carousel-item active">

                <img src="{{ asset('Donor/img/carousel-1.jpg') }}"
                     alt="Surplus Food">

                <div class="donor-caption">

                    <div class="donor-tag">
                        SURPLUS • DONOR
                    </div>

                    <h1>
                        Donate Food,
                        <span>Save Lives.</span>
                    </h1>

                    <p>
                        Your small act of kindness can make a meaningful
                        difference. Share your surplus food with people who
                        need it.
                    </p>

                    <div class="donor-buttons">

                        <a href="{{ route('foodregister') }}"
                           class="donor-btn donor-btn-primary">
                            <i class="fas fa-plus-circle"></i>
                            Donate Food
                        </a>

                        <a href="{{ route('donor.food.requests') }}"
                           class="donor-btn donor-btn-secondary">
                            <i class="fas fa-clipboard-list"></i>
                            Food Requests
                        </a>

                        <a href="{{ route('food_view') }}"
                           class="donor-btn donor-btn-light">
                            <i class="fas fa-utensils"></i>
                            My Foods
                        </a>

                    </div>

                </div>

            </div>


            <!-- SLIDE 2 -->

            <div class="carousel-item">

                <img src="{{ asset('Donor/img/carousel-2.jpg') }}"
                     alt="Share Surplus Food">

                <div class="donor-caption">

                    <div class="donor-tag">
                        GIVE FOOD A SECOND CHANCE
                    </div>

                    <h1>
                        Be a Hero.
                        <span>Share Surplus Food.</span>
                    </h1>

                    <p>
                        Food that is not needed by you can still be valuable
                        to someone else. Give your surplus food a second chance
                        through Surplus.
                    </p>

                    <div class="donor-buttons">

                        <a href="{{ route('foodregister') }}"
                           class="donor-btn donor-btn-primary">
                            <i class="fas fa-hand-holding-heart"></i>
                            Share Food
                        </a>

                        <a href="{{ route('donor.food.requests') }}"
                           class="donor-btn donor-btn-secondary">
                            <i class="fas fa-list-alt"></i>
                            View Requests
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#header-carousel"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>


        <button class="carousel-control-next"
                type="button"
                data-bs-target="#header-carousel"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

    </div>

</section>



<!-- =========================================================
     QUICK ACTIONS
========================================================= -->

<section class="quick-actions">

    <div class="container">

        <div class="row g-4">

            <!-- Donate -->

            <div class="col-lg-4 col-md-6">

                <div class="quick-card">

                    <div class="quick-icon">
                        <i class="fas fa-plus"></i>
                    </div>

                    <h5>Register Food</h5>

                    <p>
                        Have extra food? Register it on Surplus and make it
                        available to buyers who need it.
                    </p>

                    <a href="{{ route('foodregister') }}"
                       class="quick-link">

                        Register Food
                        <i class="fas fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>


            <!-- Requests -->

            <div class="col-lg-4 col-md-6">

                <div class="quick-card">

                    <div class="quick-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>

                    <h5>Food Requests</h5>

                    <p>
                        Check food requests from buyers and manage your
                        available food easily.
                    </p>

                    <a href="{{ route('donor.food.requests') }}"
                       class="quick-link">

                        View Requests
                        <i class="fas fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>


            <!-- My Foods -->

            <div class="col-lg-4 col-md-6 mx-auto">

                <div class="quick-card">

                    <div class="quick-icon">
                        <i class="fas fa-utensils"></i>
                    </div>

                    <h5>My Foods</h5>

                    <p>
                        View and manage the food items you have registered
                        through Surplus.
                    </p>

                    <a href="{{ route('food_view') }}"
                       class="quick-link">

                        View My Foods
                        <i class="fas fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     ABOUT SURPLUS
========================================================= -->

<section class="about-section" id="about">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- IMAGE -->

            <div class="col-lg-6">

                <div class="about-image-wrapper">

                    <img src="{{ asset('Donor/img/about.jpg') }}"
                         alt="About Surplus">

                    <div class="about-badge">
                        <i class="fas fa-heart me-2"></i>
                        Share. Support. Reduce Waste.
                    </div>

                </div>

            </div>


            <!-- CONTENT -->

            <div class="col-lg-6">

                <div class="about-content">

                    <span class="section-label">
                        ABOUT SURPLUS
                    </span>

                    <h2>
                        Give Food a
                        <span>Second Chance</span>
                    </h2>

                    <p>
                        Surplus provides a simple way for donors to make their
                        extra food available to people who need it. Instead of
                        letting usable food go to waste, you can register it
                        and connect with buyers through the platform.
                    </p>

                    <ul class="about-list">

                        <li>
                            <i class="fas fa-check"></i>
                            Share your surplus food easily
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            Connect with interested buyers
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            Help reduce unnecessary food waste
                        </li>

                        <li>
                            <i class="fas fa-check"></i>
                            Support your local community
                        </li>

                    </ul>

                    <a href="{{ route('foodregister') }}"
                       class="donor-btn donor-btn-primary">

                        <i class="fas fa-hand-holding-heart"></i>
                        Register Food

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     WHY SURPLUS
========================================================= -->

<section class="why-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">
                WHY SURPLUS
            </span>

            <h2>
                Why <span>Share Food?</span>
            </h2>

            <p>
                A small contribution can help make better use of available
                food while creating a positive impact in the community.
            </p>

        </div>


        <div class="row g-4">

            <!-- CARD 1 -->

            <div class="col-lg-4 col-md-6">

                <div class="reason-card">

                    <div class="reason-icon">
                        <i class="fas fa-heart"></i>
                    </div>

                    <h4>Help Others</h4>

                    <p>
                        Make your extra food useful to someone who is looking
                        for an affordable food option.
                    </p>

                </div>

            </div>


            <!-- CARD 2 -->

            <div class="col-lg-4 col-md-6">

                <div class="reason-card">

                    <div class="reason-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <h4>Support Your Community</h4>

                    <p>
                        Connect with people around you and contribute to a
                        stronger and more responsible community.
                    </p>

                </div>

            </div>


            <!-- CARD 3 -->

            <div class="col-lg-4 col-md-6 mx-auto">

                <div class="reason-card">

                    <div class="reason-icon">
                        <i class="fas fa-recycle"></i>
                    </div>

                    <h4>Reduce Food Waste</h4>

                    <p>
                        Give usable surplus food another purpose instead of
                        allowing it to go unused.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     HOW IT WORKS
========================================================= -->

<section class="how-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">
                SIMPLE PROCESS
            </span>

            <h2>
                How <span>Surplus</span> Works
            </h2>

            <p>
                Register your food and manage your requests through a simple
                process.
            </p>

        </div>


        <div class="row g-4">

            <!-- STEP 1 -->

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">
                        1
                    </div>

                    <h5>Register Food</h5>

                    <p>
                        Add details about the surplus food you want to make
                        available.
                    </p>

                </div>

            </div>


            <!-- STEP 2 -->

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">
                        2
                    </div>

                    <h5>Food Becomes Available</h5>

                    <p>
                        Your registered food can be viewed by interested
                        buyers.
                    </p>

                </div>

            </div>


            <!-- STEP 3 -->

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">
                        3
                    </div>

                    <h5>Receive Requests</h5>

                    <p>
                        Buyers can send requests for the food you have
                        registered.
                    </p>

                </div>

            </div>


            <!-- STEP 4 -->

            <div class="col-lg-3 col-md-6">

                <div class="step-card">

                    <div class="step-number">
                        4
                    </div>

                    <h5>Manage Requests</h5>

                    <p>
                        Review and manage incoming food requests from your
                        donor dashboard.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================================================
     CTA
========================================================= -->

<section class="donor-cta">

    <div class="container">

        <div class="cta-content">

            <h2>
                Ready to Share Your Surplus Food?
            </h2>

            <p>
                Register your available food and give it a second chance.
                Every contribution can make a difference.
            </p>

            <div class="donor-buttons justify-content-center">

                <a href="{{ route('foodregister') }}"
                   class="donor-btn donor-btn-light">

                    <i class="fas fa-plus-circle"></i>
                    Register Food

                </a>

                <a href="{{ route('donor.food.requests') }}"
                   class="donor-btn donor-btn-secondary">

                    <i class="fas fa-clipboard-list"></i>
                    Food Requests

                </a>

            </div>

        </div>

    </div>

</section>

@endsection