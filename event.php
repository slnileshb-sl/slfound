<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>What We Do - Suvarna Laxmi Foundation</title>
        <?php include 'include/style.php'; ?>
        <link href="css/myStyle.css" rel="stylesheet">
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
                            <h2 class="text-white">Events</h2>
                        </div>
                        <div class="col-12">
                            <a href="index">Home</a>
                            <a href="about">Events</a>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Page Header End -->

        <!-- Event Start -->
            <section class="event py-5">
                <div class="container">
                    <!-- Section Header -->
                    <div class="section-header text-center mb-5">
                        <p class="text-primary fw-semibold">Upcoming Events</p>
                        <h2 class="fw-bold">Get ready to make a difference!</h2>
                        <p class="text-muted mt-1">Join us across India to make a meaningful impact.</p>
                    </div>

                    <!-- Left Side: Two Vertical Cards -->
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
                    <div class="row g-4 h-100">
                        <div class="col-lg-6 gap-4 h-100 mt-3">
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
                        </div>
                        <div class="col-lg-6 gap-4 h-100 mt-2">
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

        <?php include 'include/footer.php'; ?>

        <?php include 'include/script.php'; ?>

        <script>
            document.querySelectorAll('.cta-card[data-image-src]').forEach(function(card){
                var url = card.getAttribute('data-image-src');
                if (!card.style.backgroundImage) {
                // Set as CSS background (preferred for rounded clipping)
                card.style.backgroundImage = "url('" + url + "')";
                }
            });
        </script>

</body>
</html>