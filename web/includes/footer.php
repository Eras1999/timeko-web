<!-- ── FOOTER ── -->
<footer class="footer">
  <div class="container">
    <div class="row g-5">

      <!-- Brand -->
      <div class="col-lg-4">
        <div class="footer-brand d-flex align-items-center gap-2 mb-3">
          <div style="width:38px;height:38px;background:linear-gradient(135deg,#00C2FF,#7B61FF);border-radius:10px;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-lightning-charge-fill" style="color:#fff;font-size:1.1rem;"></i>
          </div>
          <span>Time<em>ko</em></span>
        </div>
        <p class="footer-desc">Empowering businesses across Sri Lanka with cutting-edge technology solutions — from software development to enterprise security.</p>
        <div class="footer-social mt-3">
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-linkedin"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-sm-6 col-lg-2">
        <h6>Company</h6>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-sm-6 col-lg-3">
        <h6>Services</h6>
        <ul>
          <li><a href="services.php#software">Software Development</a></li>
          <li><a href="services.php#web">Web Development</a></li>
          <li><a href="services.php#erp">ERP Solutions</a></li>
          <li><a href="services.php#network">Network & CCTV</a></li>
          <li><a href="services.php#design">Graphic Design</a></li>
          <li><a href="services.php#consulting">IT Consultancy</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-3">
        <h6>Contact</h6>
        <ul>
          <li style="display:flex;gap:10px;align-items:flex-start;">
            <i class="bi bi-geo-alt" style="color:var(--accent);margin-top:2px;flex-shrink:0;"></i>
            <span style="color:rgba(255,255,255,0.5);font-size:0.9rem;">287/1A, Thumbowilla, Piliyandala, Sri Lanka</span>
          </li>
          <li style="display:flex;gap:10px;align-items:center;">
            <i class="bi bi-telephone" style="color:var(--accent);flex-shrink:0;"></i>
            <a href="tel:+94743449693" style="color:rgba(255,255,255,0.5);text-decoration:none;font-size:0.9rem;">+94 74 344 9693</a>
          </li>
          <li style="display:flex;gap:10px;align-items:center;">
            <i class="bi bi-envelope" style="color:var(--accent);flex-shrink:0;"></i>
            <a href="mailto:info@timeko.online" style="color:rgba(255,255,255,0.5);text-decoration:none;font-size:0.9rem;">info@timeko.online</a>
          </li>
          <li style="display:flex;gap:10px;align-items:center;">
            <i class="bi bi-globe" style="color:var(--accent);flex-shrink:0;"></i>
            <a href="https://timeko.online" style="color:rgba(255,255,255,0.5);text-decoration:none;font-size:0.9rem;">www.timeko.online</a>
          </li>
        </ul>
      </div>

    </div><!-- /row -->

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Timeko Solutions. All rights reserved.</p>
      <p>Designed & Developed with <i class="bi bi-heart-fill" style="color:#ff6b6b;"></i> in Sri Lanka</p>
    </div>
  </div>
</footer>

<!-- Back to Top -->
<button id="back-to-top" title="Back to top"><i class="bi bi-arrow-up"></i></button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Swiper -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- AOS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true, offset: 80 });</script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
