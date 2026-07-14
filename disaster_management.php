<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Disaster Management - Suvarna Laxmi Foundation</title>
        <?php include 'include/style.php'; ?>
        <link href="css/myStyle.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <style>
            .nav-tabs .nav-link {
                color: #333;
                font-weight: 500;
                border: none;
                transition: 0.3s ease;
            }
            .nav-tabs .nav-link.active,
            .nav-tabs .nav-link:hover {
                background-color: #007bff;
                color: #fff !important;
            }
        </style>
    </head>
    <body>
        <!-- Top Bar End -->
        <?php include 'include/navbar.php'; ?>
        <!-- Top Bar End -->

        <!-- Page Header Start -->
        <div class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h2 class="text-white">Disaster Management</h2>
                    </div>
                    <div class="col-12">
                        <a href="index">Home</a>
                        <a href="disaster_management">Disaster Management</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <section class="py-5 bg-light">
            <div class="container">
                <!-- WHY DISASTER RESPONSE -->
                <div class="row align-items-center mb-5">
                    <div class="col-md-6">
                        <h2 class="text-primary font-weight-bold mb-3">WHY DISASTER RESPONSE</h2>
                        <p>India’s geographical diversity makes it highly prone to natural disasters such as floods, earthquakes, droughts, and cyclones. According to the National Disaster Management Authority, nearly <strong>58.6% of the landmass</strong> is vulnerable to earthquakes, <strong>12%</strong> to floods, and over <strong>5,700 km</strong> of coastline is exposed to cyclones and tsunamis. Furthermore, <strong>68% of cultivable land</strong> faces recurring droughts — highlighting the urgent need for preparedness and rapid response mechanisms.</p>
                        <p>The impact of disasters is often worsened by factors like <strong>unplanned urbanization</strong>, <strong>environmental degradation</strong>, <strong>climate change</strong>, and <strong>pandemics</strong>, which threaten both human lives and sustainable development. Recognizing these challenges, Suvarna Laxmi Foundation prioritizes disaster readiness and community resilience to safeguard vulnerable populations.</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="img/foundation/disaster-response.png" class="img-fluid rounded shadow-lg" alt="Disaster Response">
                    </div>
                </div>

                <!-- WHAT WE DO -->
                <div class="row align-items-center flex-md-row-reverse">
                    <div class="col-md-6">
                        <h2 class="text-primary font-weight-bold mb-3">WHAT WE DO</h2>
                        <p>Under its <strong>Disaster Response Programme</strong>, <strong>Suvarna Laxmi Foundation</strong> extends timely support to families affected by natural calamities through <strong>emergency relief, rehabilitation, and recovery efforts</strong>.</p>
                        <p>From floods and earthquakes to cyclones and droughts, our teams respond swiftly to deliver <strong>food, water, medical aid, and shelter</strong> to the most affected areas. Beyond immediate relief, we remain committed to helping communities <strong>rebuild their lives</strong> — restoring access to <strong>education, healthcare, and livelihoods</strong>.</p>
                        <p>Over the years, SL Foundation has provided on-ground support during major calamities such as <strong>the Maharashtra floods, Bihar floods, Uttarakhand floods</strong>, and other regional crises, demonstrating our dedication to humanitarian action and resilience-building.</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="img/foundation/disaster-relief.png" class="img-fluid rounded shadow-lg" alt="Disaster Relief Work">
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
            <h2 class="font-weight-bold text-uppercase">Disaster Response in Maharashtra</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">
                Suvarna Laxmi Foundation has been supporting communities across Maharashtra — delivering food, healthcare, and rehabilitation aid during major floods and disasters.
            </p>
            </div>

            <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <!-- Maharashtra Floods 2005 -->
                <div class="swiper-slide">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="img/foundation/maharashtra.png" 
                        class="card-img-top" alt="Maharashtra Floods 2005">
                    <div class="card-body">
                    <h5 class="card-title font-weight-bold text-primary">Maharashtra Floods (2005)</h5>
                    <p class="card-text text-muted">
                        Torrential rains caused widespread flooding in Western Maharashtra. Relief camps were set up to provide food, water, and medical assistance.
                    </p>
                    </div>
                </div>
                </div>

                <!-- Kolhapur & Sangli Floods 2019 -->
                <div class="swiper-slide">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="img/foundation/koakn.png" 
                        class="card-img-top" alt="Kolhapur Sangli Floods 2019">
                    <div class="card-body">
                    <h5 class="card-title font-weight-bold text-primary">Kolhapur & Sangli Floods (2019)</h5>
                    <p class="card-text text-muted">
                        Intense rainfall led to heavy flooding in Kolhapur and Sangli. Volunteers distributed ration kits, clean water, and hygiene packs to affected families.
                    </p>
                    </div>
                </div>
                </div>

                <!-- Konkan Floods 2021 -->
                <div class="swiper-slide">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1627742948120-7b86f16e9a89?auto=format&fit=crop&w=800&q=60" 
                        class="card-img-top" alt="Konkan Floods 2021">
                    <div class="card-body">
                    <h5 class="card-title font-weight-bold text-primary">Konkan Floods (2021)</h5>
                    <p class="card-text text-muted">
                        Floods and landslides devastated Ratnagiri and Raigad. The Foundation offered medical aid, temporary shelter, and rehabilitation support.
                    </p>
                    </div>
                </div>
                </div>

            </div>

            <!-- Navigation & Pagination -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination mt-3"></div>
            </div>
        </div>
        </section>

        <style>
            img {
                transition: transform 0.4s ease, box-shadow 0.4s ease;
            }
            img:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            }
            h2 {
                letter-spacing: 0.5px;
            }
            p {
                line-height: 1.7;
            }
        </style>

        <!-- Causes Story -->
        <div class="causes py-5">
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

        <!-- Blog Start -->
        <div class="blog py-5">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <p>Our Blog</p>
                    <h2>Latest News & Stories</h2>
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
        <!-- Event End -->

    <?php include 'include/footer.php'; ?>

    <?php include 'include/script.php'; ?>

    <script>
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        spaceBetween: 30,
        slidesPerView: 2,
        autoplay: {
        delay: 3500,
        disableOnInteraction: false,
        },
        pagination: {
        el: ".swiper-pagination",
        clickable: true,
        },
        navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
        },
        breakpoints: {
        0: {
            slidesPerView: 1, // mobile
        },
        768: {
            slidesPerView: 2, // desktop/tablet
        },
        },
    });
    </script>
</body>
</html>