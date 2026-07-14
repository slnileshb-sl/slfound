<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Suvarna Laxmi Foundation</title>
        <?php include 'include/style.php'; ?>
        <style>
            .service-icon {
                width: 70px;
                height: 70px;
                border-radius: 50%;
                background: linear-gradient(135deg, #051c3c, #051c3c);
                color: #fff;
                font-size: 28px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            }
            .hover-card {
                transition: all 0.3s ease-in-out;
                border-radius: 15px;
            }
            .hover-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            }
            .section-header h2 {
                position: relative;
                display: inline-block;
            }
            .section-header h2::after {
                content: "";
                width: 60px;
                height: 4px;
                background: #ca6702;
                display: block;
                margin: 10px auto 0;
                border-radius: 2px;
            }
        </style>
    </head>

    <body>
        <!-- Nav Bar Start 
         ?php include 'include/topbar.php'; ?>
         Nav Bar End -->

        <?php include 'include/navbar.php'; ?>

        <!-- Carousel Start -->
        <div class="carousel">
            <div class="container-fluid">
                <div class="owl-carousel">
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/foundation/slider_1.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Let's Care for Every Child</h1>
                            <p>
                                Helping underprivileged children in India gain access to education, healthcare, and opportunities to grow and thrive.
                            </p>
                            <div class="carousel-btn">
                                <a class="btn btn-custom" href="">Donate Now</a>
                                <a class="btn btn-custom btn-play" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">Watch Video</a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/foundation/slider_2.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                            <h1>Join Hands to Make a Difference</h1>
                            <p>
                                Become a part of our mission by volunteering, donating, or supporting initiatives that uplift communities across the country.
                            </p>
                            <div class="carousel-btn">
                                <a class="btn btn-custom" href="">Donate Now</a>
                                <a class="btn btn-custom btn-play" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">Watch Video</a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-img">
                            <img src="img/foundation/slider_3.jpg" alt="Image">
                        </div>
                        <div class="carousel-text">
                           <h1>Spreading Happiness Nationwide</h1>
                            <p>
                                Together, we bring smiles to thousands of lives through impactful programs in education, health, and basic needs support.
                            </p>
                            <div class="carousel-btn">
                                <a class="btn btn-custom" href="">Donate Now</a>
                                <a class="btn btn-custom btn-play" data-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-target="#videoModal">Watch Video</a>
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
        
        <!-- About Start -->
        <div class="about">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="section-header">
                            <p>About</p>
                            <h2>Suvarna Laxmi Foundation</h2>
                        </div>
                        <div class="about-tab">
                            <div class="tab-content">
                                <div id="tab-content-1" class="container tab-pane active">
                                    <p>Suvarna Laxmi Foundation (SLF), established under the vision of Suvarna Laxmi Group, has significantly contributed to and made measurable progress toward its mission of building an inclusive India. Moving beyond business activities, the Group contributes to positive societal impact through diverse community engagement initiatives.</p>
                                    <p>Led by its Founder Chairperson, Suvarna Laxmi Foundation was set up in 2010 to provide impetus to various philanthropic initiatives of Suvarna Laxmi Group. The Foundation's efforts have already touched the lives of millions of people across India in thousands of villages and several urban locations.</p>
                                </div>
                                <a class="btn btn-custom mt-5" href="about_foundation">More About Foundation</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-img" data-parallax="scroll" data-image-src="img/foundation/about_foundation.jpg"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Service Start -->
        <div class="service py-5 bg-light">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <p class="text-primary fw-bold text-uppercase mb-2">Suvarna Laxmi Foundation</p>
                    <h2 class="fw-bold display-6">What We Do ?</h2>
                    <p class="text-muted mt-2">Empowering communities through transformation, care, and heritage.</p>
                </div>

                <div class="row g-4">
                    <!-- Service Item -->
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="fa fa-building"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Rural Transformation</h3>
                            <p>Suvarna Laxmi Foundation catalyses change to uplift rural communities, reaching 20 states, 2 UTs, and 350+ districts across India.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Education</h3>
                            <p>Education is central to our vision, driving social and economic progress with inclusive learning initiatives across India.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Healthcare -->
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="flaticon-healthcare"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Healthcare</h3>
                            <p>With our motto *Health for All*, we deliver quality and affordable care through an integrated healthcare model.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Sports -->
                    <div class="col-lg-4 col-md-6 mt-4">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="fa fa-trophy"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Sports for Development</h3>
                            <p>We harness the power of sports to build leadership, teamwork, and lifelong learning among youth and communities.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Women Empowerment -->
                    <div class="col-lg-4 col-md-6 mt-4">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="fa fa-female"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Women Empowerment</h3>
                            <p>Aligned with UN SDGs, we empower women to achieve agency in decision-making and community leadership roles.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Disaster Management -->
                    <div class="col-lg-4 col-md-6 mt-4">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="flaticon-social-care"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Disaster Management</h3>
                            <p>Responded to 48+ disasters, providing relief to 19M+ people across floods, cyclones, earthquakes, and droughts.</p>
                        </div>
                        </div>
                    </div>

                    <!-- Arts & Culture -->
                    <div class="col-lg-4 col-md-6 mt-4">
                        <div class="service-item card border-0 shadow-sm h-100 text-center p-4 hover-card">
                        <div class="service-icon mx-auto mb-3 d-flex align-items-center justify-content-center">
                            <i class="flaticon-social-care"></i>
                        </div>
                        <div class="service-text">
                            <h3 class="h5 fw-bold mb-3">Arts, Culture & Heritage</h3>
                            <p>We safeguard India’s heritage while supporting artisans and craftspeople to preserve traditions and livelihoods.</p>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->
    
        <!-- Facts Start -->
        <div class="facts" data-parallax="scroll" data-image-src="img/foundation/about_foundation.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="facts-item">
                            <i class="flaticon-home"></i>
                            <div class="facts-text">
                                <h3 class="facts-plus" data-toggle="counter-up">150</h3>
                                <p>Countries</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="facts-item">
                            <i class="flaticon-charity"></i>
                            <div class="facts-text">
                                <h3 class="facts-plus" data-toggle="counter-up">400</h3>
                                <p>Volunteers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="facts-item">
                            <i class="flaticon-kindness"></i>
                            <div class="facts-text">
                                <h3 class="facts-dollar" data-toggle="counter-up">10000</h3>
                                <p>Our Goal</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="facts-item">
                            <i class="flaticon-donation"></i>
                            <div class="facts-text">
                                <h3 class="facts-dollar" data-toggle="counter-up">5000</h3>
                                <p>Raised</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Facts End -->
        
        
        <!-- Causes Start -->
       <div class="causes">
            <div class="container">
                <div class="section-header text-center">
                    <p>Story</p>
                    <h2>Charity Causes Across India</h2>
                </div>

                <div class="owl-carousel causes-carousel">
                    <!-- Cause Item 1 -->
                    <div class="causes-item shadow-sm rounded">
                        <div class="causes-img">
                            <img src="img/foundation/education-india.jpg" alt="Education for Children" class="img-fluid rounded-top">
                        </div>
                        <div class="causes-text p-3 text-center">
                            <h3>Education for Children</h3>
                            <p>Helping underprivileged children in rural India get access to schools and quality learning.</p>
                            <div class="donation-info d-flex justify-content-between px-3 py-2 bg-light rounded my-3">
                                <p><strong>Raised:</strong> ₹7,50,000</p>
                                <p><strong>Goal:</strong> ₹15,00,000</p>
                            </div>
                            <div class="causes-btn d-flex justify-content-center">
                                <a class="btn btn-custom text-white">Donate Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Cause Item 2 -->
                    <div class="causes-item shadow-sm rounded">
                        <div class="causes-img">
                            <img src="img/foundation/water-india.jpg" alt="Clean Water India" class="img-fluid rounded-top">
                        </div>
                        <div class="causes-text p-3 text-center">
                            <h3>Clean Drinking Water</h3>
                            <p>Providing safe and sustainable drinking water to drought-hit and remote villages in India.</p>
                            <div class="donation-info d-flex justify-content-between px-3 py-2 bg-light rounded my-3">
                                <p><strong>Raised:</strong> ₹5,00,000</p>
                                <p><strong>Goal:</strong> ₹10,00,000</p>
                            </div>
                            <div class="causes-btn d-flex justify-content-center">
                                <a class="btn btn-custom text-white">Donate Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Cause Item 3 -->
                    <div class="causes-item shadow-sm rounded">
                        <div class="causes-img">
                            <img src="img/foundation/healthcare-india.jpg" alt="Healthcare for Poor" class="img-fluid rounded-top">
                        </div>
                        <div class="causes-text p-3 text-center">
                            <h3>Healthcare Support</h3>
                            <p>Delivering free medical camps and essential healthcare services to a poor families in India.</p>
                            <div class="donation-info d-flex justify-content-between px-3 py-2 bg-light rounded my-3">
                                <p><strong>Raised:</strong> ₹6,25,000</p>
                                <p><strong>Goal:</strong> ₹12,00,000</p>
                            </div>
                            <div class="causes-btn d-flex justify-content-center">
                                <a class="btn btn-custom text-white">Donate Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Cause Item 4 -->
                    <div class="causes-item shadow-sm rounded">
                        <div class="causes-img">
                            <img src="img/foundation/food-india.jpg" alt="Food for Families" class="img-fluid rounded-top">
                        </div>
                        <div class="causes-text p-3 text-center">
                            <h3>Food for Families</h3>
                            <p>Supporting low-income families in Indian cities with meals, ration kits and nutrition care.</p>
                            <div class="donation-info d-flex justify-content-between px-3 py-2 bg-light rounded my-3">
                                <p><strong>Raised:</strong> ₹8,00,000</p>
                                <p><strong>Goal:</strong> ₹14,00,000</p>
                            </div>
                            <div class="causes-btn d-flex justify-content-center">
                                <a class="btn btn-custom text-white">Donate Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Causes End -->
        
        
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

                <div class="row g-4">
                    <!-- Event 1 -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-lg rounded-3 overflow-hidden h-100">
                            <div class="position-relative">
                                <img src="img/foundation/newcharity.jpg" class="card-img-top" alt="Charity Event">
                                <div class="position-absolute top-0 start-0 bg-warning text-white px-3 py-1 rounded-end">
                                Jan 01, 2045
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mt-4">New Year Charity Pune</h4>
                                    <p class="text-muted mb-3">
                                    <i class="fa fa-clock me-2 text-primary"></i> 8:00 - 10:00 &nbsp; | 
                                    <i class="fa fa-map-marker-alt ms-2 me-1 text-danger"></i> India
                                </p>
                                <p>
                                    Join us in Pune for an inspiring charity pune!<br>
                                    Support underprivileged children’s education and community healthcare. 
                                </p>
                                <a href="#" class="btn btn-warning mt-2">Join Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Event 2 -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-lg rounded-3 overflow-hidden h-100">
                            <div class="position-relative">
                                <img src="img/foundation/rural.jpg" class="card-img-top" alt="Rural Education Program">
                                <div class="position-absolute top-0 start-0 bg-warning text-white px-3 py-1 rounded-end">
                                    Mar 20, 2025
                                </div>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mt-4">Rural Education Program</h4>
                                <p class="text-muted mb-3">
                                    <i class="fa fa-clock me-2 text-primary"></i> 10:00 AM - 2:00 PM &nbsp; | 
                                    <i class="fa fa-map-marker-alt ms-2 me-1 text-danger"></i> Maharashtra, India
                                </p>
                                <p>
                                    Join us in supporting education for underprivileged children in rural India. Activities include learning sessions, interactive workshops, and community engagement.
                                </p>
                                <a href="#" class="btn btn-warning mt-2">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Event End -->
        
        <!-- Blog Start -->
        <div class="blog">
            <div class="container">
                <div class="section-header text-center">
                    <p>Our Blog</p>
                    <h2>Latest News & Stories from Indian Charities</h2>
                </div>
                <div class="row">
                    <!-- Blog Item 1 -->
                    <div class="col-lg-4">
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
                    <div class="col-lg-4">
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
                    <div class="col-lg-4">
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
       
    </body>
</html>
