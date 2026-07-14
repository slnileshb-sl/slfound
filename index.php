<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Suvarna Laxmi Foundation</title>
        <?php include 'include/style.php'; ?>
        <link href="css/myStyle.css" rel="stylesheet">
    </head>
    <body>
        <!-- Nav Bar Start 
        ?php include 'include/topbar.php'; ?>
        Nav Bar End -->

    <?php include 'include/navbar.php'; ?>

    <!-- Carousel Start -->

    <div class="carousel">
        <div class="container-fluid">
            <div class="owl-carousel owl-theme">
                <!-- Slide 1 -->
                <div class="carousel-item">
                    <div class="carousel-img">
                        <img src="img/foundation/slider_1.jpg" alt="Image">
                    </div>
                    <div class="carousel-text text-center">
                        <!-- Optional Logo -->
                        <!-- <img src="img/sl_foundation.png" alt="Logo" style="height:65px; width:auto; max-height:75px;"> -->
                        <h3 class="animate__animated" style="color: #f6ba22;"  data-animation="animate__fadeInDown">
                            SUVARNA LAXMI FOUNDATION
                        </h3>

                        <h1 class="foundation-title animate__animated" data-animation="animate__fadeInDown">
                            Let's Care for Every Child
                        </h1>

                        <p class="animate__animated" data-animation="animate__fadeInUp">
                            Helping underprivileged children in India gain access to education, healthcare, and opportunities to grow and thrive.
                        </p>

                        <div class="carousel-btn">
                            <a class="btn btn-warning animate__animated" data-animation="animate__zoomIn" href="">Donate Now</a>
                            <a class="btn btn-warning btn-play animate__animated" data-animation="animate__bounceIn"
                            data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc"
                            data-target="#videoModal">Watch Video</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="carousel-img">
                        <img src="img/foundation/slider_2.jpg" alt="Image">
                    </div>
                    <div class="carousel-text">
                        <h3 class="animate__animated" style="color: #f6ba22;"  data-animation="animate__fadeInDown">
                            SUVARNA LAXMI FOUNDATION
                        </h3>
                        <h1 class="foundation-title animate__animated" data-animation="animate__fadeInRight">Join Hands to Make a Difference</h1>
                        <p class="animate__animated" data-animation="animate__fadeInLeft">Become a part of our mission by volunteering, donating, or supporting initiatives that uplift communities across the country.</p>
                        <div class="carousel-btn">
                            <a class="btn btn-warning animate__animated" data-animation="animate__zoomIn" href="">Donate Now</a>
                            <a class="btn btn-warning btn-play animate__animated" data-animation="animate__bounceIn" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">Watch Video</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="carousel-img">
                        <img src="img/foundation/slider_3.jpg" alt="Image">
                    </div>
                    <div class="carousel-text">
                        <h3 class="animate__animated" style="color: #f6ba22;" data-animation="animate__fadeInDown">
                            SUVARNA LAXMI FOUNDATION
                        </h3>
                        <h1 class="foundation-title animate__animated" data-animation="animate__fadeInUp">Spreading Happiness Nationwide</h1>
                        <p class="animate__animated" data-animation="animate__fadeInDown">Together, we bring smiles to thousands of lives through impactful programs in education, health, and basic needs support.</p>
                        <div class="carousel-btn">
                            <a class="btn btn-warning animate__animated" data-animation="animate__zoomIn" href="">Donate Now</a>
                            <a class="btn btn-warning btn-play animate__animated" data-animation="animate__bounceIn" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">Watch Video</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Video Modal Start-->
    <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>        
                    <!-- 16:9 aspect ratio -->
                    <div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" src="" id="video"  allowscriptaccess="always" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    <!-- Video Modal End -->

    <!-- call to action Start -->        
    <div class="call-to-action mb-5 mt-5">
        <div class="container-fluid">
            <div class="row g-3 align-items-center">
                <!-- Left Card -->
                <div class="col-lg-6 animate__animated" data-animation="animate__fadeInLeft" data-delay="0.2s">
                    <div class="about-img cta-card position-relative" data-image-src="img/foundation/volutneer.jpg">
                        <div class="overlay d-flex flex-column justify-content-center align-items-center text-center">
                            <h3 class="fw-bold text-white mb-1">Join With Our <span class="fw-bolder">Volunteer</span> Team</h3>
                            <p class="mb-2 text-white">We Have Professional Team Members</p>
                            <a href="volunteer" class="btn btn-outline-light rounded-circle shadow arrow-btn"
                                aria-label="Go to volunteer">
                                &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Card -->
                <div class="col-lg-6 animate__animated" data-animation="animate__fadeInRight" data-delay="0.2s">
                    <div class="about-img cta-card position-relative" data-image-src="img/foundation/partner.jpg">
                        <div class="overlay d-flex flex-column justify-content-center align-items-center text-center">
                            <h3 class="fw-bold text-white mb-1">Become A <span class="fw-bolder">Premium</span> Partner</h3>
                            <p class="mb-2 text-white">We Have Professional Team Members</p>
                            <a href="partner" class="btn btn-outline-light rounded-circle shadow arrow-btn"
                            aria-label="Go to partner">
                            &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- call to action Start -->    

    <!-- Service Start -->
    <section class="service-section bg-orange py-5">
        <div class="container">
            <!-- Header -->
            <div class="section-header text-center mb-5">
                <p class="text-orange fw-bold text-uppercase mb-2 animate__animated" data-animation="animate__fadeInDown" data-delay="0s">Suvarna Laxmi Foundation</p>
                <h2 class="fw-bold display-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">What We Do ?</h2>
                <p class="text-muted mt-2 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">Empowering communities through transformation, care, and heritage.</p>
            </div>

            <!-- Services Grid -->
            <div class="row g-4">
                <!-- Service Items -->
                <div class="col-lg-4 col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="bg-orange icon-circle mb-3 mx-auto">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Education</h3>
                        <p>Education is central to our vision, driving social and economic progress with inclusive learning initiatives across India.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="icon-circle mb-3 mx-auto">
                            <i class="flaticon-healthcare"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Healthcare</h3>
                        <p>With our motto <em>Health for All</em>, we deliver quality and affordable care through an integrated healthcare model.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="icon-circle mb-3 mx-auto">
                            <i class="fa fa-trophy"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Sports for Development</h3>
                        <p>We harness the power of sports to build leadership, teamwork, and lifelong learning among youth and communities.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mt-3 animate__animated" data-animation="animate__fadeInUp" data-delay="0.6s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="icon-circle mb-3 mx-auto">
                            <i class="fa fa-female"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Women Empowerment</h3>
                        <p>Aligned with UN SDGs, we empower women to achieve agency in decision-making and community leadership roles.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mt-3 animate__animated" data-animation="animate__fadeInUp" data-delay="0.8s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="icon-circle mb-3 mx-auto">
                            <i class="flaticon-social-care"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Disaster Management</h3>
                        <p>Responded to 48+ disasters, providing relief to 19M+ people across floods, cyclones, earthquakes, and droughts.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mt-3 animate__animated" data-animation="animate__fadeInUp" data-delay="1s">
                    <div class="service-card h-100 text-center p-4">
                        <div class="icon-circle mb-3 mx-auto">
                            <i class="fa fa-paint-brush"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Arts, Culture & Heritage</h3>
                        <p>We safeguard India’s heritage while supporting artisans and craftspeople to preserve traditions and livelihoods.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Service End -->

    <!-- Who We Are -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-5 mb-5 mb-lg-0 left-column-bg animate__animated" data-animation="animate__fadeInLeft" data-delay="0s">
                    <img src="img/foundation/about_foundation.jpg" class="img-fluid floating-image d-none d-lg-block" alt="">
                    <div class="orange-border-container">
                        <img src="img/foundation/volutneer.jpg" class="img-fluid bw-image w-100 animate__animated" data-animation="animate__zoomIn" data-delay="0.2s" alt="Children looking out of a window">
                        <div class="card bg-orange text-white green-cta-card p-4 mt-n5 position-relative animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                            <h3 class="fs-4 text-white fw-bold">Maharashtra 100+ Children Need School</h3>
                            <a href="#" class="btn btn-outline-light rounded-pill mt-3 px-4 fw-bold animate__animated" data-animation="animate__bounceIn" data-delay="0.6s">
                                More About.
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-7 ps-lg-5">
                    <p class="fw-bold text-uppercase text-custom-orange animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                        <span class="me-2">&rarr;</span>Suvarna Laxmi Foundation
                    </p>
                    <h1 class="display-5 fw-bolder mb-4 animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">
                        Who We Are ?
                    </h1>
                    <p class="lead text-secondary mb-5 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                        We help companies develop powerful corporate social responsibility, grantmaking, and employee engagement strategies. Our impact is about more than moving money to where it's needed most; it's also about helping non-profits.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4 animate__animated" data-animation="animate__fadeInUp" data-delay="0.6s">
                        <a href="#" class="btn btn-outline-secondary rounded-pill px-4 mr-3">Check Your Cause</a>
                        <a href="#" class="btn btn-outline-secondary rounded-pill px-4 mr-3">Charity For Food</a>
                        <a href="#" class="btn btn-warning text-white rounded-pill px-4 mr-3">Charity For Water</a>
                    </div>

                    <p class="mb-5 statistic-highlight animate__animated" data-animation="animate__fadeInUp" data-delay="0.8s">
                        <span class="me-2 text-success fs-5 fw-bold">
                            <i class="bi bi-check-circle-fill"></i>
                        </span> Contributed To The Funding of 
                        <span class="fw-bold text-custom-orange">24+</span> Projects In 
                        <span class="fw-bold">Empowered communities through</span> 
                        across Maharashtra, 
                        <span class="fw-bold">8 Lakh People.</span>
                    </p>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="1s">
                            <div class="card border-4 rounded-4 p-4 shadow-lg h-100">
                                <div class="card-body">
                                    <p class="fs-4 mb-3 text-custom-orange"><i class="bi bi-shield-check"></i></p>
                                    <h4 class="card-title fw-bold">Trusted Organization</h4>
                                    <p class="card-text text-muted">We help companies develop powerful corporate social</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="1.2s">
                            <div class="card border-0 rounded-4 p-4 shadow-lg h-100">
                                <div class="card-body">
                                    <p class="fs-4 mb-3 text-custom-orange"><i class="bi bi-arrow-right-circle-fill"></i></p>
                                    <h4 class="card-title fw-bold">Start Donating</h4>
                                    <p class="card-text text-muted">We help companies develop powerful corporate social</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 align-items-center animate__animated" data-animation="animate__fadeInUp" data-delay="1.4s">
                        <a href="#" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-bold">
                            Discover Now <span class="ms-2">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Who We Are -->

    <section class="chairperson-section py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- Content -->
                <div class="col-lg-7">
                    <h3 class="fw-bold display-4 mb-3">Nilesh Ashok Sable</h3>
                    <h6 class="text-uppercase text-secondary mb-5">Founder & Chairman</h6>
                    <p>
                        At <strong>Suvarna Laxmi Foundation</strong>, our mission is to contribute meaningfully to the socio-economic development of our communities and the nation at large. As India’s financial and social landscape continues to evolve, we remain steadfast in embracing innovation and modern technology to bring real, lasting value to those we serve.
                    </p>
                    <p>
                        Our journey has always been guided by a deep commitment to quality, transparency, and trust. These principles have helped us build strong relationships with our supporters, donors, and well-wishers — the very pillars of our growth and success.
                    </p>
                    <blockquote class="blockquote text-dark border-0 ps-3 mt-4 fst-italic">
                        "With heartfelt gratitude, we look forward to strengthening this bond and continuing our shared pursuit of progress, compassion, and empowerment in the years ahead."
                    </blockquote>
                </div>
                <!-- Image with Half-Rectangle Side Borders -->
                <div class="col-lg-5 text-center position-relative">
                    <!-- Left Half-Rectangle -->
                    <div class="position-absolute top-50 start-0 translate-middle-y" 
                        style="width:40px; height:120px; background:#0d6efd; border-radius:4px;"></div>
                        <!-- Right Half-Rectangle -->
                        <div class="position-absolute top-50 end-0 translate-middle-y" 
                        style="width:40px; height:120px; background:#0d6efd; border-radius:4px;"></div>

                        <!-- Chairperson Image -->
                        <div class="position-relative d-inline-block rounded-3 overflow-hidden">
                        <img src="img/foundation/chairperson.png" alt="Chairperson" class="img-fluid">
                        <!-- Label -->
                        <div class="position-absolute bottom-0 start-50 translate-middle-x bg-primary text-white px-4 py-2 rounded-top fw-bold shadow-sm">
                            Chairman
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facts Start -->
    <div class="facts-section position-relative py-5" data-parallax="scroll" data-image-src="img/foundation/about_foundation.jpg">
        <div class="overlay position-absolute top-0 start-0 w-100 h-100"></div>
        <div class="container position-relative">
            <div class="row align-items-center">
                <!-- Left: Facts cards -->
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                            <div class="facts-item text-center bg-white rounded-4 p-4 shadow">
                                <i class="flaticon-home mb-2 fs-3 text-orange"></i>
                                <h3 class="facts-plus" data-toggle="counter-up">150</h3>
                                <p>Countries</p>
                            </div>
                        </div>
                        <div class="col-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                            <div class="facts-item text-center bg-white rounded-4 p-4 shadow">
                                <i class="flaticon-charity mb-2 fs-3 text-orange"></i>
                                <h3 class="facts-plus" data-toggle="counter-up">400</h3>
                                <p>Volunteers</p>
                            </div>
                        </div>
                        <div class="col-6 mt-3 animate__animated" data-animation="animate__fadeInUp" data-delay="0.8s">
                            <div class="facts-item text-center bg-white rounded-4 p-4 shadow">
                                <i class="flaticon-kindness mb-2 fs-3 text-orange"></i>
                                <h3 class="facts-dollar" data-toggle="counter-up">10000</h3>
                                <p>Our Goal</p>
                            </div>
                        </div>
                        <div class="col-6 mt-3 animate__animated" data-animation="animate__fadeInUp" data-delay="1s">
                            <div class="facts-item text-center bg-white rounded-4 p-4 shadow">
                                <i class="flaticon-donation mb-2 fs-3 text-orange"></i>
                                <h3 class="facts-dollar" data-toggle="counter-up">5000</h3>
                                <p>Raised</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Heading + Points -->
                <div class="col-lg-6 animate__animated" data-animation="animate__fadeInRight" data-delay="0.8s">
                    <div class="facts-content ps-lg-5 mt-4 mt-lg-0 text-white">
                        <h1 class="fw-bold text-white mb-4">Our Impact & Mission</h1>
                        <ul class="list-unstyled mt-5 fs-5">
                            <li class="mb-3">
                                <i class="fa fa-check-circle me-2 text-orange"></i>
                                Empowering communities through education, health, and sports initiatives.
                            </li>
                            <li class="mb-3">
                                <i class="fa fa-check-circle me-2 text-orange"></i>
                                Supporting women, artisans, and disaster relief to create sustainable change.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Client Feedback Start -->

    <section class="testimonial-section py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">What Our Clients Say</h2>
                <p class="text-muted">Real stories from people who trusted our foundation</p>
            </div>
            <!-- Swiper -->
            <div class="swiper myTestimonial">
                <div class="swiper-wrapper">
                    <!-- Testimonial 1 -->
                    <div class="swiper-slide animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                        <div class="testimonial-card d-flex align-items-start p-4">
                            <div class="icon-circle">
                                <i class="fa fa-quote-left"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Amazing Support!</h5>
                                <p class="mb-3">
                                    The foundation’s commitment to helping underprivileged children truly inspired me. Their education drives are changing lives.
                                </p>
                                <h6 class="fw-semibold mb-0">Priya Sharma</h6>
                                <small>Social Worker</small>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="swiper-slide animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">
                        <div class="testimonial-card d-flex align-items-start p-4">
                            <div class="icon-circle">
                                <i class="fa fa-quote-left"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Incredible Impact</h5>
                                <p class="mb-3">
                                    Their healthcare initiative reached our rural area for the first time. We’re truly thankful for their continuous effort.
                                </p>
                                <h6 class="fw-semibold mb-0">Rajesh Patel</h6>
                                <small >Community Leader</small>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="swiper-slide animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                        <div class="testimonial-card d-flex align-items-start p-4">
                            <div class="icon-circle">
                                <i class="fa fa-quote-left"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-2">Truly Dedicated</h5>
                                <p class="mb-3">
                                    From disaster relief to women's empowerment, their impact is visible everywhere. Proud to volunteer with them.
                                </p>
                                <h6 class="fw-semibold mb-0">Sneha Desai</h6>
                                <small >Volunteer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Swiper Controls -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </section>
    <!-- Client Feedback End -->
    
    <!-- Causes Story -->
        <div class="causes py-5 bg-light">
            <div class="container">
                <!-- Section Header -->
                <div class="section-header text-center mb-5">
                    <p class="text-primary fw-semibold text-uppercase">Story</p>
                    <h2 class="fw-bold">Charity Causes Across India</h2>
                </div>

                <!-- Owl Carousel -->
                <div class="owl-carousel causes-carousel">
                    <!-- Cause Item 1 -->
                    <div class="causes-item bg-white shadow-sm rounded-4 overflow-hidden transition-all animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                        <div class="causes-img position-relative">
                            <img src="img/foundation/education-india.jpg" alt="Education for Children" class="img-fluid w-100 rounded-top-4">
                            <div class="position-absolute bottom-0 start-0 bg-primary text-white px-3 py-1 rounded-top-end">Education</div>
                        </div>
                        <div class="causes-text p-4 text-center">
                            <h4 class="fw-bold mb-3 text-dark">Education for Children</h4>
                            <p class="text-muted mb-4">Helping underprivileged children in rural India get access to schools and quality learning.</p>
                            <div class="donation-info d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-pill mb-4">
                                <span><strong>Raised:</strong> ₹7,50,000</span>
                                <span><strong>Goal:</strong> ₹15,00,000</span>
                            </div>
                            <a href="#" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-semibold shadow-sm">Donate Now</a>
                        </div>
                    </div>

                    <!-- Cause Item 2 -->
                    <div class="causes-item bg-white shadow-lg rounded-4 overflow-hidden transition-all animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                        <div class="causes-img position-relative">
                            <img src="img/foundation/water-india.jpg" alt="Clean Water India" class="img-fluid w-100 rounded-top-4">
                            <div class="position-absolute bottom-0 start-0 bg-primary text-white px-3 py-1 rounded-top-end">Water</div>
                        </div>
                        <div class="causes-text p-4 text-center">
                            <h4 class="fw-bold mb-3 text-dark">Clean Drinking Water</h4>
                            <p class="text-muted mb-4">Providing safe and sustainable drinking water to drought-hit and remote villages in India.</p>
                            <div class="donation-info d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-pill mb-4">
                                <span><strong>Raised:</strong> ₹5,00,000</span>
                                <span><strong>Goal:</strong> ₹10,00,000</span>
                            </div>
                            <a href="#" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-semibold shadow-sm">Donate Now</a>
                        </div>
                    </div>

                    <!-- Cause Item 3 -->
                    <div class="causes-item bg-white shadow-lg rounded-4 overflow-hidden transition-all animate__animated" data-animation="animate__fadeInUp" data-delay="0.6s">
                        <div class="causes-img position-relative">
                            <img src="img/foundation/healthcare-india.jpg" alt="Healthcare for Poor" class="img-fluid w-100 rounded-top-4">
                            <div class="position-absolute bottom-0 start-0 bg-primary text-white px-3 py-1 rounded-top-end">Health</div>
                        </div>
                        <div class="causes-text p-4 text-center">
                            <h4 class="fw-bold mb-3 text-dark">Healthcare Support</h4>
                            <p class="text-muted mb-4">Delivering free medical camps and essential healthcare services to poor families in India.</p>
                            <div class="donation-info d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-pill mb-4">
                                <span><strong>Raised:</strong> ₹6,25,000</span>
                                <span><strong>Goal:</strong> ₹12,00,000</span>
                            </div>
                            <a href="#" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-semibold shadow-sm">Donate Now</a>
                        </div>
                    </div>

                    <!-- Cause Item 4 -->
                    <div class="causes-item bg-white shadow-lg rounded-4 overflow-hidden transition-all animate__animated" data-animation="animate__fadeInUp" data-delay="0.6s">
                        <div class="causes-img position-relative">
                            <img src="img/foundation/food-india.jpg" alt="Food for Families" class="img-fluid w-100 rounded-top-4">
                            <div class="position-absolute bottom-0 start-0 bg-primary text-white px-3 py-1 rounded-top-end">Food</div>
                        </div>
                        <div class="causes-text p-4 text-center">
                            <h4 class="fw-bold mb-3 text-dark">Food for Families</h4>
                            <p class="text-muted mb-4">Supporting low-income families in Indian cities with meals, ration kits, and nutrition care.</p>
                            <div class="donation-info d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-pill mb-4">
                                <span><strong>Raised:</strong> ₹8,00,000</span>
                                <span><strong>Goal:</strong> ₹14,00,000</span>
                            </div>
                            <a href="#" class="btn btn-warning text-white rounded-pill px-4 py-2 fw-semibold shadow-sm">Donate Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- Causes Story -->

    <!-- Donate Start 
        <div class="donate" data-parallax="scroll" data-image-src="img/donate.jpg">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="donate-content">
                            <div class="section-header">
                                <p>Donate Now</p>
                                <h2>Let's donate to needy people for better lives</h2>
                            </div>
                            <div class="donate-text">
                                <p>
                                    Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non. Aliquam metus tortor, auctor id gravida, viverra quis sem. Curabitur non nisl nec nisi maximus. Aenean convallis porttitor. Aliquam interdum at lacus non blandit.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="donate-form">
                            <form>
                                <div class="control-group">
                                    <input type="text" class="form-control" placeholder="Name" required="required" />
                                </div>
                                <div class="control-group">
                                    <input type="email" class="form-control" placeholder="Email" required="required" />
                                </div>
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                    <label class="btn btn-custom active">
                                        <input type="radio" name="options" checked> $10
                                    </label>
                                    <label class="btn btn-custom">
                                        <input type="radio" name="options"> $20
                                    </label>
                                    <label class="btn btn-custom">
                                        <input type="radio" name="options"> $30
                                    </label>
                                </div>
                                <div>
                                    <button class="btn btn-custom" type="submit">Donate Now</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        Donate End -->
    
    <!-- Event Start -->
        <section class="event py-5 bg-light">
            <div class="container">
                <!-- Section Header -->
                <div class="section-header text-center mb-5">
                    <p class="text-primary fw-semibold">Upcoming Events</p>
                    <h2 class="fw-bold">Get ready to make a difference!</h2>
                    <p class="text-muted mt-1">Join us across India to make a meaningful impact.</p>
                </div>

                <div class="row g-4 align-items-stretch">
                    <!-- Left Side: Two Vertical Cards -->
                    <div class="col-lg-6">
                        <div class="row g-4 h-100">
                            <div class="col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                                <div class="card border-0 shadow-lg rounded-3 overflow-hidden h-100">
                                    <div class="position-relative">
                                        <img src="img/foundation/newcharity.jpg" class="card-img-top" alt="Charity Event">
                                        <div class="position-absolute top-0 start-0 bg-warning text-white px-3 py-1 rounded-end">
                                            Jan 01, 2045
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title mt-3">New Year Charity Pune</h5>
                                        <p class="text-muted mb-2">
                                            <i class="fa fa-clock me-2 text-primary"></i> 8:00 - 10:00 |
                                            <i class="fa fa-map-marker-alt ms-2 me-1 text-danger"></i> India
                                        </p>
                                        <p class="mb-2">Support underprivileged children’s education and community healthcare.</p>
                                        <a href="#" class="btn btn-warning btn-sm mt-2">Join Now</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">
                                <div class="card border-0 shadow-lg rounded-3 overflow-hidden h-100">
                                    <div class="position-relative">
                                        <img src="img/foundation/rural.jpg" class="card-img-top" alt="Rural Education Program">
                                        <div class="position-absolute top-0 start-0 bg-warning text-white px-3 py-1 rounded-end">
                                            Mar 20, 2025
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title mt-3">Rural Education Program</h5>
                                        <p class="text-muted mb-2">
                                            <i class="fa fa-clock me-2 text-primary"></i> 10:00 AM - 2:00 PM |
                                            <i class="fa fa-map-marker-alt ms-2 me-1 text-danger"></i> Maharashtra
                                        </p>
                                        <p class="mb-2">Interactive learning sessions and community engagement in rural India.</p>
                                        <a href="#" class="btn btn-warning btn-sm mt-2">Join Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Two Horizontal Cards -->
                    <div class="col-lg-6 d-flex flex-column gap-4 h-100">
                        <div class="card border-0 shadow-lg rounded-3 overflow-hidden flex-md-row h-100 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                            <img src="img/foundation/rural.jpg" class="w-50 object-fit-cover" alt="Environment Drive">
                            <div class="card-body">
                                <div class="position-relative mb-2">
                                    <div class="bg-warning text-white px-3 py-1 rounded-end d-inline-block">
                                        Apr 15, 2025
                                    </div>
                                </div>
                                <h6 class="card-title mt-2">Environment Drive</h6>
                                <p class="text-muted mb-1">
                                    <i class="fa fa-clock me-2 text-primary"></i> 9:00 - 1:00
                                </p>
                                <p class="mb-1">Tree plantation & clean-up drives.</p>
                                <a href="#" class="btn btn-warning btn-sm mt-1">Join Now</a>
                            </div>
                        </div>

                        <div class="card border-0 shadow-lg rounded-3 overflow-hidden flex-md-row mt-2 h-100 animate__animated" data-animation="animate__fadeInUp" data-delay="0.6s">
                            <img src="img/foundation/newcharity.jpg" class="w-50 object-fit-cover" alt="Health Camp">
                            <div class="card-body">
                                <div class="position-relative mb-2">
                                    <div class="bg-warning text-white px-3 py-1 rounded-end d-inline-block">
                                        May 10, 2025
                                    </div>
                                </div>
                                <h6 class="card-title mt-2">Health Camp</h6>
                                <p class="text-muted mb-1">
                                    <i class="fa fa-clock me-2 text-primary"></i> 11:00 - 3:00
                                </p>
                                <p class="mb-1">Free medical check-ups & health awareness.</p>
                                <a href="#" class="btn btn-warning btn-sm mt-1">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- Event End -->
    
    <!-- Blog Start -->
        <div class="blog py-5">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <p>Our Blog</p>
                    <h2>Latest News & Stories from Indian Charities</h2>
                </div>
                <div class="row g-4">
                    <!-- Blog Item 1 -->
                    <div class="col-lg-4 animate__animated" data-animation="animate__fadeInUp" data-delay="0s">
                        <div class="blog-item shadow-sm rounded">
                            <div class="blog-img">
                                <img src="img/foundation/blog-education-india.jpg" alt="Education Charity India" class="img-fluid rounded-top">
                            </div>
                            <div class="blog-text p-3">
                                <h3><a href="#">Bringing Education to Rural Children</a></h3>
                                <p>
                                    Learn how NGOs across India are providing quality education to children in remote villages, empowering them for a brighter future.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 2 -->
                    <div class="col-lg-4 animate__animated" data-animation="animate__fadeInUp" data-delay="0.2s">
                        <div class="blog-item shadow-sm rounded">
                            <div class="blog-img">
                                <img src="img/foundation/blog-water-india.jpg" alt="Clean Water India" class="img-fluid rounded-top">
                            </div>
                            <div class="blog-text p-3">
                                <h3><a href="#">Clean Water Projects Transform Communities</a></h3>
                                <p>
                                    Discover initiatives bringing safe drinking water to drought-affected regions, helping thousands of families across India live healthier lives.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Item 3 -->
                    <div class="col-lg-4 animate__animated" data-animation="animate__fadeInUp" data-delay="0.4s">
                        <div class="blog-item shadow-sm rounded">
                            <div class="blog-img">
                                <img src="img/foundation/blog-healthcare-india.jpg" alt="Healthcare Charity India" class="img-fluid rounded-top">
                            </div>
                            <div class="blog-text p-3">
                                <h3><a href="#">Healthcare Camps Reach the Underserved</a></h3>
                                <p>
                                    Explore how charitable foundations are conducting free medical camps and providing essential healthcare to underserved populations in India.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- Blog End -->
    
    <?php include 'include/footer.php'; ?>

    <?php include 'include/script.php'; ?>
       
    <!-- Small JS helper: sets background-image from data-image-src (useful if plugin doesn't) -->
    <script>
        document.querySelectorAll('.cta-card[data-image-src]').forEach(function(card){
            var url = card.getAttribute('data-image-src');
            if (!card.style.backgroundImage) {
            // Set as CSS background (preferred for rounded clipping)
            card.style.backgroundImage = "url('" + url + "')";
            }
        });
    </script>
    <script>
        // Animate elements on scroll
        document.addEventListener('DOMContentLoaded', function(){
            const animatedElements = document.querySelectorAll('.animate__animated[data-animation]');

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if(entry.isIntersecting){
                        const el = entry.target;
                        const animation = el.dataset.animation;
                        const delay = el.dataset.delay || '0s';
                        el.style.setProperty('--animate-delay', delay);
                        el.classList.add(animation);

                        // Counter-up logic
                        const counterEls = el.querySelectorAll('[data-toggle="counter-up"]');
                        counterEls.forEach(counter => {
                            let target = +counter.innerText;
                            counter.innerText = '0';
                            let count = 0;
                            const increment = Math.ceil(target / 100);
                            const interval = setInterval(() => {
                                count += increment;
                                if(count >= target){
                                    counter.innerText = target.toLocaleString();
                                    clearInterval(interval);
                                } else {
                                    counter.innerText = count.toLocaleString();
                                }
                            }, 20);
                        });

                        observer.unobserve(el);
                    }
                });
            }, {threshold: 0.2});

            animatedElements.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
