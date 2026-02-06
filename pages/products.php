<?php 
$page_title = "Our Products | Green Genesis Africa LTD";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section class="py-5 bg-success text-white text-center" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/hero/products-hero.jpg'); background-size: cover; background-position: center; min-height: 50vh; display: flex; align-items: center;">
  <div class="container" data-aos="fade-up">
    <h1 class="display-4 fw-bold mb-3">Our Product Range</h1>
    <p class="lead">High-quality, sustainably sourced agricultural products from Tanzania</p>
  </div>
</section>

<!-- Products Grid -->
<section class="py-5">
  <div class="container">
    <p class="text-center lead mb-5">Premium agricultural products with strict quality assurance, traceability, and compliance with national and international standards.</p>

    <div class="row g-4">
      <!-- Tobacco -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-lg text-center">
          <img src="../assets/images/products/IMG-20260202-WA0036.jpg" class="card-img-top" alt="Tobacco Field" style="height:180px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Tobacco</h5>
            <p class="card-text small">Flue-Cured Virginia & Air-Cured Tobacco</p>
            <button class="btn btn-outline-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalTobacco">Learn More</button>
          </div>
        </div>
      </div>

      <!-- Maize -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-lg text-center">
          <img src="../assets/images/products/IMG-20260202-WA0059.jpg" class="card-img-top" alt="Maize Field" style="height:180px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Maize</h5>
            <p class="card-text small">High-quality maize from reliable sources</p>
            <button class="btn btn-outline-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalMaize">Learn More</button>
          </div>
        </div>
      </div>

      <!-- Livestock -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-lg text-center">
          <img src="../assets/images/products/IMG-20260202-WA0058.jpg" class="card-img-top" alt="Livestock Herd" style="height:180px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Livestock</h5>
            <p class="card-text small">Cattle, goats, and sheep</p>
            <button class="btn btn-outline-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalLivestock">Learn More</button>
          </div>
        </div>
      </div>

      <!-- Avocado -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="card h-100 border-0 shadow-lg text-center">
          <img src="../assets/images/products/IMG-20260202-WA0031.jpg" class="card-img-top" alt="Avocado Orchard" style="height:180px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Avocado</h5>
            <p class="card-text small">Hass, Fuerte, and local varieties</p>
            <button class="btn btn-outline-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalAvocado">Learn More</button>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5" data-aos="zoom-in">
      <a href="../pages/contact.php" class="btn btn-success btn-lg">Inquire About Our Products</a>
      <p class="mt-3 text-muted">Contact us for specifications, certifications, bulk orders, or export inquiries.</p>
    </div>
  </div>
</section>

<!-- Modals with Gallery + Certifications + Logos -->
<div class="modal fade" id="modalTobacco" tabindex="-1" aria-labelledby="modalTobaccoLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTobaccoLabel">Tobacco</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-7">
            <!-- Gallery Carousel -->
            <div id="tobaccoCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="assets/images/products/tobacco-field.jpg" class="d-block w-100 rounded" alt="Tobacco Field">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/tobacco-leaves.jpg" class="d-block w-100 rounded" alt="Flue-Cured Virginia Tobacco Leaves">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/tobacco-harvest.jpg" class="d-block w-100 rounded" alt="Tobacco Harvest">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#tobaccoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#tobaccoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          </div>

          <div class="col-md-5">
            <p><strong>Varieties:</strong> Flue-Cured Virginia and Air-Cured Tobacco</p>
            <p><strong>Sourcing & Production:</strong> Primarily from our 150 hectares in Tabora and Urambo regions.</p>
            <p><strong>Certifications & Quality Standards:</strong></p>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success me-2"></i>Traceability from farm to buyer</li>
              <li><i class="fas fa-check text-success me-2"></i>Regular internal audits and field inspections</li>
              <li><i class="fas fa-check text-success me-2"></i>Compliance with TBS (Tanzania Bureau of Standards) and international export regulations</li>
              <li><i class="fas fa-check text-success me-2"></i>Ethical and sustainable farming practices (no organic certification yet, but aligned with eco-friendly methods)</li>
              <li><i class="fas fa-check text-success me-2"></i>Full documentation and quality assurance systems</li>
            </ul>

            <!-- Certification Logos -->
            <div class="mt-4">
              <h6 class="mb-2">Certifications & Compliance</h6>
              <img src="assets/images/certifications/tbs-logo.png" alt="TBS Certification" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/traceability-icon.png" alt="Traceability" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/sustainable-icon.png" alt="Sustainable Practices" style="height:50px;">
              <!-- Add real logos if available (e.g. GlobalG.A.P., Rainforest Alliance if certified) -->
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="../pages/contact.php" class="btn btn-success">Inquire Now</a>
      </div>
    </div>
  </div>
</div>

<!-- Repeat similar structure for Maize, Livestock, Avocado modals -->
<!-- Maize Modal -->
<div class="modal fade" id="modalMaize" tabindex="-1" aria-labelledby="modalMaizeLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalMaizeLabel">Maize</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-7">
            <div id="maizeCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="assets/images/products/maize-field.jpg" class="d-block w-100 rounded" alt="Maize Field">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/maize-harvest.jpg" class="d-block w-100 rounded" alt="Maize Harvest">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/maize-grains.jpg" class="d-block w-100 rounded" alt="Maize Grains">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#maizeCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#maizeCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          </div>

          <div class="col-md-5">
            <p><strong>Sourcing Regions:</strong> Songwe, Songea, and Rukwa Regions</p>
            <p><strong>Certifications & Quality Standards:</strong></p>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success me-2"></i>Full traceability from farm to buyer</li>
              <li><i class="fas fa-check text-success me-2"></i>Compliance with food safety and TBS standards</li>
              <li><i class="fas fa-check text-success me-2"></i>Regular quality audits and documentation</li>
              <li><i class="fas fa-check text-success me-2"></i>Sustainable sourcing through farmer cooperatives</li>
            </ul>
            <div class="mt-4">
              <h6 class="mb-2">Certifications & Compliance</h6>
              <img src="assets/images/certifications/tbs-logo.png" alt="TBS Certification" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/food-safety-icon.png" alt="Food Safety" style="height:50px; margin-right:10px;">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="../pages/contact.php" class="btn btn-success">Inquire Now</a>
      </div>
    </div>
  </div>
</div>

<!-- Livestock Modal -->
<div class="modal fade" id="modalLivestock" tabindex="-1" aria-labelledby="modalLivestockLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLivestockLabel">Livestock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-7">
            <div id="livestockCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="assets/images/products/livestock-herd.jpg" class="d-block w-100 rounded" alt="Livestock Herd">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/cattle-grazing.jpg" class="d-block w-100 rounded" alt="Cattle Grazing">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/goats.jpg" class="d-block w-100 rounded" alt="Goats">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#livestockCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#livestockCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          </div>

          <div class="col-md-5">
            <p><strong>Types:</strong> Cattle, goats, and sheep</p>
            <p><strong>Sourcing Regions:</strong> Manyara, Arusha, and Shinyanga Regions</p>
            <p><strong>Certifications & Quality Standards:</strong></p>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success me-2"></i>Ethical sourcing and animal welfare standards</li>
              <li><i class="fas fa-check text-success me-2"></i>Traceability and documentation</li>
              <li><i class="fas fa-check text-success me-2"></i>Compliance with national veterinary and export regulations</li>
              <li><i class="fas fa-check text-success me-2"></i>Regular health inspections</li>
            </ul>
            <div class="mt-4">
              <h6 class="mb-2">Certifications & Compliance</h6>
              <img src="assets/images/certifications/veterinary-icon.png" alt="Veterinary Compliance" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/ethical-sourcing.png" alt="Ethical Sourcing" style="height:50px;">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="../pages/contact.php" class="btn btn-success">Inquire Now</a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAvocado" tabindex="-1" aria-labelledby="modalAvocadoLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAvocadoLabel">Avocado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-7">
            <div id="avocadoCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="assets/images/products/avocado-trees.jpg" class="d-block w-100 rounded" alt="Avocado Orchard">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/avocado-fruit.jpg" class="d-block w-100 rounded" alt="Hass Avocado">
                </div>
                <div class="carousel-item">
                  <img src="assets/images/products/avocado-oil.jpg" class="d-block w-100 rounded" alt="Avocado Oil Processing">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#avocadoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#avocadoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
              </button>
            </div>
          </div>

          <div class="col-md-5">
            <p><strong>Varieties:</strong> Hass, Fuerte, and local varieties suitable for oil processing</p>
            <p><strong>Sourcing Regions:</strong> Njombe, Mbeya, Kagera (Ngara), and Songwe Regions</p>
            <p><strong>Certifications & Quality Standards:</strong></p>
            <ul class="list-unstyled">
              <li><i class="fas fa-check text-success me-2"></i>Traceability from farm to market</li>
              <li><i class="fas fa-check text-success me-2"></i>Compliance with export and food safety standards</li>
              <li><i class="fas fa-check text-success me-2"></i>Water conservation and soil health practices</li>
              <li><i class="fas fa-check text-success me-2"></i>Regular quality audits</li>
            </ul>
            <div class="mt-4">
              <h6 class="mb-2">Certifications & Compliance</h6>
              <img src="assets/images/certifications/tbs-logo.png" alt="TBS Certification" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/export-ready.png" alt="Export Compliance" style="height:50px; margin-right:10px;">
              <img src="assets/images/certifications/sustainable-farming.png" alt="Sustainable Practices" style="height:50px;">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="../pages/contact.php" class="btn btn-success">Inquire Now</a>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/footer.php'; ?>