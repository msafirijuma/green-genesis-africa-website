<?php 
$page_title = "Home";
include 'includes/header.php'; 
$config = require_once 'includes/config.php';
$configSiteName = $config['site_name'];
?>

<!-- Hero Carousel -->
<section class="hero-carousel position-relative pb-5">
  <div id="homeCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-inner">

      <!-- Slide 1: women in tobacco field -->
      <div class="carousel-item active">
        <img src="assets/images/products/IMG-20260202-WA0031.jpg" class="d-block w-100" alt="Women farmers working in tobacco field Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h1 class="display-4 fw-bold text-white text-shadow"><?php echo $configSiteName; ?></h1>
          <p class="lead text-white text-shadow">Sustainable Agribusiness - Empowering Communities, Growing Tanzania</p>
          <a href="pages/contact.php" class="btn btn-lg btn-primary mt-3">Get in Touch</a>
        </div>
      </div>

      <!-- Slide 2: Avocado plantation -->
      <div class="carousel-item">
        <img src="assets/images/products/IMG-20260202-WA0036.jpg" class="d-block w-100" alt="Avocado plantation in Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="display-5 fw-bold text-white text-shadow">Diverse High-Quality Products</h2>
          <p class="lead text-white text-shadow">Tobacco, Maize, Avocado (Hass & Fuerte), Livestock - For Local and Export Markets</p>
          <a href="pages/products.php" class="btn btn-lg btn-outline-light mt-3">Explore Products</a>
        </div>
      </div>

      <!-- Slide 3: Maize field sustainable -->
      <div class="carousel-item">
        <img src="assets/images/maize.jfif" class="d-block w-100" alt="Sustainable maize farming in Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="display-5 fw-bold text-white text-shadow">Sustainable Farming Practices</h2>
          <p class="lead text-white text-shadow">Eco-friendly, Water Conservation, Soil Health - For Long-term Productivity</p>
          <a href="pages/sustainable.php" class="btn btn-lg btn-primary mt-3">Learn More</a>
        </div>
      </div>

      <!-- Slide 4: Hands with plant (community unity) -->
      <div class="carousel-item">
        <img src="assets/images/products/IMG-20260202-WA0022.jpg" class="d-block w-100" alt="Community hands holding seedling">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="display-5 fw-bold text-white text-shadow">Together We Grow</h2>
          <p class="lead text-white text-shadow">Partnering with Farmers Groups, Cooperatives & Processors for Sustainable Impact</p>
          <a href="pages/contact.php" class="btn btn-lg btn-primary mt-3">Partner With Us</a>
        </div>
      </div>

    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>
  </div>
  
  <div class="carousel-overlay position-absolute top-0 start-0 w-100 h-100"></div>
</section>

<!-- Quick Intro Cards -->
<section class="py-5 mt-5" data-aos="zoom-in" data-aos-duration="800">
  <div class="container text-center">
    <h2 class="mb-4">Welcome to <?php echo $configSiteName; ?></h2>
    <p class="lead mb-5">A growing agribusiness committed to sustainable production, trading, and supply of high-quality products across Tanzania and beyond.</p>
    <div class="row">
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <i class="fas fa-seedling fa-3x text-success mb-3"></i>
            <h5>Sustainable Practices</h5>
            <p>Eco-friendly farming, water conservation, and soil health for long-term impact.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <i class="fas fa-globe-africa fa-3x text-success mb-3"></i>
            <h5>Wide Network</h5>
            <p>Sourcing from multiple regions: Tabora, Mbeya, Arusha, and more.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <i class="fas fa-handshake fa-3x text-success mb-3"></i>
            <h5>Partnerships</h5>
            <p>Collaborating with farmers groups, processors, and export partners.</p>
          </div>
        </div>
      </div>
    </div>
    <a href="pages/contact.php" class="btn btn-success btn-lg mt-4">Send Inquiry Now</a>
  </div>
</section>

<!-- Google Maps Location -->
<section class="py-5 bg-white" id="location-map" data-aos="fade-up" data-aos-duration="800">
  <div class="container">
    <h2 class="text-center mb-4">Our Operations in Tanzania</h2>
    <p class="text-center lead mb-4">Headquartered in Dar es Salaam, with farmland in Tabora & Urambo, and sourcing across regions like Mbeya, Njombe, Arusha, and more.</p>
    
    <div class="ratio ratio-21x9 shadow-lg rounded overflow-hidden">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.000000000000!2d39.283000000000!3d-6.800000000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4b5c6b6b6b6b%3A0x1234567890abcdef!2sDar%20es%20Salaam%2C%20Tanzania!5e0!3m2!1sen!2sus!4v1690000000000!5m2!1sen!2sus" 
        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <p class="text-center mt-3 small text-muted">
      Approximate base in Dar es Salaam. Explore our sourcing regions on the map.
    </p>
    <div class="text-center mt-4">
      <a href="https://www.google.com/maps/search/?api=1&query=Tabora,+Tanzania" target="_blank" class="btn btn-outline-success me-0 me-lg-2">
        View Tabora Farmland <i class="fas fa-external-link-alt ms-2"></i>
      </a>
      <a href="pages/contact.php" class="btn btn-primary mt-2 mt-lg-0">
        Contact Us for Details <i class="fas fa-envelope ms-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- Testimonials Carousel -->
<section class="py-5 bg-success text-white" id="testimonials" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center mb-5">What Our Partners Say</h2>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Our yields have doubled since partnering with Green Genesis. The quality seeds and training have transformed our farm and family life."</p>
            <p class="fw-bold">- Mama Aisha, Mbeya Region Farmer</p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Green Genesis has given our cooperative stable markets and fair prices. We can now invest in education and health."</p>
            <p class="fw-bold">- Mr. Juma, Songwe Cooperative Leader</p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Sustainable practices taught by Green Genesis have restored our soil health and reduced costs significantly."</p>
            <p class="fw-bold">- Mrs. Fatuma, Tabora Farmer</p>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</section>

<!-- Stats Counters Section -->
<section class="py-5 bg-light" id="stats" data-aos="fade-up">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
        <h3 class="display-4 fw-bold text-success counter" data-target="150">0</h3>
        <p class="lead">Hectares of Farmland Managed</p>
      </div>
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
        <h3 class="display-4 fw-bold text-success counter" data-target="500">0</h3>
        <p class="lead">Smallholder Farmers Partnered</p>
      </div>
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <h3 class="display-4 fw-bold text-success counter" data-target="30">0%</h3>
        <p class="lead">Average Yield Improvement (%)</p>
      </div>
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="400">
        <h3 class="display-4 fw-bold text-success counter" data-target="5">0</h3>
        <p class="lead">Regions Sourced From</p>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-light" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center mb-5">Meet Our Dedicated Team</h2>
    <p class="text-center lead mb-5">Driving innovation, quality, and sustainability in Tanzanian agriculture.</p>
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="100">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/joseph-sama.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Joseph H Sama" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Joseph H Sama</h5>
            <p class="text-muted">Director</p>
            <p>Strategic management, business development, operations oversight.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="200">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/eugenia-antony.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Eugenia Antony" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Eugenia Antony</h5>
            <p class="text-muted">Operation & Quality Assurance Manager</p>
            <p>Ensures product quality through inspections and audits.</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="200">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/anita-mtalemwa.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Eugenia Antony" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Anita Mtalemwa</h5>
            <p class="text-muted">Operation & Quality Assurance Manager</p>
            <p>Ensures product quality through inspections and audits.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="pages/team.php" class="btn btn-primary">View Full Team</a>
    </div>
  </div>
</section>

<?php include 'includes/footer1.php'; ?>
<script src="assets/js/script.js"></script>