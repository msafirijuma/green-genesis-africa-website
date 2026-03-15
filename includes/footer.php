</main>
    <footer class="text-center text-lg-start bg-dark-green text-white mt-5 pt-3">
        <!-- Section: Social media -->
        <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
            <div class="me-5 d-none d-lg-block">
                <span>Get connected with us on social networks:</span>
            </div>
            <div>
                <a href="1https://wa.me/25565572224" class="text-white me-3"><i class="fab fa-whatsapp fa-2x"></i></a>
                <a href="https://facebook.com/your-page" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                <a href="https://twitter.com/your-handle" class="text-white me-3"><i class="fab fa-x-twitter fa-2x"></i></a>
                <a href="https://instagram.com/your-handle" class="text-white"><i class="fab fa-instagram fa-2x"></i></a>
            </div>
        </section>

        <!-- Section: Links  -->
        <section class="">
            <div class="container text-center text-md-start mt-5">
                <div class="row mt-3">
                    <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
                        <!-- Content -->
                        <h6 class="text-uppercase fw-bold mb-4">
                            <img src="/GGA website/assets/images/logo1.png" alt="Green Genesis Logo" width="40" height="auto">
                            <span class="ms-2">Green Genesis Africa LTD</span>
                        </h6>

                        <!-- Mission card -->
                        <div class="card border border-0 text-light" style="background-color: rgba(84, 196, 108, 0.60); border-left: 3px solid #ff9900 !important;">
                            <div class="card-body">
                                <h5 class="card-title"> <i class="fa fa-bullseye me-2"></i>Our Mission</h5>
                                <p class="card-text small mb-0 opacity-75">Sustainable Agriculture & Community Empowerment to drive economic growth and environmental sustainability in Tanzania.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                        <!-- Links -->
                        <h6 class="text-uppercase fw-bold mb-4 footer-heading">Useful links</h6>
                        <p>
                            <a href="./index.php" class="text-reset text-decoration-none">Home</a>
                        </p>
                        <p>
                            <a href="./about.php" class="text-reset text-decoration-none">About Us</a>
                        </p>
                        <p>
                            <a href="./contacts.php" class="text-reset text-decoration-none">Contact</a>
                        </p>
                        <p>
                            <a href="faculties.php" class="text-reset text-decoration-none">Products</a>
                        </p>
                        <p>
                            <a href="scholarship.php" class="text-reset text-decoration-none">Partnership</a>
                        </p>
                        <p>
                            <a href="scholarship.php" class="text-reset text-decoration-none">Innovations</a>
                        </p>
                        <p>
                            <a href="scholarship.php" class="text-reset text-decoration-none">Our Team</a>
                        </p>
                    </div>

                    <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                        <!-- Links -->
                        <ul class="list-unstyled">
                            <h6 class="text-uppercase fw-bold mb-4 footer-heading">Address</h6>
                            <li class="mb-4"></li>
                            <li class="mb-4"><i class="fas fa-phone me-2 fa-lg text-icon-color"></i>
                                <a href="tel:+255655722241" class="text-decoration-none text-light">+255 655 722 241</a>
                            </li>
                            <li class="mb-4"><i class="fas fa-envelope me-3 fa-lg text-icon-color"></i><a href="mailto: greengenesisafrica@gmail.com" class="text-decoration-none text-light">greengenesisafrica@gmail.com</a></li>
                            <li class="mb-4"><i class="fab fa-whatsapp me-2 fa-lg text-icon-color"></i>
                                <a href="https://wa.me/25565572224" target="_blank" class="text-decoration-none text-light">+255 655 722 241</a>
                            </li> 
              
                            <!-- Address -->
                            <li><i class="fas fa-map-marker-alt me-3 fa-lg text-icon-color"></i><span>Head Office</span>
                                <div class="mt-2 ms-4">
                                <span class="d-inline-block muted mb-2">P.O Box 72541, Dar es salaam</span><br>
                                <span class="d-inline-block muted mb-2">Ilala, CBD ward Kisutu</span><br>
                                <span class="d-inline-block muted mb-2">Seifee House 2nd floor, Postcode 11104,</span><br>
                                <span class="d-inline-block muted mb-2">U.W.T Bibi Titi, plot no 37</span>
                                </div>
                            </li>
                        </ul>                    
                    </div>
                </div>
            </div>
        </section>

        <!-- Copyright -->
        <div class="text-center p-4 fw-bolder fx-2" style="background-color: rgba(84, 196, 108, 0.71)">
            ©
            <?php
            echo date("Y");
            ?>
            Copyright <span>Green Genesis Africa LTD</span>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-outline-top btn-floating position-fixed bottom-0 end-0 m-3 d-none" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        // Back to top button functionality
        window.addEventListener('scroll', function() {
        const btn = document.getElementById('backToTop');
        if (window.scrollY > 300) {
            btn.classList.remove('d-none');
        } else {
            btn.classList.add('d-none');
        }
        });
    
        function scrollToTop() { window.scrollTo({top: 0, behavior: 'smooth'}); }
    </script>
</body>
</html>