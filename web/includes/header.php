<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Timeko Solutions - Professional IT Services in Sri Lanka. Software Development, Web Development, ERP, Network & Security Solutions."/>
  <title><?= $pageTitle ?? 'Timeko Solutions – Modern IT Services' ?></title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <!-- Swiper -->
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet"/>
  <!-- AOS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet"/>
  <!-- Custom CSS -->
  <link href="assets/css/style.css" rel="stylesheet"/>
</head>
<body>

<!-- Scroll Progress -->
<div id="scroll-progress"></div>

<!-- ── NAVBAR ── -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <div style="width:38px;height:38px;background:linear-gradient(135deg,#00C2FF,#7B61FF);border-radius:10px;display:flex;align-items:center;justify-content:center;">
        <i class="bi bi-lightning-charge-fill" style="color:#fff;font-size:1.1rem;"></i>
      </div>
      <span>Time<em>ko</em></span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link <?= ($currentPage=='home') ? 'active' : '' ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= ($currentPage=='about') ? 'active' : '' ?>" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link <?= ($currentPage=='services') ? 'active' : '' ?>" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link <?= ($currentPage=='portfolio') ? 'active' : '' ?>" href="portfolio.php">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link <?= ($currentPage=='contact') ? 'active' : '' ?>" href="contact.php">Contact</a></li>
      </ul>
      <a href="contact.php" class="nav-link btn-quote ms-2">Get a Quote &rarr;</a>
    </div>
  </div>
</nav>
