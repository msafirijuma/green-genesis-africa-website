<?php 
$page_title = "Contact Us | Green Genesis Africa LTD";
session_start();

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include '../includes/header.php'; 
?>

<!-- Floating WhatsApp Button with Animation -->
<a href="https://wa.me/255655722241" 
    title="Open WhatsApp Chat"
    target="_blank" 
    class="whatsapp-float position-fixed bottom-50 start-0 m-4 btn btn-success btn-md rounded-circle shadow-md d-flex align-items-center justify-content-center" 
    style="z-index: 9999; width:65px; height:65px; font-size:2.0rem; animation: pulse 2s infinite;">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Hero -->
<section class="py-4 bg-success text-white text-center position-relative overflow-hidden" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/hero/contact-hero.jpg'); background-size: cover; background-position: center; min-height: 40vh; display: flex; align-items: center;">
  <div class="container py-5 my-3" data-aos="fade-up">
    <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
    <p class="lead">We're here to help! Whether you're inquiring about products, partnerships, or collaboration, drop us a message.</p>
  </div>
</section>

<!-- Contact Content -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 mx-auto">
      <!-- Contact Form -->
      <div class="col-lg-6" data-aos="fade-right">
        <div class="card border-0 shadow-lg">
          <div class="card-header bg-success text-white text-center">
            <h3>Send Your Inquiry</h3>
          </div>
          <div class="card-body">
            <?php if (isset($_GET['status'])): ?>
              <!-- alert with close button -->
              <div class="alert alert-<?php echo $_GET['status'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php 
                  if ($_GET['status'] === 'success') echo "Message sent successfully! We'll get back to you soon.";
                  elseif ($_GET['status'] === 'error') echo "There was an error sending your message. Please try again or contact us directly.";
                  elseif ($_GET['status'] === 'invalid') echo "Invalid request. Please fill the form correctly.";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <form action="../process.php" method="POST" id="contactForm" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

              <!-- Honeypot field – detecting bots -->
              <div style="display:none;">
                <input type="text" name="website_url" value="" autocomplete="off">
              </div>

              <div class="mb-3">
                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" placeholder="Name should have atleast 2 characters" class="form-control" id="name" name="name" required minlength="2" maxlength="100">
                <div class="invalid-feedback">Name must be 2-100 characters.</div>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" placeholder="example@gmail.com" class="form-control" id="email" name="email" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number (with country code) <span class="text-danger">*</span></label>
                <input type="tel" placeholder="Phone must be valid format (e.g. +255712345678)." class="form-control" id="phone" name="phone" required pattern="\+?[0-9]{9,15}">
                <div class="invalid-feedback">Phone must be valid format (e.g. +255712345678).</div>
              </div>

              <div class="mb-3">
                <label for="product" class="form-label">Interested In</label>
                <select class="form-select" id="product" name="product">
                  <option value="">Select (optional)</option>
                  <option value="Tobacco">Tobacco</option>
                  <option value="Maize">Maize</option>
                  <option value="Livestock">Livestock</option>
                  <option value="Avocado">Avocado</option>
                  <option value="Partnership">Partnership / Collaboration</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="message" class="form-label">Your Message <span class="text-danger">*</span></label>
                <textarea class="form-control" placeholder="Write your inquiry here with atleast 10 characters." id="message" name="message" rows="5" required minlength="10" maxlength="1000"></textarea>
                <div class="invalid-feedback">Message must be at least 10 characters.</div>
              </div>

              <button type="submit" class="btn btn-success btn-lg w-100">Send Message</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Contact Details & Map -->
      <div class="col-lg-6 pt-2 pb-4" data-aos="fade-left">
        <div class="card border-0 shadow-lg h-100">
          <div class="card-body">
            <h3 class="text-success mb-4">Our Contact Details</h3>
            <ul class="list-unstyled">
              <li class="mb-4"><img src="../assets/images/logo1.png" alt="Green Genesis Africa Logo" class="img-fluid me-3" style="max-width: 60px; height: auto;">Green Genesis Africa Limited</li>
              <li class="mb-4"><i class="fas fa-phone text-success me-2 fa-lg"></i>
                <a href="tel:+255655722241" class="text-decoration-none text-dark">+255 655 722 241</a> / 
                <a href="tel:+255747846822" class="text-decoration-none text-dark">+255 747 846 822</a>
              </li>
              <li class="mb-4"><i class="fas fa-envelope text-success me-3 fa-lg"></i>gga.limited@yahoo.com</li>
              <li class="mb-4"><i class="fab fa-whatsapp text-success me-2 fa-lg"></i>
                <a href="https://wa.me/255655722241" target="_blank" class="text-decoration-none text-dark">+255 655 722 241</a>
              </li>
              
              <!-- Address -->
              <li><i class="fas fa-map-marker-alt text-success me-3 fa-lg"></i><span>Head Office</span>
                <div class="ms-5 mt-2">
                  <span class="d-inline-block muted mb-2">P.O Box 72541, Dar es salaam</span><br>
                  <span class="d-inline-block muted mb-2">Ilala, CBD ward Kisutu</span><br>
                  <span class="d-inline-block muted mb-2">Seifee House 2nd floor, Postcode 11104,</span><br>
                  <span class="d-inline-block muted mb-2">U.W.T Bibi Titi, plot no 37</span>
                </div>
              </li>
            </ul>

            <h5 class="text-success mt-4 mb-3">Follow Us</h5>
            <div class="mb-4">
              <a href="https://facebook.com/greengenesis_africa" target="_blank" class="text-success me-4"><i class="fab fa-facebook fa-2x"></i></a>
              <a href="https://instagram.com/greengenesis.tz" target="_blank" class="text-success me-4"><i class="fab fa-instagram fa-2x"></i></a>
              <a href="https://twitter.com/greengenesis_tz" target="_blank" class="text-success"><i class="fab fa-twitter fa-2x"></i></a>
            </div>

            <h5 class="text-success mb-3">Find Us</h5>
            <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31693.132833751697!2d39.24735081083983!3d-6.8133731999999965!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4b1901e28bc7%3A0x2917b99eeb36e7bc!2sSeifee%20Mansion!5e0!3m2!1sen!2stz!4v1770733080356!5m2!1sen!2stz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>

<!-- Client-side Validation Script -->
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
  let isValid = true;
  const form = e.target;

  // Name
  const name = form.name;
  if (name.value.trim().length < 2 || name.value.trim().length > 100) {
    name.classList.add('is-invalid');
    isValid = false;
  } else {
    name.classList.remove('is-invalid');
  }

  // Email
  const email = form.email;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email.value.trim())) {
    email.classList.add('is-invalid');
    isValid = false;
  } else {
    email.classList.remove('is-invalid');
  }

  // Phone
  const phone = form.phone;
  const phoneRegex = /^\+?[0-9]{9,15}$/;
  if (!phoneRegex.test(phone.value.trim())) {
    phone.classList.add('is-invalid');
    isValid = false;
  } else {
    phone.classList.remove('is-invalid');
  }

  // Message
  const message = form.message;
  if (message.value.trim().length < 10 || message.value.trim().length > 1000) {
    message.classList.add('is-invalid');
    isValid = false;
  } else {
    message.classList.remove('is-invalid');
  }

  if (!isValid) {
    e.preventDefault();
    alert('Please correct the errors in the form.');
  }
});
</script>
<script src="../assets/js/script.js"></script>