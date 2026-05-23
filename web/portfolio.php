<?php
$pageTitle   = 'Portfolio – Timeko Solutions | Our Work & Case Studies';
$currentPage = 'portfolio';
include 'includes/header.php';

// ── Portfolio Data ──
$projects = [
  [
    'id'       => 1,
    'emoji'    => '🏪',
    'title'    => 'RetailPro ERP System',
    'client'   => 'RetailPlus Lanka Pvt Ltd',
    'category' => 'erp',
    'cat_label'=> 'ERP Solution',
    'year'     => '2024',
    'duration' => '5 Months',
    'gradient' => 'linear-gradient(135deg,#0A2540,#1a4a8a)',
    'tags'     => ['PHP','Laravel','MySQL','Bootstrap','REST API'],
    'desc'     => 'A full-scale ERP system covering inventory, POS, HR & payroll, purchasing, and financial reporting for a 7-branch retail chain.',
    'results'  => ['40% faster stock operations','Unified 7 branches in real time','Saved LKR 2M annually in manual processes'],
    'featured' => true,
  ],
  [
    'id'       => 2,
    'emoji'    => '🌐',
    'title'    => 'SunBridge Logistics Website',
    'client'   => 'SunBridge Logistics Ltd',
    'category' => 'web',
    'cat_label'=> 'Web Development',
    'year'     => '2024',
    'duration' => '3 Weeks',
    'gradient' => 'linear-gradient(135deg,#1a4a8a,#7B61FF)',
    'tags'     => ['Bootstrap 5','PHP','SCSS','SEO','WordPress'],
    'desc'     => 'A modern, SEO-optimised corporate website with service showcases, online quote request, fleet tracking integration, and a multilingual content management system.',
    'results'  => ['2× increase in enquiries','Top 3 Google ranking in 60 days','Page load under 2 seconds'],
    'featured' => true,
  ],
  [
    'id'       => 3,
    'emoji'    => '📷',
    'title'    => 'AgroTech CCTV Network',
    'client'   => 'AgroTech Industries',
    'category' => 'network',
    'cat_label'=> 'Network & CCTV',
    'year'     => '2023',
    'duration' => '6 Weeks',
    'gradient' => 'linear-gradient(135deg,#7B61FF,#00C2FF)',
    'tags'     => ['IP Camera','NVR','Structured Cabling','Remote Access','Access Control'],
    'desc'     => '64-camera IP CCTV surveillance system across a 12-acre manufacturing facility, with centralised NVR, remote monitoring, and biometric access control at all entry points.',
    'results'  => ['64 cameras across 12 acres','Zero blind spots in facility','Remote access for management 24/7'],
    'featured' => true,
  ],
  [
    'id'       => 4,
    'emoji'    => '📱',
    'title'    => 'QuickBite Food Ordering App',
    'client'   => 'QuickBite Pvt Ltd',
    'category' => 'software',
    'cat_label'=> 'Mobile App',
    'year'     => '2024',
    'duration' => '4 Months',
    'gradient' => 'linear-gradient(135deg,#00C2FF,#0A2540)',
    'tags'     => ['Flutter','Laravel','Firebase','REST API','Google Maps'],
    'desc'     => 'A cross-platform food ordering app for iOS and Android with real-time order tracking, push notifications, multiple payment gateways, and a restaurant admin dashboard.',
    'results'  => ['5,000+ downloads in month one','4.8★ rating on Play Store','3 restaurant chains onboarded'],
    'featured' => false,
  ],
  [
    'id'       => 5,
    'emoji'    => '🎨',
    'title'    => 'Amara Hotels Brand Identity',
    'client'   => 'Amara Hotels Group',
    'category' => 'design',
    'cat_label'=> 'Graphic Design',
    'year'     => '2023',
    'duration' => '3 Weeks',
    'gradient' => 'linear-gradient(135deg,#2d1b69,#7B61FF)',
    'tags'     => ['Branding','Adobe Illustrator','Photoshop','Print','Digital'],
    'desc'     => 'Complete brand identity redesign for a 3-property hotel group — logo suite, colour system, typography guide, stationery, signage, and full digital asset library.',
    'results'  => ['Brand recognised across 3 properties','Full style guide delivered','Print & digital assets completed'],
    'featured' => false,
  ],
  [
    'id'       => 6,
    'emoji'    => '🔒',
    'title'    => 'FinServe IT Infrastructure',
    'client'   => 'FinServe Solutions Pvt Ltd',
    'category' => 'infrastructure',
    'cat_label'=> 'Infrastructure',
    'year'     => '2023',
    'duration' => '2 Months',
    'gradient' => 'linear-gradient(135deg,#0A2540,#00C2FF)',
    'tags'     => ['Linux Server','Virtualisation','VPN','Firewall','Cloud Backup'],
    'desc'     => 'On-premise server virtualisation, network firewall deployment, encrypted VPN setup, and cloud backup integration for a financial services firm handling sensitive client data.',
    'results'  => ['30% cost saving vs. cloud-only','99.98% uptime achieved','Full GDPR-aligned security posture'],
    'featured' => false,
  ],
  [
    'id'       => 7,
    'emoji'    => '🏫',
    'title'    => 'BrightPath School ERP',
    'client'   => 'BrightPath International School',
    'category' => 'erp',
    'cat_label'=> 'ERP Solution',
    'year'     => '2023',
    'duration' => '4 Months',
    'gradient' => 'linear-gradient(135deg,#1a4a8a,#00C2FF)',
    'tags'     => ['PHP','MySQL','Bootstrap','SMS Gateway','Parent Portal'],
    'desc'     => 'A comprehensive school management ERP — student admissions, attendance, grading, timetables, fee collection, parent portal, and SMS/email notifications.',
    'results'  => ['1,200 students managed digitally','Parent satisfaction up 60%','Admin workload reduced by 45%'],
    'featured' => false,
  ],
  [
    'id'       => 8,
    'emoji'    => '📊',
    'title'    => 'LankaBev Social Media Campaign',
    'client'   => 'LankaBev Distributors',
    'category' => 'social',
    'cat_label'=> 'Social Media',
    'year'     => '2024',
    'duration' => '6 Months',
    'gradient' => 'linear-gradient(135deg,#FF6B9D,#FFB347)',
    'tags'     => ['Facebook Ads','Instagram','Content Strategy','Analytics','Video'],
    'desc'     => 'A 6-month social media growth campaign including content calendar, branded graphics, Facebook & Instagram ad management, and monthly performance reporting.',
    'results'  => ['218% increase in page followers','4× ROI on ad spend','35 branded posts delivered'],
    'featured' => false,
  ],
  [
    'id'       => 9,
    'emoji'    => '🏨',
    'title'    => 'Serenity Resort Booking Platform',
    'client'   => 'Serenity Resort Unawatuna',
    'category' => 'web',
    'cat_label'=> 'Web Development',
    'year'     => '2022',
    'duration' => '6 Weeks',
    'gradient' => 'linear-gradient(135deg,#0A2540,#7B61FF)',
    'tags'     => ['PHP','Bootstrap','Payment Gateway','SEO','Gallery'],
    'desc'     => 'A visually stunning resort website with integrated online room booking, payment gateway, gallery, availability calendar, and TripAdvisor/Google reviews feed.',
    'results'  => ['Direct bookings up 70%','Commission savings of LKR 1.5M/yr','Mobile bookings tripled'],
    'featured' => false,
  ],
];

$categories = [
  'all'           => 'All Projects',
  'erp'           => 'ERP Solutions',
  'web'           => 'Web Development',
  'software'      => 'Software & Apps',
  'network'       => 'Network & CCTV',
  'design'        => 'Design',
  'infrastructure'=> 'Infrastructure',
  'social'        => 'Social Media',
];
?>


<!-- ══════════════════════════════════════
     PAGE HERO
══════════════════════════════════════ -->
<section class="page-hero" style="padding:150px 0 90px;">
  <div class="container position-relative" style="z-index:1;">
    <nav aria-label="breadcrumb" data-aos="fade-down">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Portfolio</li>
      </ol>
    </nav>
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-badge" style="background:rgba(0,194,255,0.1);color:var(--accent);">Our Work</span>
        <h1 class="mt-2">
          Projects We're
          <span style="background:linear-gradient(135deg,#00C2FF,#7B61FF);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
            Proud Of</span>
        </h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.7);font-size:1.05rem;line-height:1.7;max-width:480px;">
          200+ projects delivered across Sri Lanka and beyond. Real solutions, real results, real impact — explore our work across every service category.
        </p>
      </div>
      <!-- Mini counters -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-end" data-aos="fade-left">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:340px;">
          <?php
          $heroStats = [
            ['200+','Total Projects','🚀'],
            ['150+','Happy Clients','😊'],
            ['8','Service Categories','🛠️'],
            ['15+','Years Experience','🏆'],
          ];
          foreach($heroStats as $hs): ?>
          <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);
            border-radius:18px;padding:1.3rem;text-align:center;backdrop-filter:blur(12px);
            transition:all 0.3s;"
            onmouseover="this.style.background='rgba(0,194,255,0.1)';this.style.borderColor='rgba(0,194,255,0.3)'"
            onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.borderColor='rgba(255,255,255,0.12)'">
            <div style="font-size:1.6rem;margin-bottom:4px;"><?= $hs[2] ?></div>
            <div style="font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800;color:#fff;line-height:1;"><?= $hs[0] ?></div>
            <div style="font-size:0.75rem;color:rgba(255,255,255,0.45);margin-top:3px;"><?= $hs[1] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     FEATURED PROJECTS (Big Cards)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Spotlight</span>
        <h2 class="section-title">Featured <span>Case Studies</span></h2>
        <p class="section-sub mx-auto mt-3">Our most impactful projects — deep dives into the problem, our approach, and the results achieved.</p>
      </div>
    </div>

    <?php foreach(array_filter($projects, fn($p) => $p['featured']) as $i => $p): ?>
    <div class="row align-items-center g-5 mb-5 <?= $i % 2 !== 0 ? 'flex-lg-row-reverse' : '' ?>"
      data-aos="<?= $i % 2 === 0 ? 'fade-right' : 'fade-left' ?>">

      <!-- Visual Card -->
      <div class="col-lg-5">
        <div style="border-radius:28px;overflow:hidden;position:relative;
          background:<?= $p['gradient'] ?>;aspect-ratio:4/3;
          display:flex;align-items:center;justify-content:center;">

          <!-- BG decoration -->
          <div style="position:absolute;top:-50px;right:-50px;width:200px;height:200px;
            border-radius:50%;background:rgba(255,255,255,0.06);"></div>
          <div style="position:absolute;bottom:-40px;left:-40px;width:150px;height:150px;
            border-radius:50%;background:rgba(255,255,255,0.04);"></div>

          <!-- Centre emoji -->
          <div style="font-size:6rem;position:relative;z-index:1;
            filter:drop-shadow(0 10px 30px rgba(0,0,0,0.3));
            animation:float1 4s ease-in-out infinite;"><?= $p['emoji'] ?></div>

          <!-- Category badge top-left -->
          <div style="position:absolute;top:1.2rem;left:1.2rem;
            background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);
            border-radius:50px;padding:5px 14px;backdrop-filter:blur(10px);
            font-size:0.78rem;color:#fff;font-weight:600;">
            <?= $p['cat_label'] ?>
          </div>

          <!-- Year badge top-right -->
          <div style="position:absolute;top:1.2rem;right:1.2rem;
            background:rgba(0,194,255,0.2);border:1px solid rgba(0,194,255,0.3);
            border-radius:50px;padding:5px 14px;
            font-size:0.78rem;color:var(--accent);font-weight:600;">
            <?= $p['year'] ?>
          </div>

          <!-- Results overlay bottom -->
          <div style="position:absolute;bottom:0;left:0;right:0;
            background:linear-gradient(to top,rgba(10,37,64,0.95),transparent);
            padding:2rem 1.5rem 1.5rem;">
            <div style="display:flex;flex-direction:column;gap:6px;">
              <?php foreach($p['results'] as $r): ?>
              <div style="display:flex;align-items:center;gap:8px;">
                <i class="bi bi-check-circle-fill" style="color:var(--accent);font-size:0.9rem;flex-shrink:0;"></i>
                <span style="color:#fff;font-size:0.82rem;"><?= $r ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="col-lg-7">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
          <span style="background:rgba(0,194,255,0.08);border:1px solid rgba(0,194,255,0.2);
            border-radius:50px;padding:4px 14px;font-size:0.78rem;
            color:var(--accent2);font-weight:600;"><?= $p['cat_label'] ?></span>
          <span style="color:var(--muted);font-size:0.82rem;">
            <i class="bi bi-clock me-1"></i><?= $p['duration'] ?>
          </span>
        </div>
        <h3 style="font-size:1.8rem;color:var(--primary);letter-spacing:-0.5px;margin-bottom:0.5rem;"><?= $p['title'] ?></h3>
        <p style="color:var(--accent2);font-size:0.88rem;font-weight:600;margin-bottom:1rem;">
          <i class="bi bi-building me-1"></i><?= $p['client'] ?>
        </p>
        <p style="color:var(--muted);line-height:1.8;font-size:0.96rem;margin-bottom:1.5rem;"><?= $p['desc'] ?></p>

        <!-- Results as cards -->
        <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:1.5rem;">
          <?php foreach($p['results'] as $r): ?>
          <div style="display:flex;align-items:center;gap:12px;
            background:var(--light-bg);border:1px solid var(--border);
            border-radius:12px;padding:10px 16px;">
            <div style="width:32px;height:32px;border-radius:10px;
              background:linear-gradient(135deg,rgba(0,194,255,0.15),rgba(123,97,255,0.15));
              display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-graph-up-arrow" style="color:var(--accent2);font-size:0.85rem;"></i>
            </div>
            <span style="font-size:0.9rem;font-weight:500;color:var(--primary);"><?= $r ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Tags -->
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:1.5rem;">
          <?php foreach($p['tags'] as $tag): ?>
          <span style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);
            border-radius:50px;padding:4px 12px;font-size:0.78rem;
            color:var(--accent2);font-weight:500;"><?= $tag ?></span>
          <?php endforeach; ?>
        </div>

        <a href="contact.php" class="btn-primary-custom" style="display:inline-flex;align-items:center;gap:8px;">
          Start a Similar Project <i class="bi bi-arrow-right"></i>
        </a>
      </div>

    </div>
    <?php if(!array_is_last_featured($p, $projects)): ?><hr style="border-color:var(--border);margin:2rem 0;"><?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<?php
function array_is_last_featured($item, $all) {
  $featured = array_filter($all, fn($p) => $p['featured']);
  return end($featured)['id'] === $item['id'];
}
?>


<!-- ══════════════════════════════════════
     ALL PROJECTS — FILTERABLE GRID
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-4">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Full Portfolio</span>
        <h2 class="section-title">All <span>Projects</span></h2>
        <p class="section-sub mx-auto mt-3">Filter by category to find projects relevant to your industry or needs.</p>
      </div>
    </div>

    <!-- Filter Buttons -->
    <div class="portfolio-filter d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
      <?php foreach($categories as $key => $label): ?>
      <button class="btn-filter <?= $key === 'all' ? 'active' : '' ?>" data-filter="<?= $key ?>">
        <?= $label ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Grid -->
    <div class="row g-4" id="portfolioGrid">
      <?php foreach($projects as $i => $p): ?>
      <div class="col-sm-6 col-lg-4 portfolio-item" data-category="<?= $p['category'] ?>"
        data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">

        <div style="background:#fff;border:1px solid var(--border);border-radius:22px;
          overflow:hidden;height:100%;transition:all 0.4s;cursor:pointer;"
          onmouseover="this.style.transform='translateY(-10px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.12)';this.style.borderColor='rgba(0,194,255,0.25)'"
          onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)'">

          <!-- Image area -->
          <div style="height:220px;background:<?= $p['gradient'] ?>;
            position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;">
            <span style="font-size:4.5rem;filter:drop-shadow(0 8px 20px rgba(0,0,0,0.25));
              transition:transform 0.4s;"><?= $p['emoji'] ?></span>

            <!-- Hover overlay -->
            <div style="position:absolute;inset:0;background:rgba(10,37,64,0.88);
              display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;
              opacity:0;transition:opacity 0.35s;"
              class="port-overlay">
              <span style="color:#fff;font-family:'Syne',sans-serif;font-weight:700;font-size:1rem;"><?= $p['title'] ?></span>
              <a href="contact.php" style="background:linear-gradient(135deg,#00C2FF,#7B61FF);
                border:none;color:#fff;padding:8px 22px;border-radius:50px;
                text-decoration:none;font-size:0.82rem;font-weight:600;
                transition:all 0.3s;">
                Similar Project? <i class="bi bi-arrow-right"></i>
              </a>
            </div>

            <!-- Category badge -->
            <div style="position:absolute;top:1rem;left:1rem;
              background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);
              border-radius:50px;padding:4px 12px;backdrop-filter:blur(10px);
              font-size:0.72rem;color:#fff;font-weight:600;letter-spacing:0.3px;">
              <?= $p['cat_label'] ?>
            </div>
            <!-- Year -->
            <div style="position:absolute;top:1rem;right:1rem;
              background:rgba(0,0,0,0.3);border-radius:50px;
              padding:4px 10px;font-size:0.72rem;color:rgba(255,255,255,0.8);">
              <?= $p['year'] ?>
            </div>
          </div>

          <!-- Card Body -->
          <div style="padding:1.4rem 1.5rem 1.6rem;">
            <h6 style="color:var(--primary);font-size:1rem;margin-bottom:0.3rem;"><?= $p['title'] ?></h6>
            <p style="color:var(--accent2);font-size:0.8rem;font-weight:600;margin-bottom:0.7rem;">
              <i class="bi bi-building me-1"></i><?= $p['client'] ?>
            </p>
            <p style="color:var(--muted);font-size:0.84rem;line-height:1.6;margin-bottom:1rem;">
              <?= mb_strimwidth($p['desc'], 0, 110, '...') ?>
            </p>

            <!-- Key result pill -->
            <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);
              border-radius:10px;padding:7px 12px;margin-bottom:1rem;
              display:flex;align-items:center;gap:7px;">
              <i class="bi bi-graph-up-arrow" style="color:#22c55e;font-size:0.85rem;flex-shrink:0;"></i>
              <span style="color:#16a34a;font-size:0.8rem;font-weight:600;"><?= $p['results'][0] ?></span>
            </div>

            <!-- Tags -->
            <div style="display:flex;flex-wrap:wrap;gap:5px;">
              <?php foreach(array_slice($p['tags'],0,3) as $tag): ?>
              <span style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);
                border-radius:50px;padding:3px 10px;font-size:0.73rem;
                color:var(--accent2);font-weight:500;"><?= $tag ?></span>
              <?php endforeach; ?>
              <?php if(count($p['tags']) > 3): ?>
              <span style="background:rgba(10,37,64,0.05);border:1px solid var(--border);
                border-radius:50px;padding:3px 10px;font-size:0.73rem;color:var(--muted);">
                +<?= count($p['tags'])-3 ?> more
              </span>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- Overlay hover fix via CSS -->
<style>
.port-overlay { pointer-events:none; }
div:hover .port-overlay { opacity:1 !important; pointer-events:all; }
</style>


<!-- ══════════════════════════════════════
     RESULTS / IMPACT COUNTERS
══════════════════════════════════════ -->
<div style="background:var(--gradient);padding:80px 0;">
  <div class="container">
    <div class="row justify-content-center text-center mb-4">
      <div class="col-lg-6" data-aos="fade-up">
        <h2 style="color:#fff;font-size:2rem;font-weight:800;letter-spacing:-0.5px;">
          The Impact in <span style="background:linear-gradient(135deg,#00C2FF,#7B61FF);
          -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Numbers</span>
        </h2>
      </div>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      $impacts = [
        ['200','+','Projects Delivered','bi-rocket-takeoff-fill'],
        ['150','+','Happy Clients','bi-people-fill'],
        ['98', '%','Client Satisfaction','bi-star-fill'],
        ['15', '+','Years Experience','bi-award-fill'],
        ['10', '+','Industries Served','bi-grid-3x3-gap-fill'],
        ['24', '/7','Support Available','bi-headset'],
      ];
      foreach($impacts as $i => $imp): ?>
      <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
        <div style="text-align:center;padding:1.5rem 0.5rem;">
          <div style="width:52px;height:52px;border-radius:14px;
            background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);
            display:flex;align-items:center;justify-content:center;
            margin:0 auto 1rem;font-size:1.3rem;">
            <i class="bi <?= $imp[3] ?>" style="color:var(--accent);"></i>
          </div>
          <div style="font-family:'Syne',sans-serif;font-size:2.2rem;font-weight:800;
            color:#fff;line-height:1;">
            <span class="counter-num" data-target="<?= $imp[0] ?>" data-suffix="<?= $imp[1] ?>">
              0<?= $imp[1] ?>
            </span>
          </div>
          <p style="color:rgba(255,255,255,0.55);font-size:0.8rem;margin-top:0.4rem;"><?= $imp[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>


<!-- ══════════════════════════════════════
     INDUSTRIES SERVED
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Industry Experience</span>
        <h2 class="section-title">Industries We've <span>Delivered For</span></h2>
        <p class="section-sub mx-auto mt-3">Across 200+ projects, we've built deep domain knowledge in these sectors.</p>
      </div>
    </div>

    <div class="row g-3" data-aos="fade-up">
      <?php
      $industries = [
        ['🛒','Retail & E-Commerce', '35+ projects'],
        ['🏥','Healthcare',          '20+ projects'],
        ['🏭','Manufacturing',       '25+ projects'],
        ['🏦','Finance & Insurance', '18+ projects'],
        ['🚚','Logistics',           '22+ projects'],
        ['🏨','Hospitality',         '15+ projects'],
        ['🎓','Education',           '20+ projects'],
        ['🏗️','Construction',       '12+ projects'],
        ['🍽️','Food & Beverage',    '16+ projects'],
        ['💊','Pharmaceuticals',     '10+ projects'],
      ];
      foreach($industries as $i => $ind): ?>
      <div class="col-6 col-md-4 col-lg-2dot4" style="flex:0 0 20%;max-width:20%;"
        data-aos="fade-up" data-aos-delay="<?= ($i % 5) * 70 ?>">
        <div style="background:var(--light-bg);border:1px solid var(--border);
          border-radius:16px;padding:1.5rem 1rem;text-align:center;
          transition:all 0.35s;cursor:default;"
          onmouseover="this.style.transform='translateY(-6px)';this.style.borderColor='rgba(0,194,255,0.3)';this.style.boxShadow='0 16px 40px rgba(0,37,64,0.08)';this.style.background='#fff'"
          onmouseout="this.style.transform='';this.style.borderColor='var(--border)';this.style.boxShadow='';this.style.background='var(--light-bg)'">
          <div style="font-size:2rem;margin-bottom:0.5rem;"><?= $ind[0] ?></div>
          <div style="font-size:0.82rem;font-weight:600;color:var(--primary);margin-bottom:2px;"><?= $ind[1] ?></div>
          <div style="font-size:0.72rem;color:var(--accent2);"><?= $ind[2] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     CLIENT TESTIMONIALS (Swiper)
══════════════════════════════════════ -->
<section class="testimonial-section">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Client Voices</span>
        <h2 class="section-title">What Clients Say <span>About Our Work</span></h2>
      </div>
    </div>

    <?php
    $testimonials = [
      ['The RetailPro ERP Timeko built completely transformed how we manage our 7 branches. Stock discrepancies dropped to near zero and reporting went from days to seconds.',
       'Kamal Perera','CEO, RetailPlus Lanka','KP'],
      ['Our new website already doubled our monthly enquiries within 60 days of launch. The team truly understood what we needed and delivered beyond expectations.',
       'Sunitha Fernando','Director, SunBridge Logistics','SF'],
      ['64 cameras installed flawlessly across our entire facility. The remote monitoring setup is excellent — I can check any camera from my phone anywhere in the world.',
       'Rajan Nair','Facility Manager, AgroTech Industries','RN'],
      ['QuickBite went from idea to App Store in under 4 months. Timeko handled every detail — design, backend, payment integration, everything. Incredible team.',
       'Dinesh Kumara','Founder, QuickBite Pvt Ltd','DK'],
      ['Our hotel brand finally looks as premium as our properties. The identity work Timeko delivered is world-class — guests and partners have all noticed the change.',
       'Amara Wickramasinghe','MD, Amara Hotels Group','AW'],
    ];
    ?>

    <div class="swiper testimonial-swiper" data-aos="fade-up">
      <div class="swiper-wrapper">
        <?php foreach($testimonials as $t): ?>
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="stars">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
            <div class="quote">&ldquo;</div>
            <p><?= $t[0] ?></p>
            <div class="author">
              <div class="author-avatar"><?= $t[3] ?></div>
              <div class="author-info">
                <strong><?= $t[1] ?></strong>
                <span><?= $t[2] ?></span>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     START YOUR PROJECT CTA
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10" data-aos="fade-up">
        <div style="background:var(--gradient);border-radius:28px;padding:4rem 3rem;
          text-align:center;position:relative;overflow:hidden;">

          <!-- Decorations -->
          <div style="position:absolute;top:-60px;right:-60px;width:250px;height:250px;
            border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <div style="position:absolute;bottom:-40px;left:-40px;width:180px;height:180px;
            border-radius:50%;background:rgba(123,97,255,0.1);"></div>

          <div style="position:relative;z-index:1;">
            <div style="display:inline-flex;align-items:center;gap:8px;
              background:rgba(0,194,255,0.15);border:1px solid rgba(0,194,255,0.3);
              border-radius:50px;padding:6px 18px;margin-bottom:1.5rem;">
              <span style="width:7px;height:7px;border-radius:50%;background:var(--accent);
                animation:blink 1.5s ease-in-out infinite;"></span>
              <span style="color:var(--accent);font-size:0.82rem;font-weight:600;letter-spacing:0.5px;">
                Currently Accepting New Projects
              </span>
            </div>

            <h2 style="color:#fff;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;
              letter-spacing:-1px;margin-bottom:1rem;">
              Ready to Add Your Project<br>to This Portfolio?
            </h2>
            <p style="color:rgba(255,255,255,0.7);font-size:1.05rem;max-width:520px;
              margin:0 auto 2rem;line-height:1.7;">
              Let's talk about your project. Free consultation, honest advice, clear proposal — no pressure.
            </p>

            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
              <a href="contact.php" class="btn-cta-white">
                Start Your Project <i class="bi bi-arrow-right"></i>
              </a>
              <a href="services.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,0.35);color:#fff;">
                <i class="bi bi-grid-3x3-gap"></i> Explore Services
              </a>
            </div>

            <!-- Trust badges -->
            <div style="display:flex;justify-content:center;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;">
              <?php
              $trust = ['✅ Free Consultation','⚡ Fast Turnaround','🔒 NDA Available','⭐ 4.9 Rated'];
              foreach($trust as $tr): ?>
              <span style="color:rgba(255,255,255,0.6);font-size:0.85rem;"><?= $tr ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>