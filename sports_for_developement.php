<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Sports For Development - Suvarna Laxmi Foundation</title>
        <?php include 'include/style.php'; ?>
        <link href="css/myStyle.css" rel="stylesheet">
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
                        <h2 class="text-white">Sports For Development</h2>
                    </div>
                    <div class="col-12">
                        <a href="index">Home</a>
                        <a href="sports_for_development">Sports For Development</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- WHY SPORTS FOR DEVELOPMENT -->
        <section class="py-5 bg-white">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Left Content -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="text-primary font-weight-bold mb-3">Why Sports for Development?</h2>
                        <p class="text-muted">
                            Sports play a vital role in shaping young minds, building confidence, and fostering teamwork. Beyond physical fitness, sports teach discipline, leadership, resilience, and the value of fair play — essential qualities for success in every aspect of life.
                        </p>
                        <p class="text-muted">
                            In communities facing social or economic challenges, <strong>sports become a powerful tool for inclusion and transformation</strong>. They help break barriers of gender, caste, and background, offering children and youth a sense of identity, purpose, and belonging.
                        </p>
                        <p class="text-muted">
                            At <strong>Suvarna Laxmi Foundation</strong>, we believe that sports are more than just a game — they are a medium for <strong>education, empowerment, and nation-building</strong>, inspiring young people to reach their full potential both on and off the field.
                        </p>
                    </div>

                    <!-- Right Image -->
                    <div class="col-lg-6 text-center">
                        <img src="img/foundation/sports_development.png" alt="Sports for Development" class="img-fluid rounded shadow">
                    </div>
                </div>
            </div>
        </section>

        <!-- WHAT WE DO -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row align-items-center flex-column-reverse flex-lg-row">
                    <!-- Left Image -->
                    <div class="col-lg-6 text-center mb-4 mb-lg-0">
                        <img src="img/foundation/sports_training.png" alt="Sports Training Program" class="img-fluid rounded shadow">
                    </div>

                    <!-- Right Content -->
                    <div class="col-lg-6">
                        <h2 class="text-primary font-weight-bold mb-3">What We Do</h2>
                            <p class="text-muted">
                            <strong>Suvarna Laxmi Foundation’s Sports for Development Program</strong> integrates sports into community and educational initiatives to promote holistic child development.
                        </p>
                        <p class="text-muted">
                            We provide <strong>access to sports facilities, equipment, and mentorship</strong> for children in underserved areas, helping them discover their talents and stay engaged in positive, healthy activities.
                        </p>
                        <p class="text-muted">
                            Through structured training, awareness sessions, and community events, we aim to instill the values of <strong>teamwork, discipline, and leadership</strong>, while encouraging gender inclusion and equal opportunities for all.
                        </p>
                        <p class="text-muted">
                            Our mission is to nurture not just future athletes — but <strong>responsible, confident, and socially aware individuals</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <!-- SPORTS WE DEVELOP -->
                <div class="text-center mb-4">
                    <h2 class="text-primary font-weight-bold">SPORTS WE DEVELOP</h2>
                    <p class="text-muted">We introduce children to diverse sports that build physical strength, teamwork, and confidence.</p>
                </div>

                <div id="sportsAccordion" class="accordion">
                    <div class="row">
                        <!-- Football -->
                        <div class="col-md-6">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link text-left w-100 font-weight-bold text-dark" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        ⚽ Football Development
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#sportsAccordion">
                                    <div class="card-body">
                                        Football training builds endurance, discipline, and teamwork. Our initiative organizes community football camps, tournaments, and skill workshops that inspire children to stay active and dream big.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cricket -->
                        <div class="col-md-6">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link text-left w-100 font-weight-bold text-dark" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        🏏 Cricket Training & Mentorship
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#sportsAccordion">
                                    <div class="card-body">
                                        Cricket remains one of the most inspiring sports for children in India. We provide coaching sessions, mentorship, and local-level tournaments to encourage participation and build confidence.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Athletics -->
                        <div class="col-md-6">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link text-left w-100 font-weight-bold text-dark" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        🏃‍♀️ Athletics & Fitness Training
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#sportsAccordion">
                                    <div class="card-body">
                                        Athletics helps children improve focus, endurance, and self-confidence. We conduct structured fitness sessions, track events, and physical education modules for balanced growth.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kabaddi -->
                        <div class="col-md-6">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header" id="headingFour">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link text-left w-100 font-weight-bold text-dark" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        🤼 Kabaddi & Local Games Revival
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#sportsAccordion">
                                    <div class="card-body">
                                        To preserve traditional Indian sports, we promote kabaddi and indigenous games that encourage agility, strength, and teamwork while connecting children to their cultural roots.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Volleyball -->
                        <div class="col-md-6">
                            <div class="card mb-3 shadow-sm">
                                <div class="card-header" id="headingFive">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link text-left w-100 font-weight-bold text-dark" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                        🏐 Volleyball & Team Spirit
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#sportsAccordion">
                                    <div class="card-body">
                                        Volleyball teaches teamwork, coordination, and leadership. We organize inter-school volleyball matches and provide basic infrastructure support to rural schools.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
</body>
</html>