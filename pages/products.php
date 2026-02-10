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

    <div class="row g-4 mx-auto pt-2 pb-4">
      <!-- Tobacco -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-lg text-center">
          <img src="../assets/images/products/tob.jpg" class="card-img-top" alt="Tobacco Field" style="height:180px; object-fit:cover;">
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
          <img src="../assets/images/products/livestock-banner.jpg" class="card-img-top" alt="Livestock Herd" style="height:180px; object-fit:cover;">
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
          <img src="../assets/images/products/avocado1.jpg" class="card-img-top" alt="Avocado Orchard" style="height:180px; object-fit:cover;">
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

<!-- Tobacco Modal  -->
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
                  <img src="../assets/images/products/tobacco-field.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Tobacco Field">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/farming-practices2.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Flue-Cured Virginia Tobacco Leaves">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/farming-practices4.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Flue-Cured Virginia Tobacco Leaves">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/farming-practices5.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Flue-Cured Virginia Tobacco Leaves">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/farming-practices8.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Flue-Cured Virginia Tobacco Leaves">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/tob.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Tobacco Harvest">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/tobbaco-package.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Tobacco Packaging">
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
              <img src="../assets/images/certifications/tbs-logo.png" class="img-fluid" alt="TBS Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/tra-logo.png" class="img-fluid" alt="TRA Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/ttb-logo.jfif" class="img-fluid" alt="TTB Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/tphpa-logo.png" class="img-fluid" alt="TPHPA Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/torita-logo.jfif" class="img-fluid" alt="TORITA Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/tcje-logo.jfif" class="img-fluid" alt="TCJE Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/tccia-logo.png" class="img-fluid" alt="TCCA Certification" style="height:70px; margin-right:10px;">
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
                  <img src="../assets/images/products/maize-field.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Field">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-tractor.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Harvest">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-grains.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Grains">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize1.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Grains">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-luggage.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Luggage">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-packaging.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Packaging">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-store.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Store">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-transport1.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Transport">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/maize-transport2.jpg" class="d-block w-100 rounded" style="height: 400px;" alt="Maize Transport">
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
              <img src="../assets/images/certifications/tbs-logo.png" class="img-fluid" alt="TBS Certification" style="height:70px; margin-right:10px;">
              <img src="../assets/images/certifications/tra-logo.png" alt="TRA Certification" style="height:70px;">
              <img src="../assets/images/certifications/nfra-logo.jfif" alt="NFRA Certification" style="height:70px;">
              <img src="../assets/images/certifications/tphpa-logo.png" alt="TPHPA Certification" style="height:70px;">
              <img src="../assets/images/certifications/brela-logo.png" alt="BRELA Certification" style="height:70px;">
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
                  <img src="../assets/images/products/livestock2.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Livestock Herd">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/livestock4.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Cattle Grazing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/livestock3.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Goats">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/livestock5.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Goats">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/livestock1.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Goats">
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
              <img src="../assets/images/certifications/tra-logo.png" alt="TRA Certification" style="height:70px;">
              <img src="../assets/images/certifications/tmb-logo.jfif" alt="TMB Certification" style="height:70px;">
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

<!-- Avocado Modal -->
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
                  <img src="../assets/images/products/avocado1.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Orchard">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado2.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Hass Avocado">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado3.jpg" style="height: 400px;"class="d-block w-100 rounded" alt="Avocado Processing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado4.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Processing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado5.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Processing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado-package1.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Processing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado-package2.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Processing">
                </div>
                <div class="carousel-item">
                  <img src="../assets/images/products/avocado-package3.jpg" style="height: 400px;" class="d-block w-100 rounded" alt="Avocado Processing">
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
              <img src="../assets/images/certifications/tra-logo.png" alt="TRA Certification" style="height:70px;">
              <img src="../assets/images/certifications/e-kilimo-logo.png" alt="ekilimo Certification" style="height:70px;">
              <img src="../assets/images/certifications/tphpa-logo.png" alt="TPHPA Certification" style="height:70px;">
              <img src="../assets/images/certifications/brela-logo.png" alt="BRELA Certification" style="height:70px;">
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