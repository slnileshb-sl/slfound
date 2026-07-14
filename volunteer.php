<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Volunteer - Suvarna Laxmi Foundation</title>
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
                        <h2 class="text-white">Volunteer</h2>
                    </div>
                    <div class="col-12">
                        <a href="index">Home</a>
                        <a href="volunteer">Volunteer</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- ====== Career Section Start ====== -->
        <section class="py-5">
            <div class="container">
                <!-- Header -->
                <div class="text-center mb-5">
                <h2 class="display-4 font-weight-bold">Join Us as a Volunteer</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">
                    Be a part of our mission and make a difference in your community. Your time and skills can create lasting impact.
                </p>
                </div>

                <!-- Volunteer Cards -->
                <div class="row">
                <!-- Card 1 -->
                <div class="col-md-4 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm text-center w-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/3059/3059500.png" class="card-img-top mx-auto mt-4" style="width: 60px; height: 60px;" alt="Community Outreach">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold">Community Outreach</h5>
                        <p class="card-text text-muted flex-grow-1">Help organize local events and activities to support the community and bring people together.</p>
                        <a href="#" class="btn btn-primary mt-3 rounded-pill">Join Now</a>
                    </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm text-center w-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png" class="card-img-top mx-auto mt-4" style="width: 60px; height: 60px;" alt="Skill-Based Support">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold">Skill-Based Support</h5>
                        <p class="card-text text-muted flex-grow-1">Use your professional skills to assist in projects, training sessions, and campaigns for our causes.</p>
                        <a href="#" class="btn btn-primary mt-3 rounded-pill">Apply Now</a>
                    </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-sm text-center w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mt-4" style="width: 60px; height: 60px; color:#007bff;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    </svg>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold">Event Volunteering</h5>
                        <p class="card-text text-muted flex-grow-1">Participate in events, workshops, and campaigns to help us spread awareness and support our mission.</p>
                        <a href="#" class="btn btn-primary mt-3 rounded-pill">Sign Up</a>
                    </div>
                    </div>
                </div>
                </div>

                <!-- CTA Button -->
                <div class="text-center mt-4">
                <a href="#volunteerForm" class="btn btn-success btn-lg rounded-pill px-5">Become a Volunteer</a>
                </div>
            </div>
        </section>
        <!-- Why Work With Us -->
            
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