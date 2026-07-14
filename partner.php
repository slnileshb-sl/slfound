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
                        <h2 class="text-white">Partner</h2>
                    </div>
                    <div class="col-12">
                        <a href="index">Home</a>
                        <a href="partner">Partner</a>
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
                <h2 class="display-4 font-weight-bold">Become a Partner</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">
                    Join hands with us to create a bigger impact. Whether you’re a company, organization, or individual, your partnership helps us reach more people and make meaningful change.
                </p>
                </div>

                <!-- Info Cards (Optional) -->
                <div class="row text-center mb-4">
                <div class="col-md-4 mb-3">
                    <div class="p-4 bg-white shadow-sm rounded">
                    <h5 class="font-weight-bold">Collaborate on Projects</h5>
                    <p class="text-muted">Work together on initiatives that align with our mission and values.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-4 bg-white shadow-sm rounded">
                    <h5 class="font-weight-bold">Support Communities</h5>
                    <p class="text-muted">Help us create meaningful impact in the communities we serve.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-4 bg-white shadow-sm rounded">
                    <h5 class="font-weight-bold">Grow Together</h5>
                    <p class="text-muted">Benefit from shared resources, networks, and opportunities.</p>
                    </div>
                </div>
                </div>

                <!-- CTA Button -->
                <div class="text-center mt-4">
                <a href="#partnerForm" class="btn btn-primary btn-lg rounded-pill px-5">Become a Partner</a>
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