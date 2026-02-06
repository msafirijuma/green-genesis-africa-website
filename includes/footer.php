  </main>

  <!-- Footer -->
  <footer class="bg-dark-green text-white py-4 mt-5">
    <div class="container text-center">
      <p>&copy; <?php echo date("Y"); ?> Green Genesis Africa LTD. All rights reserved.</p>
      <p>Dar es Salaam, Tanzania | Committed to Sustainable Agriculture & Community Empowerment</p>
      <!-- Social links -->
      <div class="mt-3">
        <a href="https://wa.me/your-number" class="text-white me-3"><i class="fab fa-whatsapp fa-2x"></i></a>
        <a href="https://facebook.com/your-page" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
        <a href="https://twitter.com/your-handle" class="text-white me-3"><i class="fab fa-twitter fa-2x"></i></a>
        <a href="https://instagram.com/your-handle" class="text-white"><i class="fab fa-instagram fa-2x"></i></a>
      </div>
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