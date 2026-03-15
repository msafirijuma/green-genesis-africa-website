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

      <!-- Slide 1: Women in tobacco field -->
      <div class="carousel-item active">
        <img src="assets/images/hero/tob.jpg" class="d-block w-100" style="height: 80vh;" alt="Women farmers working in tobacco field Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h1 class="display-4 fw-bold text-white text-shadow"><?php echo $configSiteName; ?></h1>
          <p class="lead text-white text-shadow">Sustainable Agribusiness - Empowering Communities, Growing Tanzania</p>
          <a href="pages/contact.php" class="btn btn-lg btn-primary mt-3">Get in Touch</a>
        </div>
      </div>

      <!-- Slide 2: Crops plantation -->
      <div class="carousel-item">
        <img src="assets/images/hero/processing2.jpg" class="d-block w-100" style="height: 80vh;" alt="Avocado plantation in Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="display-5 fw-bold text-white text-shadow">Diverse High-Quality Products</h2>
          <p class="lead text-white text-shadow">Tobacco, Maize, Perishable goods(Avocados), Livestock - For Local and Export Markets</p>
          <a href="pages/products.php" class="btn btn-lg btn-outline-light mt-3">Explore Products</a>
        </div>
      </div>

      <!-- Slide 3: Crops field sustainable -->
      <div class="carousel-item">
        <img src="assets/images/products/farming-practices10.jpg" class="d-block w-100" style="height: 80vh;" alt="Sustainable crops farming in Tanzania">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center" data-aos="fade-up" data-aos-duration="1000">
          <h2 class="display-5 fw-bold text-white text-shadow">Sustainable Farming Practices</h2>
          <p class="lead text-white text-shadow">Eco-friendly, Water Conservation, Soil Health - For Long-term Productivity</p>
          <a href="pages/quality-sustainability.php" class="btn btn-lg btn-primary mt-3">Learn More</a>
        </div>
      </div>

      <!-- Slide 4: Community -->
      <div class="carousel-item">
        <img src="assets/images/hero/avocado3.jpg" class="d-block w-100" style="height: 80vh;" alt="Community hands holding seedling">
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
<section class="py-5 mt-3" data-aos="zoom-in" data-aos-duration="800">
  <div class="container text-center">
    <h2 class="mb-4">Welcome to <span class="span-title-color"><?php echo $configSiteName; ?></span></h2>
    <p class="lead mb-5">A growing agribusiness committed to sustainable production, trading, and supply of high-quality products across Tanzania and beyond.</p>
    <div class="row justify-content-center mx-auto">
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-1 shadow-sm">
          <div class="card-body">
            <i class="fas fa-seedling fa-3x text-success mb-3"></i>
            <h5 class="card-title" style="color: #ff9900">Sustainable Practices</h5>
            <p>Eco-friendly farming, water conservation, and soil health for long-term impact.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-1 shadow-sm">
          <div class="card-body">
            <i class="fas fa-globe-africa fa-3x text-success mb-3"></i>
            <h5 class="card-title" style="color: #ff9900">Wide Network</h5>
            <p>Sourcing from multiple regions: Tabora, Mbeya, Songwe, Sumbawanga, Songea,  Arusha, and more.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-1 shadow-sm">
          <div class="card-body">
            <i class="fas fa-handshake fa-3x text-success mb-3"></i>
            <h5 class="card-title" style="color: #ff9900">Partnerships</h5>
            <p>Collaborating with farmers groups, processors, and export partners.</p>
          </div>
        </div>
      </div>
    </div>
    <a href="pages/contact.php" class="btn btn-success btn-lg mt-4">Send Inquiry Now</a>
  </div>
</section>

<!-- Google Maps Location -->
<section class="py-5 pt-4 bg-white" id="location-map" data-aos="fade-up" data-aos-duration="800">
  <div class="container">
    <h2 class="text-center">Our Operations in Tanzania</h2>
    <div class="title-heading-line mb-3"></div>
    <p class="text-center lead mb-4">Headquartered in Dar es Salaam, with farmland in Tabora & Urambo, and sourcing across regions like Mbeya, Njombe, Arusha, and more.</p>
    <div class="rounded overflow-hidden shadow">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.6416482791865!2d39.28082477413986!3d-6.813367866639729!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4b1901e28bc7%3A0x2917b99eeb36e7bc!2sSeifee%20Mansion!5e0!3m2!1sen!2stz!4v1773459019929!5m2!1sen!2stz" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <p class="text-center mt-3 small text-muted">
      Approximate base in Dar es Salaam. Explore our sourcing regions on the map.
    </p>
    <div class="text-center mt-4">
      <a href="" target="_blank" class="btn btn-outline-success me-0 me-lg-2">
        View Tabora Farmland <i class="fas fa-external-link-alt ms-2"></i>
      </a>
      <a href="pages/contact.php" class="btn btn-primary mt-2 mt-lg-0">
        Contact Us for Details <i class="fas fa-envelope ms-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- Zones Map  -->
<section class="pt-4 pb-5 bg-white" id="operations-map" data-aos="fade-up">
  <div class="container text-center">
    <h2 class="title-heading">Our Sourcing Network Across Tanzania</h2>
    <div class="title-heading-line mb-3"></div>
    <p class="lead mb-4">Our network spans multiple zones for reliable supply of maize, avocado, tobacco, livestock, and more.</p>

    <!-- Simple Zone Cards -->
    <div class="row g-4 justify-content-center mx-auto py-4 px-2 shadow-sm rounded">
      <!-- Northern Zone -->
      <div class="col-md-4 col-lg-3">
        <div class="card zone-card border-1 shadow-lg text-center h-100">
          <div class="card-body py-5">
            <h4 class="text-success">Northern Zone</h4>
            <p class="text-muted">Kilimanjaro, Arusha & Manyara area</p>
          </div>
          <div class="card-footer bg-success text-white" data-bs-toggle="modal" data-bs-target="#modalNorthernZone" style="cursor: pointer;">
            <i class="fas fa-info-circle me-2"></i>
            <small class="text-white">Click to view sourcing regions</small>
          </div>
        </div>
      </div>

      <!-- Coastal Zone -->
      <div class="col-md-4 col-lg-3">
        <div class="card zone-card border-1 shadow-lg text-center h-100">
          <div class="card-body py-5">
            <h4 class="text-success">Coastal Zone</h4>
            <p class="text-muted">Tanga, Pwani, Mtwara and Lindi</p>
          </div>
          <div class="card-footer bg-success text-white" data-bs-toggle="modal" data-bs-target="#modalCoastalZone" style="cursor: pointer;">
            <i class="fas fa-info-circle me-2"></i>
            <small class="text-white">Click to view sourcing regions</small>
          </div>
        </div>
      </div>

      <!-- Central Zone -->
      <div class="col-md-4 col-lg-3">
        <div class="card zone-card border-1 shadow-lg text-center h-100">
          <div class="card-body py-5">
            <h4 class="text-success">Central Zone</h4>
            <p class="text-muted">Dodoma, Singida and Tabora</p>
          </div>
          <div class="card-footer bg-success text-white" data-bs-toggle="modal" data-bs-target="#modalCentralZone" style="cursor: pointer;">
            <i class="fas fa-info-circle me-2"></i>
            <small class="text-white">Click to view sourcing regions</small>
          </div>
        </div>
      </div>

      <!-- Southern Highland Zone -->
      <div class="col-md-4 col-lg-3">
        <div class="card zone-card border-1 shadow-lg text-center h-100">
          <div class="card-body py-5">
            <h4 class="text-success">Southern Highland Zone</h4>
            <p class="text-muted">Mbeya, Songwe, Sumbawanga, Songea and Njombe</p>
          </div>
          <div class="card-footer bg-success text-white" data-bs-toggle="modal" data-bs-target="#modalSouthernZone" style="cursor: pointer;">
            <i class="fas fa-info-circle me-2"></i>
            <small class="text-white">Click to view sourcing regions</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal for Northern Zone -->
<div class="modal fade" id="modalNorthernZone" tabindex="-1" aria-labelledby="modalNorthernZoneLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalNorthernZoneLabel">Northern Zone</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="lead">Key sourcing regions in the Northern Zone:</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Kilimanjaro</li>
          <li class="list-group-item">Arusha</li>
          <li class="list-group-item">Manyara</li>
        </ul>
        <p class="mt-4">This zone supports our avocado and livestock sourcing.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Coastal Zone -->
<div class="modal fade" id="modalCoastalZone" tabindex="-1" aria-labelledby="modalCoastalZoneLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalCoastalZoneLabel">Coastal Zone</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="lead">Key sourcing regions in the Coastal Zone:</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Tanga</li>
          <li class="list-group-item">Pwani</li>
          <li class="list-group-item">Mtwara</li>
          <li class="list-group-item">Lindi</li>
        </ul>
        <p class="mt-4">This zone supports our Avocado, Spice and Cashew Nuts sourcing.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Central Zone -->
<div class="modal fade" id="modalCentralZone" tabindex="-1" aria-labelledby="modalCentralZoneLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalCentralZoneLabel">Central Zone</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="lead">Key sourcing regions in the Central Zone:</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Dodoma</li>
          <li class="list-group-item">Singida</li>
          <li class="list-group-item">Tabora</li>
        </ul>
        <p class="mt-4">This zone is a major contributor to our maize, tobacco, and livestock supply chains.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Southern Zone -->
<div class="modal fade" id="modalSouthernZone" tabindex="-1" aria-labelledby="modalSouthernZoneLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalSouthernZoneLabel">Southern Zone</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="lead">Key sourcing regions in the Southern Zone:</p>
        <ul class="list-group list-group-flush">
          <li class="list-group-item">Mbeya</li>
          <li class="list-group-item">Songwe</li>
          <li class="list-group-item">Sumbawanga</li>
          <li class="list-group-item">Songea</li>
          <li class="list-group-item">Njombe</li>
        </ul>
        <p class="mt-4">This zone is a major contributor to our maize and avocado.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Testimonials Carousel -->
<section class="py-5 bg-success text-white" id="testimonials" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center mb-5">What Our Partners Say</h2>
    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Our yields have doubled since partnering with Green Genesis. The quality seeds and training have transformed our farm and family life."</p>
            <p class="fw-bold">- Jackson Razor Kawemba</p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Green Genesis has given our cooperative stable markets and fair prices. We can now invest in education and health."</p>
            <p class="fw-bold">- Estar Giyaka</p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="text-center px-5">
            <p class="lead fst-italic">"Sustainable practices taught by Green Genesis have restored our soil health and reduced costs significantly."</p>
            <p class="fw-bold">- John Ralyuu</p>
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
        <p class="lead">Acres of Farmland Managed</p>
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

<!-- Export Countries Section -->
<section class="pb-5 bg-light" id="export-countries" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center">Countries We Export To</h2>
    <div class="title-heading-line mb-5"></div>
    <div class="row g-4 justify-content-center">
      <!-- Kenya -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/commons/4/49/Flag_of_Kenya.svg" alt="Kenya Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">Kenya</h5>
            <p class="card-text small text-muted">Partner for sustainable products export.</p>
          </div>
        </div>
      </div>

      <!-- Uganda -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/commons/4/4e/Flag_of_Uganda.svg" alt="Uganda Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">Uganda</h5>
            <p class="card-text small text-muted">Key market for our agricultural goods.</p>
          </div>
        </div>
      </div>

      <!-- Rwanda -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/commons/1/17/Flag_of_Rwanda.svg" alt="Rwanda Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">Rwanda</h5>
            <p class="card-text small text-muted">Expanding trade in the region.</p>
          </div>
        </div>
      </div>

      <!-- UAE -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/commons/c/cb/Flag_of_the_United_Arab_Emirates.svg" alt="UAE Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">UAE</h5>
            <p class="card-text small text-muted">International partner for premium exports.</p>
          </div>
        </div>
      </div>

      <!-- India -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/en/4/41/Flag_of_India.svg" alt="India Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">India</h5>
            <p class="card-text small text-muted">Growing market for our products.</p>
          </div>
        </div>
      </div>

      <!-- Zambia -->
      <div class="col-md-4 col-lg-3">
        <div class="card border-1 shadow h-100 text-center">
          <img src="https://upload.wikimedia.org/wikipedia/commons/0/06/Flag_of_Zambia.svg" alt="Zambia Flag" class="card-img-top p-3" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title">Zambia</h5>
            <p class="card-text small text-muted">Strategic export destination in Southern Africa.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="pb-5 pt-5 bg-light" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center title-heading">Meet Our Dedicated Team</h2>
    <div class="title-heading-line mb-3"></div>
    <p class="text-center lead mb-5">Driving innovation, quality, and sustainability in Tanzanian agriculture.</p>
    <div class="row justify-content-center mx-auto">
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="100">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/joseph-sama.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Joseph H Sama" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Joseph H Sama</h5>
            <p class="text-muted">Director</p>
            <p>Strategic management, business development, operations oversight.</p>
          </div>
          <!-- <div class="card-footer bg-success text-white">
            <a href="https://facebook.com/greengenesis" target="_blank" class="text-white me-3"><i class="fab fa-facebook fa-xl"></i></a>
            <a href="https://instagram.com/greengenesis_africa" target="_blank" class="text-white me-3"><i class="fab fa-instagram fa-xl"></i></a>
            <a href="https://twitter.com/greengenesis_tz" target="_blank" class="text-white"><i class="fab fa-twitter fa-xl"></i></a>
          </div> -->
        </div>
      </div>
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="200">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/eugenia-antony.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Eugenia Antony" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Eugenia Antony</h5>
            <p class="text-muted">Operation & Quality Assurance Manager</p>
            <p>Eugenia ensures product quality through inspections and audits.</p>
          </div>
          <!-- <div class="card-footer bg-success text-white">
            <a href="https://facebook.com/greengenesis" target="_blank" class="text-white me-3"><i class="fab fa-facebook fa-xl"></i></a>
            <a href="https://instagram.com/greengenesis_africa" target="_blank" class="text-white me-3"><i class="fab fa-instagram fa-xl"></i></a>
            <a href="https://twitter.com/greengenesis_tz" target="_blank" class="text-white"><i class="fab fa-twitter fa-xl"></i></a>
          </div> -->
        </div>
      </div>
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="200">
        <div class="card text-center border-1 shadow-sm">
          <img src="assets/images/team/anita-mtalemwa.jpg" class="card-img-top rounded-circle mx-auto mt-3" alt="Anitha Mtalemwa" style="width:150px;height:150px;object-fit:cover;">
          <div class="card-body">
            <h5>Anitha Mtalemwa</h5>
            <p class="text-muted">Sales & Marketing Manager</p>
            <p>Anitha handles market development, network distribution, and customer relations.</p>
          </div>
          <!-- <div class="card-footer bg-success text-white">
            <a href="https://facebook.com/greengenesis" target="_blank" class="text-white me-3"><i class="fab fa-facebook fa-xl"></i></a>
            <a href="https://instagram.com/greengenesis_africa" target="_blank" class="text-white me-3"><i class="fab fa-instagram fa-xl"></i></a>
            <a href="https://twitter.com/greengenesis_tz" target="_blank" class="text-white"><i class="fab fa-twitter fa-xl"></i></a>
          </div> -->
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="pages/team.php" class="btn btn-primary">View Full Team</a>
    </div>
  </div>
</section>

<!-- Trusted Industry Partners Section with Marquee Scrolling -->
<section class="py-5 bg-white" id="trusted-partners" data-aos="fade-up">
  <div class="container">
    <h2 class="text-center title-heading">Our Trusted Industry Partners</h2>
    <div class="title-heading-line mb-5"></div>
    <div class="marquee-wrapper overflow-hidden d-flex justify-content-center" style="width: 80%; position: relative; height: 250px; margin: 0 auto;">
      <div class="marquee d-flex align-items-center">
        <!-- Original logos -->
        <img title="Cooperative and Rural Development Bank" src="assets/images/partners/crdb-logo.png" alt="CRDB Logo">
        <img title="National Bank of Commerce" src="assets/images/partners/nbc-logo.png" alt="NBC Logo">
        <img title="Tanzania Plant Health and Pesticides Authority" src="assets/images/certifications/tphpa-logo.png" alt="TPHPA Logo">
        <img title="Trade Tanzania" src="assets/images/partners/tan-trade-logo.jpg" alt="Trade Tanzania Logo">
        <img title="eKilimo" src="assets/images/certifications/e-kilimo-logo.png" alt="eKilimo Logo">
        <img title="COPRA" src="assets/images/partners/copra-logo.png" alt="COPRA Logo">
        <img title="Tanzania Tobacco Board" src="assets/images/certifications/ttb-logo.jfif" alt="TTB Logo">

        <!-- Multiple instances for seamless loop --> 
        <!-- <img title="Cooperative and Rural Development Bank" src="assets/images/partners/crdb-logo.png" alt="CRDB Logo">
        <img title="National Bank of Commerce" src="assets/images/partners/nbc-logo.png" alt="NBC Logo">
        <img title="Tanzania Plant Health and Pesticides Authority" src="assets/images/certifications/tphpa-logo.png" alt="TPHPA Logo">
        <img title="Trade Tanzania" src="assets/images/partners/tan-trade-logo.jpg" alt="Trade Tanzania Logo">
        <img title="eKilimo" src="assets/images/certifications/e-kilimo-logo.png" alt="eKilimo Logo">
        <img title="COPRA" src="assets/images/partners/copra-logo.png" alt="COPRA Logo">
        <img title="Tanzania Tobacco Board" src="assets/images/certifications/ttb-logo.jfif" alt="TTB Logo">  -->
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/script.js"></script>