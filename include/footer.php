<!-- Footer Start -->
<footer class="footer bg-dark text-white pt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6 footer-animate">
                <div class="footer-contact">
                    <h4 class="mb-3 text-white">Our Head Office</h4>
                    <p><i class="fa fa-map-marker-alt me-2"></i>Office No 101, Pride House, Pune, India</p>
                    <p><i class="fa fa-phone-alt me-2"></i>+012 345 67890</p>
                    <p><i class="fa fa-envelope me-2"></i>info@suvarnalaxmi.com</p>
                    <div class="footer-social mt-3">
                        <a class="btn btn-outline-light btn-sm me-2" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-sm me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-sm me-2" href="#"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-sm me-2" href="#"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-outline-light btn-sm" href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <!-- Links -->
            <div class="col-lg-4 col-md-6 footer-animate">
                <div class="footer-link">
                    <h4 class="mb-3 text-white">Explore</h4>
                    <div class="d-flex flex-column gap-2">
                        <a href="#" class="text-white text-decoration-none">Rural Transformation</a>
                        <a href="#" class="text-white text-decoration-none">Health</a>
                        <a href="#" class="text-white text-decoration-none">Education</a>
                        <a href="#" class="text-white text-decoration-none">Sports</a>
                        <a href="#" class="text-white text-decoration-none">Women Empowerment</a>
                        <a href="#" class="text-white text-decoration-none">Disaster Management</a>
                        <a href="#" class="text-white text-decoration-none">Arts, Culture & Heritage</a>
                        <a href="#" class="text-white text-decoration-none">Career</a>
                        <a href="#" class="text-white text-decoration-none">Help</a>
                        <a href="#" class="text-white text-decoration-none">FAQ's</a>
                    </div>
                </div>
            </div>

            <!-- Donate Form -->
            <div class="col-lg-4 col-md-6 footer-animate">
                <div class="footer-newsletter">
                    <h4 class="mb-3 text-white">Donate</h4>
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control rounded-pill" placeholder="Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control rounded-pill" placeholder="Email" required>
                        </div>
                        <button type="submit" class="btn btn-warning btn-lg text-dark rounded-pill w-100">Donate Now</button>
                    </form>
                </div>
            </div>
        </div>
          <div class="row">
    <div class="col-12 text-center">
      <p class="mb-0">
        &copy; 2025 
        <a href="#" class="text-decoration-none" style="color: #f1c40f;">
          Suvarna Laxmi Foundation
        </a>. 
        All Rights Reserved.
      </p>
    </div>
  </div>
    </div>

    <!-- Copyright -->
 
</footer>
<!-- Footer End -->

<!-- Back to top button -->
<a href="#" class="back-to-top position-fixed bottom-0 end-0 m-3 btn btn-warning btn-lg rounded-circle d-flex align-items-center justify-content-center">
    <i class="fa fa-chevron-up text-dark"></i>
</a>

<!-- Pre Loader -->
<div id="loader" class="show">
    <div class="loader"></div>
</div>

<!-- CSS for animation -->
<style>
.footer-animate {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease-in-out;
}

.footer-animate.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<!-- JS for scroll animation + Back to top -->
<script>
const footerElements = document.querySelectorAll('.footer-animate');
window.addEventListener('scroll', () => {
    const triggerBottom = window.innerHeight - 100;
    footerElements.forEach(el => {
        const elTop = el.getBoundingClientRect().top;
        if(elTop < triggerBottom){
            el.classList.add('visible');
        }
    });

    // Back to top
    const backToTop = document.querySelector('.back-to-top');
    if(window.scrollY > 300){
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

document.querySelector('.back-to-top').addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
