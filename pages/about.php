<?php 
$page_title = "About Us | Green Genesis Africa LTD";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section class="py-5 bg-success text-white text-center" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/images/hero/about-hero.jpg'); background-size: cover; min-height: 50vh; display: flex; align-items: center;">
  <div class="container" data-aos="fade-up">
    <h1 class="display-4 fw-bold mb-3">About Green Genesis Africa LTD</h1>
    <p class="lead">Empowering Sustainable Agriculture and Building Thriving Communities in Tanzania</p>
  </div>
</section>

<!-- Main Content -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-start mx-auto g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <h2 class="mb-4">About Us</h2>
        <p>Green Genesis Africa Limited is a growing agribusiness company based in Tanzania, engaged in agricultural production, trading, and supply for both domestic and export markets. The company manages approximately 150 hectares of farmland located in Tabora and Urambo, primarily dedicated to tobacco production, alongside maize, avocado, and livestock value chains.</p>
        <p>In addition to own-farm production, we operate a strong aggregation and sourcing network across multiple regions of Tanzania:</p>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Maize sourced from Songwe, Songea, and Rukwa Regions</li>
          <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Avocado sourced from Njombe, Mbeya, Kagera (Ngara), and Songwe Regions (Hass, Fuerte, local varieties for oil processing)</li>
          <li><i class="fas fa-check-circle text-success me-2"></i>Livestock (cattle, goats, sheep) sourced from Manyara, Arusha, and Shinyanga Regions</li>
        </ul>
        <p class="mt-3">We focus on commercial-scale operations, quality assurance, efficient supply chain management, value addition, export expansion, and strategic partnerships to enhance profitability and reduce risks.</p>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="ratio ratio-4x3 shadow-lg rounded overflow-hidden">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d254393.1560267189!2d32.61354022554511!3d-4.957439966420304!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19b6bf81c36985eb%3A0xec64a9263269d68e!2sNtalikwa!5e0!3m2!1sen!2stz!4v1770735311788!5m2!1sen!2stz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <p class="text-center mt-3 small text-muted">Primary farmland in Tabora and Urambo, with sourcing across Tanzania</p>
      </div>
    </div>

    <!-- Responsive Timeline -->
    <div class="row mt-5 mx-auto" data-aos="fade-up">
      <div class="col-12">
        <h2 class="text-center mb-2">Our Journey: Company History</h2>
        <div class="timeline-simple position-relative py-5 px-2">
          <!-- Timeline Items -->
          <div class="timeline-item text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="timeline-dot bg-success rounded-circle mx-auto mb-3" style="width:70px;height:70px;line-height:70px;" data-bs-toggle="modal" data-bs-target="#modal2024">
              <i class="fas fa-seedling fa-2x text-white"></i>
            </div>
            <h4 class="mb-2">2024</h4>
            <p class="text-muted">Founded in Dar es Salaam with a vision for sustainable agriculture and environmental conservation.</p>
          </div>

          <div class="timeline-item text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="timeline-dot bg-success rounded-circle mx-auto mb-3" style="width:70px;height:70px;line-height:70px;" data-bs-toggle="modal" data-bs-target="#modal2025">
              <i class="fas fa-tractor fa-2x text-white"></i>
            </div>
            <h4 class="mb-2">2025</h4>
            <p class="text-muted">Acquired and developed 150 hectares in Tabora & Urambo for tobacco, maize, avocado, and livestock production.</p>
          </div>
          <div class="timeline-item text-center" data-aos="fade-up" data-aos-delay="300">
            <div class="timeline-dot bg-success rounded-circle mx-auto mb-3" style="width:70px;height:70px;line-height:70px;" data-bs-toggle="modal" data-bs-target="#modal2026">
              <i class="fas fa-handshake fa-2x text-white"></i>
            </div>
            <h4 class="mb-2">2026+</h4>
            <p class="text-muted">Established strong sourcing network across key regions: Songwe, Mbeya, Arusha, Shinyanga, and more. Expanded partnerships, innovation, value addition, reforestation, and green job creation for long-term sustainability.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals (with images if you have them) -->
    <div class="modal fade" id="modal2024" tabindex="-1" aria-labelledby="modal2024Label" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal2024Label">2024: Founding of Green Genesis</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Green Genesis Africa Limited was established in Dar es Salaam with a clear vision: to promote sustainable agriculture while addressing environmental challenges across Tanzania and Africa.</p>
            <p>From the beginning, the focus was on balancing economic growth with ecological health through eco-friendly practices, renewable energy initiatives, and community collaboration.</p>
            <!-- Optional: Add image -->
            <!-- <img src="assets/images/history/2020.jpg" class="img-fluid rounded mb-3" alt="Founding vision"> -->
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Repeat modals for other years (2021, 2023, 2024) with similar structure -->

    <!-- CTA -->
    <div class="text-center" data-aos="zoom-in">
      <a href="../pages/contact.php" class="btn btn-success btn-lg">Partner With Us Today</a>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/script.js"></script>