<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Careers - Suvarna Laxmi Foundation</title>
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
                        <h2 class="text-white">Careers</h2>
                    </div>
                    <div class="col-12">
                        <a href="index">Home</a>
                        <a href="careers">Careers</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- ====== Career Section Start ====== -->
        <section class="py-5">
            <div class="container">
                <!-- Heading -->
                <div class="text-center mb-5">
                <h2 class="font-weight-bold text-primary">Join Our Mission to Make a Difference</h2>
                <p class="text-muted mt-3 mb-0 mx-auto" style="max-width: 700px;">
                    At <strong>Suvarna Laxmi Foundation</strong>, we believe that lasting change begins with passionate people.
                    If you’re driven to create real impact in communities across Maharashtra, we’d love to have you on our team.
                </p>
                </div>

                <!-- Why Work With Us -->
                <div class="row text-center mb-5">
                <div class="col-md-3 mb-4">
                    <div class="p-4 bg-white shadow-sm rounded h-100">
                    <div class="text-primary mb-3"><i class="fas fa-globe fa-2x"></i></div>
                    <h5 class="font-weight-bold">Meaningful Impact</h5>
                    <p class="text-muted small mb-0">Be part of projects that uplift communities.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 bg-white shadow-sm rounded h-100">
                    <div class="text-primary mb-3"><i class="fas fa-lightbulb fa-2x"></i></div>
                    <h5 class="font-weight-bold">Growth & Learning</h5>
                    <p class="text-muted small mb-0">Work with experts and changemakers.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 bg-white shadow-sm rounded h-100">
                    <div class="text-primary mb-3"><i class="fas fa-heart fa-2x"></i></div>
                    <h5 class="font-weight-bold">Inclusive Culture</h5>
                    <p class="text-muted small mb-0">We value empathy, diversity, and teamwork.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-4 bg-white shadow-sm rounded h-100">
                    <div class="text-primary mb-3"><i class="fas fa-leaf fa-2x"></i></div>
                    <h5 class="font-weight-bold">Sustainability Focus</h5>
                    <p class="text-muted small mb-0">Every effort counts toward long-term change.</p>
                    </div>
                </div>
                </div>

                <!-- Open Positions -->
                <div class="bg-white shadow rounded p-4 mb-5">
                <h4 class="text-center text-primary font-weight-bold mb-4">
                    <i class="fas fa-briefcase mr-2"></i> Open Positions
                </h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                        <th>Role</th>
                        <th>Location</th>
                        <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td>Project Coordinator</td>
                        <td>Pune</td>
                        <td><span class="badge badge-success">Full-time</span></td>
                        </tr>
                        <tr>
                        <td>Field Officer (Education Program)</td>
                        <td>Solapur</td>
                        <td><span class="badge badge-warning">Contract</span></td>
                        </tr>
                        <tr>
                        <td>Social Media Intern</td>
                        <td>Remote</td>
                        <td><span class="badge badge-info">Internship</span></td>
                        </tr>
                        <tr>
                        <td>Fundraising Manager</td>
                        <td>Mumbai</td>
                        <td><span class="badge badge-success">Full-time</span></td>
                        </tr>
                    </tbody>
                    </table>
                </div>
                </div>

                <!-- Call To Action -->
                <div class="text-center">
                    <p class="text-muted mb-3">Ready to make a difference?</p>
                    <button type="button" class="btn btn-primary btn-lg rounded-pill px-4" data-toggle="modal" data-target="#applyModal">
                        Apply Now
                    </button>
                </div>
            </div>
        </section>
        <!-- ====== Career Section End ====== -->

        <div class="modal fade" id="applyModal" tabindex="-1" role="dialog" aria-labelledby="applyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="applyModalLabel">Apply for This Position</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form enctype="multipart/form-data" method="POST" action="send_mail.php">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="applicantName">Full Name</label>
                                <input type="text" class="form-control" id="applicantName" name="name" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="applicantEmail">Email</label>
                                        <input type="email" class="form-control" id="applicantEmail" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="applicantMobile">Mobile Number</label>
                                        <input type="tel" class="form-control" id="applicantMobile" name="mobile" required pattern="[0-9]{10}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jobPosition">Select Position</label>
                                <select class="form-control" id="jobPosition" name="position" required>
                                <option value="">-- Select Position --</option>
                                <option value="Project Coordinator">Project Coordinator</option>
                                <option value="Field Officer (Education Program)">Field Officer (Education Program)</option>
                                <option value="Social Media Intern">Social Media Intern</option>
                                <option value="Fundraising Manager">Fundraising Manager</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="applicantCV">Upload CV</label>
                                <input type="file" class="form-control-file" id="applicantCV" name="cv" accept=".pdf,.doc,.docx" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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