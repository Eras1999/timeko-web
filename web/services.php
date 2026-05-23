<?php
$pageTitle   = 'Our Services – Timeko Solutions | Full-Stack IT Services Sri Lanka';
$currentPage = 'services';
include 'includes/header.php';
?>

<!-- ══════════════════════════════════════
     PAGE HERO
══════════════════════════════════════ -->
<section class="page-hero" style="padding:150px 0 100px;">
  <div class="container position-relative" style="z-index:1;">
    <nav aria-label="breadcrumb" data-aos="fade-down">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Services</li>
      </ol>
    </nav>
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-badge" style="background:rgba(0,194,255,0.1);color:var(--accent);">What We Offer</span>
        <h1 class="mt-2">
          End-to-End <span style="background:linear-gradient(135deg,#00C2FF,#7B61FF);
          -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
          IT Services</span><br>Under One Roof
        </h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.7);font-size:1.05rem;line-height:1.7;">
          From custom software to enterprise security — we provide the full technology stack your business needs to compete, grow, and thrive in a digital world.
        </p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem;">
          <a href="contact.php" class="btn-primary-custom">
            Get a Free Quote <i class="bi bi-arrow-right"></i>
          </a>
          <a href="portfolio.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,0.3);color:#fff;">
            See Our Work
          </a>
        </div>
      </div>
      <!-- Service pill badges -->
      <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
        <div style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;">
          <?php
          $pills = [
            ['bi-code-slash','Software Dev','#00C2FF'],
            ['bi-globe2','Web Development','#7B61FF'],
            ['bi-cpu','ERP Solutions','#00C2FF'],
            ['bi-router-fill','Network & CCTV','#7B61FF'],
            ['bi-palette2','Graphic Design','#00C2FF'],
            ['bi-megaphone','Social Media','#7B61FF'],
            ['bi-person-gear','IT Consultancy','#00C2FF'],
            ['bi-shield-lock-fill','Infrastructure','#7B61FF'],
          ];
          foreach($pills as $p): ?>
          <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);
            border-radius:50px;padding:10px 18px;display:flex;align-items:center;gap:8px;
            backdrop-filter:blur(10px);transition:all 0.3s;"
            onmouseover="this.style.background='rgba(0,194,255,0.15)';this.style.borderColor='rgba(0,194,255,0.4)';this.style.transform='translateY(-3px)'"
            onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.borderColor='rgba(255,255,255,0.12)';this.style.transform=''">
            <i class="bi <?= $p[0] ?>" style="color:<?= $p[2] ?>;font-size:0.95rem;"></i>
            <span style="color:#fff;font-size:0.85rem;font-weight:500;"><?= $p[1] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICES OVERVIEW TABS
══════════════════════════════════════ -->
<section style="padding:30px 0 0;background:#fff;">
  <div class="container">
    <!-- Sticky anchor nav -->
    <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;
      padding:1.5rem;background:#fff;border-radius:20px;
      box-shadow:0 4px 30px rgba(0,37,64,0.06);border:1px solid var(--border);"
      data-aos="fade-up">
      <?php
      $anchors = [
        ['#software','bi-code-slash','Software Dev'],
        ['#web','bi-globe2','Web Dev'],
        ['#erp','bi-cpu','ERP'],
        ['#network','bi-router-fill','Network & CCTV'],
        ['#design','bi-palette2','Design'],
        ['#social','bi-megaphone','Social Media'],
        ['#consulting','bi-person-gear','Consultancy'],
        ['#infra','bi-shield-lock-fill','Infrastructure'],
      ];
      foreach($anchors as $a): ?>
      <a href="<?= $a[0] ?>" style="display:flex;align-items:center;gap:6px;
        padding:8px 16px;border-radius:50px;border:1px solid var(--border);
        color:var(--muted);text-decoration:none;font-size:0.82rem;font-weight:500;
        transition:all 0.3s;"
        onmouseover="this.style.background='var(--primary)';this.style.color='#fff';this.style.borderColor='var(--primary)'"
        onmouseout="this.style.background='';this.style.color='var(--muted)';this.style.borderColor='var(--border)'">
        <i class="bi <?= $a[1] ?>"></i> <?= $a[2] ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICE 1 — SOFTWARE DEVELOPMENT
══════════════════════════════════════ -->
<section id="software" style="padding:100px 0;background:#fff;">
  <div class="container">
    <div class="row align-items-center g-5">
      <!-- Visual -->
      <div class="col-lg-5" data-aos="fade-right">
        <div style="background:linear-gradient(135deg,#0A2540,#1a4a8a);border-radius:28px;
          padding:3rem;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <div style="position:absolute;bottom:-30px;left:-30px;width:130px;height:130px;border-radius:50%;background:rgba(123,97,255,0.1);"></div>
          <div style="font-size:3.5rem;margin-bottom:1.5rem;position:relative;z-index:1;">💻</div>
          <h3 style="color:#fff;font-size:1.6rem;position:relative;z-index:1;margin-bottom:1rem;">Software Development</h3>
          <!-- Tech stack pills -->
          <div style="display:flex;flex-wrap:wrap;gap:8px;position:relative;z-index:1;">
            <?php foreach(['PHP','Laravel','React','MySQL','Python','Node.js','REST API','Vue.js'] as $tech): ?>
            <span style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);
              border-radius:50px;padding:4px 12px;font-size:0.78rem;color:rgba(255,255,255,0.8);"><?= $tech ?></span>
            <?php endforeach; ?>
          </div>
          <!-- Floating badge -->
          <div style="position:absolute;top:1.5rem;right:1.5rem;background:rgba(0,194,255,0.2);
            border:1px solid rgba(0,194,255,0.3);border-radius:12px;padding:8px 14px;z-index:2;">
            <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent);font-size:1.1rem;">01</div>
          </div>
        </div>
      </div>
      <!-- Content -->
      <div class="col-lg-7" data-aos="fade-left">
        <span class="section-badge">Service 01</span>
        <h2 class="section-title mt-2">Custom <span>Software Development</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;">
          We design and build tailor-made software applications — web-based, desktop, or hybrid — that precisely fit your operational workflow. No off-the-shelf compromise, just solutions built around how you actually work.
        </p>
        <div class="row g-3 mt-2">
          <?php
          $swFeatures = [
            ['bi-check-circle-fill','Web-based business applications'],
            ['bi-check-circle-fill','Inventory & stock management systems'],
            ['bi-check-circle-fill','HR & payroll management software'],
            ['bi-check-circle-fill','Custom API development & integration'],
            ['bi-check-circle-fill','Accounting & finance systems'],
            ['bi-check-circle-fill','Multi-branch management platforms'],
          ];
          foreach($swFeatures as $f): ?>
          <div class="col-sm-6">
            <div style="display:flex;align-items:center;gap:8px;">
              <i class="bi <?= $f[0] ?>" style="color:#22c55e;font-size:1rem;flex-shrink:0;"></i>
              <span style="font-size:0.9rem;color:var(--text);"><?= $f[1] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="contact.php" class="btn-primary-custom mt-4" style="display:inline-flex;align-items:center;gap:8px;">
          Discuss Your Project <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICE 2 — WEB DEVELOPMENT
══════════════════════════════════════ -->
<section id="web" style="padding:100px 0;background:var(--light-bg);">
  <div class="container">
    <div class="row align-items-center g-5 flex-lg-row-reverse">
      <!-- Visual -->
      <div class="col-lg-5" data-aos="fade-left">
        <div style="background:linear-gradient(135deg,#1a4a8a,#7B61FF);border-radius:28px;
          padding:3rem;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-40px;left:-40px;width:180px;height:180px;border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <div style="font-size:3.5rem;margin-bottom:1.5rem;position:relative;z-index:1;">🌐</div>
          <h3 style="color:#fff;font-size:1.6rem;position:relative;z-index:1;margin-bottom:1rem;">Web Development</h3>
          <div style="display:flex;flex-wrap:wrap;gap:8px;position:relative;z-index:1;">
            <?php foreach(['HTML5','CSS3','Bootstrap','JavaScript','WordPress','PHP','SEO','Google Analytics'] as $tech): ?>
            <span style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);
              border-radius:50px;padding:4px 12px;font-size:0.78rem;color:rgba(255,255,255,0.8);"><?= $tech ?></span>
            <?php endforeach; ?>
          </div>
          <div style="position:absolute;top:1.5rem;right:1.5rem;background:rgba(123,97,255,0.3);
            border:1px solid rgba(123,97,255,0.4);border-radius:12px;padding:8px 14px;z-index:2;">
            <div style="font-family:'Syne',sans-serif;font-weight:800;color:#fff;font-size:1.1rem;">02</div>
          </div>
        </div>
      </div>
      <!-- Content -->
      <div class="col-lg-7" data-aos="fade-right">
        <span class="section-badge">Service 02</span>
        <h2 class="section-title mt-2">Modern <span>Web Development</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;">
          We craft fast, responsive, and visually stunning websites and web applications that establish your brand online, drive organic traffic, and turn visitors into paying customers.
        </p>
        <div class="row g-3 mt-2">
          <?php
          $webFeatures = [
            ['bi-check-circle-fill','Corporate & business websites'],
            ['bi-check-circle-fill','E-commerce & online stores'],
            ['bi-check-circle-fill','Landing pages & lead funnels'],
            ['bi-check-circle-fill','WordPress development & migration'],
            ['bi-check-circle-fill','SEO & performance optimisation'],
            ['bi-check-circle-fill','Hosting, domain & maintenance'],
          ];
          foreach($webFeatures as $f): ?>
          <div class="col-sm-6">
            <div style="display:flex;align-items:center;gap:8px;">
              <i class="bi <?= $f[0] ?>" style="color:#22c55e;font-size:1rem;flex-shrink:0;"></i>
              <span style="font-size:0.9rem;color:var(--text);"><?= $f[1] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="contact.php" class="btn-primary-custom mt-4" style="display:inline-flex;align-items:center;gap:8px;">
          Get a Website Quote <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICE 3 — ERP
══════════════════════════════════════ -->
<section id="erp" style="padding:100px 0;background:#fff;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div style="background:linear-gradient(135deg,#7B61FF,#00C2FF);border-radius:28px;
          padding:3rem;position:relative;overflow:hidden;">
          <div style="position:absolute;bottom:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
          <div style="font-size:3.5rem;margin-bottom:1.5rem;position:relative;z-index:1;">🏢</div>
          <h3 style="color:#fff;font-size:1.6rem;position:relative;z-index:1;margin-bottom:1rem;">ERP Solutions</h3>
          <!-- ERP modules grid -->
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;position:relative;z-index:1;">
            <?php foreach(['Inventory','HR & Payroll','Finance','Sales CRM','Purchase','Reports'] as $mod): ?>
            <div style="background:rgba(255,255,255,0.12);border-radius:10px;padding:8px 12px;
              font-size:0.8rem;color:#fff;display:flex;align-items:center;gap:6px;">
              <span style="width:5px;height:5px;background:var(--accent);border-radius:50%;flex-shrink:0;"></span>
              <?= $mod ?>
            </div>
            <?php endforeach; ?>
          </div>
          <div style="position:absolute;top:1.5rem;right:1.5rem;background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.2);border-radius:12px;padding:8px 14px;z-index:2;">
            <div style="font-family:'Syne',sans-serif;font-weight:800;color:#fff;font-size:1.1rem;">03</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <span class="section-badge">Service 03</span>
        <h2 class="section-title mt-2">Enterprise <span>ERP Solutions</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;">
          Streamline every part of your business with a custom ERP system that unifies your operations — from inventory and HR to finance and customer management — in one powerful, easy-to-use platform.
        </p>
        <div class="row g-3 mt-2">
          <?php
          $erpFeatures = [
            ['bi-check-circle-fill','Multi-branch inventory management'],
            ['bi-check-circle-fill','Payroll, attendance & HR modules'],
            ['bi-check-circle-fill','Accounts, ledger & financial reports'],
            ['bi-check-circle-fill','Sales, purchase order & CRM'],
            ['bi-check-circle-fill','Barcode / QR code integration'],
            ['bi-check-circle-fill','Dashboard analytics & reporting'],
          ];
          foreach($erpFeatures as $f): ?>
          <div class="col-sm-6">
            <div style="display:flex;align-items:center;gap:8px;">
              <i class="bi <?= $f[0] ?>" style="color:#22c55e;font-size:1rem;flex-shrink:0;"></i>
              <span style="font-size:0.9rem;color:var(--text);"><?= $f[1] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="contact.php" class="btn-primary-custom mt-4" style="display:inline-flex;align-items:center;gap:8px;">
          Request ERP Demo <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICE 4 — NETWORK & CCTV
══════════════════════════════════════ -->
<section id="network" style="padding:100px 0;background:var(--light-bg);">
  <div class="container">
    <div class="row align-items-center g-5 flex-lg-row-reverse">
      <div class="col-lg-5" data-aos="fade-left">
        <div style="background:linear-gradient(135deg,#0A2540,#00C2FF);border-radius:28px;
          padding:3rem;position:relative;overflow:hidden;">
          <div style="font-size:3.5rem;margin-bottom:1.5rem;position:relative;z-index:1;">📡</div>
          <h3 style="color:#fff;font-size:1.6rem;position:relative;z-index:1;margin-bottom:1rem;">Network & CCTV</h3>
          <div style="display:flex;flex-direction:column;gap:10px;position:relative;z-index:1;">
            <?php
            $netItems = ['IP Camera Systems','NVR / DVR Setup','Structured Cabling','Firewall & VPN','Wi-Fi Networks','Access Control'];
            foreach($netItems as $n): ?>
            <div style="display:flex;align-items:center;gap:10px;">
              <div style="width:28px;height:28px;border-radius:8px;background:rgba(0,194,255,0.2);
                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-check-lg" style="color:var(--accent);font-size:0.85rem;"></i>
              </div>
              <span style="color:rgba(255,255,255,0.85);font-size:0.88rem;"><?= $n ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <div style="position:absolute;top:1.5rem;right:1.5rem;background:rgba(0,194,255,0.2);
            border:1px solid rgba(0,194,255,0.3);border-radius:12px;padding:8px 14px;z-index:2;">
            <div style="font-family:'Syne',sans-serif;font-weight:800;color:var(--accent);font-size:1.1rem;">04</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-right">
        <span class="section-badge">Service 04</span>
        <h2 class="section-title mt-2">Network & <span>CCTV Solutions</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;">
          Protect your premises and keep your team connected with professional-grade network infrastructure and IP CCTV surveillance systems. We design, supply, install, and maintain — end to end.
        </p>
        <div class="row g-3 mt-2">
          <?php
          $netFeatures = [
            ['bi-check-circle-fill','IP CCTV & NVR installation (4–256 cameras)'],
            ['bi-check-circle-fill','Structured LAN / fibre cabling'],
            ['bi-check-circle-fill','Managed switches, routers & firewalls'],
            ['bi-check-circle-fill','Remote viewing & cloud backup'],
            ['bi-check-circle-fill','Wi-Fi design & access point setup'],
            ['bi-check-circle-fill','Biometric & card access control'],
          ];
          foreach($netFeatures as $f): ?>
          <div class="col-sm-6">
            <div style="display:flex;align-items:center;gap:8px;">
              <i class="bi <?= $f[0] ?>" style="color:#22c55e;font-size:1rem;flex-shrink:0;"></i>
              <span style="font-size:0.9rem;color:var(--text);"><?= $f[1] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="contact.php" class="btn-primary-custom mt-4" style="display:inline-flex;align-items:center;gap:8px;">
          Get Site Survey <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     SERVICES 5–8  (Card Grid)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">More Services</span>
        <h2 class="section-title">More Ways We <span>Help You Grow</span></h2>
        <p class="section-sub mx-auto mt-3">Beyond our core offerings, we provide a wide range of specialist services to cover every aspect of your digital presence.</p>
      </div>
    </div>

    <?php
    $moreServices = [
      [
        'id'    => 'design',
        'icon'  => '🎨',
        'num'   => '05',
        'grad'  => 'linear-gradient(135deg,#7B61FF,#FF6B9D)',
        'title' => 'Graphic Design',
        'desc'  => 'From brand identity and logos to marketing collateral, UI/UX, and print materials — we make your brand look world-class.',
        'items' => ['Logo & Brand Identity Design','Business Cards & Stationery','UI/UX for Web & Mobile Apps','Social Media Graphics','Brochures, Banners & Posters','Product Packaging Design'],
      ],
      [
        'id'    => 'social',
        'icon'  => '📱',
        'num'   => '06',
        'grad'  => 'linear-gradient(135deg,#FF6B9D,#FFB347)',
        'title' => 'Social Media Management',
        'desc'  => 'Strategic content creation, scheduling, and community management across Facebook, Instagram, LinkedIn, and beyond.',
        'items' => ['Content Strategy & Calendar','Graphic & Video Post Creation','Facebook & Instagram Ads','Community Management','Analytics & Monthly Reports','Influencer Collaboration'],
      ],
      [
        'id'    => 'consulting',
        'icon'  => '🧠',
        'num'   => '07',
        'grad'  => 'linear-gradient(135deg,#00C2FF,#7B61FF)',
        'title' => 'IT Consultancy',
        'desc'  => '15+ years of expertise to guide your technology decisions — from system audits and vendor selection to digital transformation roadmaps.',
        'items' => ['IT Infrastructure Audits','Digital Transformation Strategy','Technology Vendor Selection','Software Architecture Review','IT Policy & Compliance','Cost Optimisation Planning'],
      ],
      [
        'id'    => 'infra',
        'icon'  => '🛡️',
        'num'   => '08',
        'grad'  => 'linear-gradient(135deg,#0A2540,#1a4a8a)',
        'title' => 'Infrastructure & Security',
        'desc'  => 'Enterprise-grade server deployment, cloud migration, and cybersecurity hardening to keep your systems fast, reliable, and secure.',
        'items' => ['Server Setup & Virtualisation','Cloud Migration (AWS / Azure)','Cybersecurity Hardening','Backup & Disaster Recovery','SSL, DNS & Domain Management','24/7 Monitoring & Support'],
      ],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($moreServices as $i => $svc): ?>
      <div class="col-md-6" id="<?= $svc['id'] ?>" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 120 ?>">
        <div style="border:1px solid var(--border);border-radius:24px;overflow:hidden;
          background:#fff;height:100%;transition:all 0.4s;"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.1)';this.style.borderColor='rgba(0,194,255,0.25)'"
          onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)'">

          <!-- Coloured header -->
          <div style="background:<?= $svc['grad'] ?>;padding:2rem 2rem 1.5rem;position:relative;overflow:hidden;">
            <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;
              border-radius:50%;background:rgba(255,255,255,0.08);"></div>
            <div style="display:flex;align-items:center;gap:1rem;position:relative;z-index:1;">
              <span style="font-size:2.5rem;"><?= $svc['icon'] ?></span>
              <div>
                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);font-weight:600;letter-spacing:1px;">SERVICE <?= $svc['num'] ?></div>
                <h4 style="color:#fff;font-size:1.25rem;margin:0;"><?= $svc['title'] ?></h4>
              </div>
            </div>
          </div>

          <!-- Body -->
          <div style="padding:1.8rem 2rem 2rem;">
            <p style="color:var(--muted);font-size:0.93rem;line-height:1.7;margin-bottom:1.2rem;"><?= $svc['desc'] ?></p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:1.5rem;">
              <?php foreach($svc['items'] as $item): ?>
              <div style="display:flex;align-items:flex-start;gap:7px;">
                <span style="width:16px;height:16px;border-radius:50%;background:linear-gradient(135deg,#00C2FF,#7B61FF);
                  display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                  <i class="bi bi-check" style="color:#fff;font-size:0.65rem;font-weight:900;"></i>
                </span>
                <span style="font-size:0.83rem;color:var(--text);line-height:1.4;"><?= $item ?></span>
              </div>
              <?php endforeach; ?>
            </div>
            <a href="contact.php" style="display:inline-flex;align-items:center;gap:6px;
              color:var(--accent2);font-size:0.88rem;font-weight:600;text-decoration:none;
              transition:gap 0.3s;"
              onmouseover="this.style.gap='12px'"
              onmouseout="this.style.gap='6px'">
              Enquire Now <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     PROCESS — HOW WE DELIVER
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--primary);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge" style="background:rgba(0,194,255,0.12);color:var(--accent);">Delivery Model</span>
        <h2 class="section-title mt-2" style="color:#fff;">How We <span>Deliver Every Project</span></h2>
        <p class="section-sub mx-auto mt-3" style="color:rgba(255,255,255,0.6);">A structured, transparent process that keeps projects on time, on scope, and on budget — every time.</p>
      </div>
    </div>

    <?php
    $process = [
      ['Discovery & Scoping',   'bi-binoculars-fill',  'We deeply understand your business, goals, and constraints before writing a single line of code.'],
      ['Proposal & Planning',   'bi-file-text-fill',   'A clear, detailed proposal with timeline, cost, and deliverables — no vague estimates.'],
      ['Design & Prototyping',  'bi-palette-fill',     'Interactive wireframes and prototypes so you can see and feel the solution before it\'s built.'],
      ['Development & Testing', 'bi-code-slash',       'Agile development with weekly updates, QA testing, and milestone reviews throughout.'],
      ['Deployment & Training', 'bi-rocket-takeoff-fill','Smooth go-live with full team training and documentation handed over.'],
      ['Support & Growth',      'bi-headset',          'Post-launch monitoring, bug fixes, and proactive improvements as your business evolves.'],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($process as $i => $step): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div style="border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:2rem;
          background:rgba(255,255,255,0.03);height:100%;transition:all 0.4s;"
          onmouseover="this.style.background='rgba(255,255,255,0.07)';this.style.borderColor='rgba(0,194,255,0.3)';this.style.transform='translateY(-6px)'"
          onmouseout="this.style.background='rgba(255,255,255,0.03)';this.style.borderColor='rgba(255,255,255,0.08)';this.style.transform=''">
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
            <div style="width:50px;height:50px;border-radius:14px;
              background:linear-gradient(135deg,rgba(0,194,255,0.2),rgba(123,97,255,0.2));
              border:1px solid rgba(0,194,255,0.2);
              display:flex;align-items:center;justify-content:center;">
              <i class="bi <?= $step[1] ?>" style="color:var(--accent);font-size:1.2rem;"></i>
            </div>
            <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;
              background:linear-gradient(135deg,#00C2FF,#7B61FF);
              -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
              line-height:1;"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></div>
          </div>
          <h5 style="color:#fff;font-size:1rem;margin-bottom:0.5rem;"><?= $step[0] ?></h5>
          <p style="color:rgba(255,255,255,0.5);font-size:0.88rem;margin:0;line-height:1.6;"><?= $step[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     PRICING TIERS (Simple)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Pricing</span>
        <h2 class="section-title">Transparent <span>Pricing Packages</span></h2>
        <p class="section-sub mx-auto mt-3">Choose a starting point — all packages are fully customisable to your exact requirements.</p>
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      <?php
      $plans = [
        [
          'Starter',   'For small businesses getting online.',
          ['Business website (up to 5 pages)','Responsive mobile design','Contact form & Google Maps','Basic SEO setup','1 month free support'],
          false, 'Contact for Pricing', '#00C2FF',
        ],
        [
          'Business',  'For growing businesses needing more power.',
          ['Up to 15-page website or web app','Custom design & branding','CMS / admin panel','Social media integration','3 months free support','Training session included'],
          true, 'Most Popular', '#7B61FF',
        ],
        [
          'Enterprise','Full-scale IT transformation.',
          ['Custom software or ERP system','Full infrastructure setup','CCTV & network installation','Dedicated project manager','12 months priority support','SLA guaranteed response'],
          false, 'Contact for Pricing', '#00C2FF',
        ],
      ];
      foreach($plans as $i => $plan): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 120 ?>">
        <div style="background:#fff;border-radius:24px;overflow:hidden;height:100%;
          border:<?= $plan[3] ? '2px solid var(--accent2)' : '1px solid var(--border)' ?>;
          position:relative;transition:all 0.4s;
          <?= $plan[3] ? 'box-shadow:0 20px 60px rgba(123,97,255,0.15);' : '' ?>"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.12)'"
          onmouseout="this.style.transform='';this.style.boxShadow='<?= $plan[3] ? '0 20px 60px rgba(123,97,255,0.15)' : '' ?>'">

          <?php if($plan[3]): ?>
          <div style="background:var(--accent2);text-align:center;padding:6px;
            font-size:0.78rem;color:#fff;font-weight:600;letter-spacing:1px;">
            ⭐ <?= $plan[4] ?>
          </div>
          <?php endif; ?>

          <div style="padding:2rem 2rem 1.5rem;border-bottom:1px solid var(--border);">
            <div style="width:48px;height:48px;border-radius:14px;
              background:linear-gradient(135deg,rgba(0,194,255,0.1),rgba(123,97,255,0.1));
              border:1px solid rgba(0,194,255,0.15);
              display:flex;align-items:center;justify-content:center;
              font-size:1.4rem;margin-bottom:1rem;">
              <?= ['🌱','🚀','🏢'][$i] ?>
            </div>
            <h4 style="color:var(--primary);font-size:1.3rem;margin-bottom:0.3rem;"><?= $plan[0] ?></h4>
            <p style="color:var(--muted);font-size:0.88rem;margin:0;"><?= $plan[1] ?></p>
          </div>

          <div style="padding:1.5rem 2rem 2rem;">
            <ul style="list-style:none;padding:0;margin:0 0 1.5rem;">
              <?php foreach($plan[2] as $feat): ?>
              <li style="padding:6px 0;display:flex;align-items:flex-start;gap:8px;
                font-size:0.88rem;color:var(--text);">
                <i class="bi bi-check-circle-fill" style="color:#22c55e;flex-shrink:0;margin-top:2px;"></i>
                <?= $feat ?>
              </li>
              <?php endforeach; ?>
            </ul>
            <a href="contact.php" style="display:flex;align-items:center;justify-content:center;gap:8px;
              padding:0.85rem;border-radius:50px;text-decoration:none;font-weight:600;font-size:0.9rem;
              background:<?= $plan[3] ? 'linear-gradient(135deg,#00C2FF,#7B61FF)' : 'transparent' ?>;
              color:<?= $plan[3] ? '#fff' : 'var(--primary)' ?>;
              border:<?= $plan[3] ? 'none' : '1px solid var(--border)' ?>;
              transition:all 0.3s;"
              onmouseover="this.style.background='linear-gradient(135deg,#00C2FF,#7B61FF)';this.style.color='#fff';this.style.border='none'"
              onmouseout="this.style.background='<?= $plan[3] ? 'linear-gradient(135deg,#00C2FF,#7B61FF)' : 'transparent' ?>';this.style.color='<?= $plan[3] ? '#fff' : 'var(--primary)' ?>';this.style.border='<?= $plan[3] ? 'none' : '1px solid var(--border)' ?>'">
              Get a Quote <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <p class="text-center mt-4" style="color:var(--muted);font-size:0.88rem;">
      All prices are project-based and quoted after a free initial consultation. 
      <a href="contact.php" style="color:var(--accent2);font-weight:600;">Contact us</a> to discuss your specific needs.
    </p>

  </div>
</section>


<!-- ══════════════════════════════════════
     TECH STACK
══════════════════════════════════════ -->
<section style="padding:80px 0;background:#fff;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Technologies</span>
        <h2 class="section-title">Our <span>Technology Stack</span></h2>
        <p class="section-sub mx-auto mt-3">We work with the best-in-class tools and technologies to deliver robust, scalable, future-proof solutions.</p>
      </div>
    </div>

    <?php
    $techGroups = [
      ['⚙️ Backend',     ['PHP','Laravel','Python','Node.js','MySQL','PostgreSQL','REST API','GraphQL']],
      ['🎨 Frontend',    ['HTML5','CSS3','Bootstrap 5','JavaScript','React','Vue.js','Tailwind CSS','SCSS']],
      ['📱 Mobile',      ['Flutter','React Native','Android Studio','Firebase','Push Notifications','App Store Publish']],
      ['☁️ Cloud & Ops', ['AWS','Google Cloud','cPanel','Linux','Nginx','Apache','Docker','Git']],
      ['🔒 Security',    ['SSL/TLS','Firewall Config','VPN Setup','Penetration Testing','2FA','OWASP Standards']],
      ['🎬 Design',      ['Figma','Adobe XD','Photoshop','Illustrator','Canva Pro','After Effects']],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($techGroups as $i => $group): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div style="border:1px solid var(--border);border-radius:20px;padding:1.8rem;height:100%;
          transition:all 0.3s;"
          onmouseover="this.style.borderColor='rgba(0,194,255,0.3)';this.style.boxShadow='0 16px 40px rgba(0,37,64,0.08)'"
          onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow=''">
          <h6 style="color:var(--primary);font-size:0.95rem;margin-bottom:1rem;"><?= $group[0] ?></h6>
          <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <?php foreach($group[1] as $t): ?>
            <span style="background:rgba(0,194,255,0.06);border:1px solid rgba(0,194,255,0.15);
              border-radius:50px;padding:4px 12px;font-size:0.8rem;
              color:var(--accent2);font-weight:500;transition:all 0.2s;"
              onmouseover="this.style.background='rgba(0,194,255,0.15)';this.style.borderColor='rgba(0,194,255,0.4)'"
              onmouseout="this.style.background='rgba(0,194,255,0.06)';this.style.borderColor='rgba(0,194,255,0.15)'"><?= $t ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     FAQ
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">FAQ</span>
        <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="accordion" id="faqAccordion">
          <?php
          $faqs = [
            ['How long does a typical project take?',
             'Timelines vary by project scope. A business website typically takes 2–4 weeks. A custom software or ERP system can take 2–6 months. We provide a detailed timeline in our proposal before work begins.'],
            ['Do you provide ongoing maintenance and support?',
             'Yes — all projects include a free post-launch support period (duration depends on the package). We also offer affordable monthly maintenance retainers for long-term support.'],
            ['Can you work with our existing systems?',
             'Absolutely. We regularly integrate with existing platforms, APIs, and databases. Our team will assess your current setup and propose the best integration approach.'],
            ['Do you work with clients outside Sri Lanka?',
             'Yes. We work with clients locally and internationally. Remote collaboration is seamless — we use video calls, project management tools, and structured reporting to keep you informed regardless of location.'],
            ['What information do you need to provide a quote?',
             'A brief description of what you need, your target users, any design preferences, and your approximate timeline or deadline is enough to get started. We\'ll gather the rest during our free consultation call.'],
            ['How do payments work?',
             'We typically work on a milestone-based payment structure — a deposit to begin, payments at key milestones, and a final payment on delivery. This is detailed clearly in every project proposal.'],
          ];
          foreach($faqs as $i => $faq): ?>
          <div class="accordion-item" style="border:1px solid var(--border);border-radius:14px;
            margin-bottom:12px;overflow:hidden;background:#fff;">
            <h2 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>"
                type="button" data-bs-toggle="collapse"
                data-bs-target="#faq<?= $i ?>"
                style="font-family:'Syne',sans-serif;font-size:0.95rem;font-weight:600;
                  color:var(--primary);background:#fff;box-shadow:none;padding:1.2rem 1.5rem;">
                <?= $faq[0] ?>
              </button>
            </h2>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
              data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:var(--muted);font-size:0.92rem;
                line-height:1.7;padding:0 1.5rem 1.5rem;">
                <?= $faq[1] ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     CTA
══════════════════════════════════════ -->
<section class="cta-section">
  <div class="container position-relative" style="z-index:1;">
    <div data-aos="fade-up">
      <h2>Not Sure Which Service<br>You Need?</h2>
      <p>Tell us about your challenge and we'll recommend the best solution — no obligation, completely free.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn-cta-white">
          Book Free Consultation <i class="bi bi-arrow-right"></i>
        </a>
        <a href="tel:+94743449693" class="btn-outline-custom" style="border-color:rgba(255,255,255,0.4);color:#fff;">
          <i class="bi bi-telephone-fill"></i> Call Us Now
        </a>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>