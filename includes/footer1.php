</main>
    <footer class="text-center text-lg-start bg-dark-green text-white mt-5 pt-3">
        <!-- Section: Social media -->
        <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
            <div class="me-5 d-none d-lg-block">
                <span>Get connected with us on social networks:</span>
            </div>
            <div>
                <a href="https://wa.me/your-number" class="text-white me-3"><i class="fab fa-whatsapp fa-2x"></i></a>
                <a href="https://facebook.com/your-page" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                <a href="https://twitter.com/your-handle" class="text-white me-3"><i class="fab fa-twitter fa-2x"></i></a>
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
                        <p>Sustainable Agriculture & Community Empowerment</p>
                    </div>

                    <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                        <!-- Links -->
                        <h6 class="text-uppercase fw-bold mb-4">Useful links</h6>
                        <p>
                            <a href="./index.php" class="text-reset">Home</a>
                        </p>
                        <p>
                            <a href="./about.php" class="text-reset">About</a>
                        </p>
                        <p>
                            <a href="./contacts.php" class="text-reset">Contact</a>
                        </p>
                        <p>
                            <a href="faculties.php" class="text-reset">Faculty Selection</a>
                        </p>
                        <p>
                            <a href="scholarship.php" class="text-reset">Scholarship</a>
                        </p>
                    </div>

                    <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                        <!-- Links -->
                        <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
                        <p>
                            <i class="fas fa-home me-3 text-light"></i> Dar Es Salaam,
                            Tanzania
                        </p>
                        <p>
                            <i class="fas fa-envelope me-3 text-light"></i>
                            <a href="mailto:greengenesisafrica@gmail.com"
                                class="text-light text-decoration-none">greengenesisafrica@gmail.com</a>
                        </p>
                        <p>
                            <i class="fa fa-phone-alt me-3 text-light"></i>
                            <a href="tel:+255712483688" class="text-light text-decoration-none">+255xxxxxxx</a>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Copyright -->
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.025)">
            ©
            <?php
            echo date("Y");
            ?>
            Copyright <span>Green Genesis Africa LTD</span>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-success btn-floating position-fixed bottom-0 end-0 m-3 d-none" onclick="scrollToTop()">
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