<?php
$pageTitle   = 'Timeko Solutions – Modern IT Services in Sri Lanka';
$currentPage = 'home';
include 'includes/header.php';
?>

<!-- ══════════════════════════════════════
     HERO SECTION
══════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="hero-grid"></div>
  <div class="container position-relative" style="z-index:2;">
    <div class="row align-items-center">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">
        <div class="hero-badge">
          <span class="dot"></span>
          15+ Years of IT Excellence in Sri Lanka
        </div>

        <h1>
          We Build<br>
          <span id="typewriter">Software Solutions</span><br>
          That Scale
        </h1>

        <p class="mt-3">
          From custom software and web development to ERP systems and enterprise security —
          Timeko Solutions is your end-to-end technology partner in Sri Lanka.
        </p>

        <div class="hero-btns">
          <a href="services.php" class="btn-primary-custom">
            <i class="bi bi-grid-3x3-gap-fill"></i> Explore Services
          </a>
          <a href="portfolio.php" class="btn-outline-custom">
            <i class="bi bi-eye"></i> View Our Work
          </a>
        </div>

        <div class="hero-stats">
          <div class="hero-stat">
            <div class="num"><span class="counter-num" data-target="15" data-suffix="+">0+</span></div>
            <div class="label">Years Experience</div>
          </div>
          <div class="hero-stat">
            <div class="num"><span class="counter-num" data-target="200" data-suffix="+">0+</span></div>
            <div class="label">Projects Delivered</div>
          </div>
          <div class="hero-stat">
            <div class="num"><span class="counter-num" data-target="98" data-suffix="%">0%</span></div>
            <div class="label">Client Satisfaction</div>
          </div>
        </div>
      </div>

      <!-- RIGHT FLOATING CARDS -->
      <div class="col-lg-6 d-none d-lg-block">
        <div class="hero-visual" style="height:480px;position:relative;">

          <!-- Centre device mockup -->
          <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
            width:260px;height:340px;background:rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.12);border-radius:24px;
            backdrop-filter:blur(20px);display:flex;flex-direction:column;
            align-items:center;justify-content:center;gap:12px;padding:1.5rem;">
            <div style="width:60px;height:60px;border-radius:18px;
              background:linear-gradient(135deg,#00C2FF,#7B61FF);
              display:flex;align-items:center;justify-content:center;font-size:1.8rem;">
              <i class="bi bi-lightning-charge-fill" style="color:#fff;"></i>
            </div>
            <div style="text-align:center;">
              <p style="color:#fff;font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;margin:0;">Timeko</p>
              <p style="color:rgba(255,255,255,0.5);font-size:0.8rem;margin:0;">IT Solutions</p>
            </div>
            <div style="width:100%;border-top:1px solid rgba(255,255,255,0.1);padding-top:12px;display:flex;flex-direction:column;gap:8px;">
              <?php
              $mini = [
                ['bi-code-slash','Software Dev','✓ Active'],
                ['bi-globe','Web Design','✓ Active'],
                ['bi-shield-check','Security','✓ Active'],
              ];
              foreach($mini as $m): ?>
              <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:28px;height:28px;border-radius:8px;background:rgba(0,194,255,0.15);
                  display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="bi <?= $m[0] ?>" style="color:var(--accent);font-size:0.8rem;"></i>
                </div>
                <span style="color:rgba(255,255,255,0.8);font-size:0.78rem;flex:1;"><?= $m[1] ?></span>
                <span style="color:#22c55e;font-size:0.7rem;"><?= $m[2] ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Floating cards -->
          <div class="hero-card float-card-1" style="width:190px;">
            <div class="icon"><i class="bi bi-graph-up-arrow" style="color:var(--accent);"></i></div>
            <h6>Projects Done</h6>
            <p style="font-size:1.4rem;font-weight:800;">200+</p>
          </div>

          <div class="hero-card float-card-2" style="width:190px;">
            <div class="icon"><i class="bi bi-people-fill" style="color:#7B61FF;"></i></div>
            <h6>Happy Clients</h6>
            <p style="font-size:1.4rem;font-weight:800;">150+</p>
          </div>

          <div class="hero-card float-card-3" style="width:190px;">
            <div class="icon"><i class="bi bi-award-fill" style="color:#FFB800;"></i></div>
            <h6>Client Rating</h6>
            <p style="font-size:1.4rem;font-weight:800;">4.9 / 5.0</p>
          </div>

        </div>
      </div>

    </div>
  </div>

  <!-- Scroll hint -->
  <div style="position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);
    display:flex;flex-direction:column;align-items:center;gap:8px;z-index:2;">
    <span style="color:rgba(255,255,255,0.4);font-size:0.75rem;letter-spacing:1px;">SCROLL DOWN</span>
    <div style="width:1px;height:40px;background:linear-gradient(to bottom,rgba(0,194,255,0.6),transparent);
      animation:float1 2s ease-in-out infinite;"></div>
  </div>
</section>


<!-- ══════════════════════════════════════
     MARQUEE CLIENTS / TECH STRIP
══════════════════════════════════════ -->
<div style="background:#F4F8FF;padding:20px 0;border-top:1px solid rgba(10,37,64,0.06);
  border-bottom:1px solid rgba(10,37,64,0.06);overflow:hidden;">
  <div style="display:flex;gap:3rem;white-space:nowrap;animation:marquee 20s linear infinite;width:max-content;">
    <?php
    $tech = ['PHP','Bootstrap','Laravel','MySQL','React','Node.js','WordPress','Python','Flutter','Linux','CCTV Systems','ERP Solutions','Cloud Hosting','UI/UX Design'];
    // repeat twice for seamless loop
    $all = array_merge($tech, $tech);
    foreach($all as $t): ?>
    <span style="color:var(--muted);font-size:0.85rem;font-weight:500;letter-spacing:0.5px;
      display:inline-flex;align-items:center;gap:8px;">
      <span style="width:5px;height:5px;border-radius:50%;background:var(--accent);display:inline-block;"></span>
      <?= $t ?>
    </span>
    <?php endforeach; ?>
  </div>
</div>
<style>
@keyframes marquee {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
</style>


<!-- ══════════════════════════════════════
     SERVICES SECTION
══════════════════════════════════════ -->
<section id="services" style="background:#fff;padding:100px 0;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">What We Do</span>
        <h2 class="section-title">Complete <span>IT Services</span><br>Under One Roof</h2>
        <p class="section-sub mx-auto mt-3">
          From building custom software to securing your network — we deliver end-to-end technology solutions tailored for your business.
        </p>
      </div>
    </div>

    <?php
    $services = [
      ['bi-code-slash',        'Software Development', 'Custom web and desktop applications built to automate and scale your business workflows.',    '#software'],
      ['bi-globe2',            'Web Development',      'Fast, responsive, modern websites and web apps that drive traffic and convert visitors.',     '#web'],
      ['bi-cpu',               'ERP Solutions',        'Integrated enterprise systems that unify your inventory, HR, finance, and operations.',        '#erp'],
      ['bi-router-fill',       'Network & CCTV',       'Reliable network infrastructure, CCTV surveillance, and access control installations.',       '#network'],
      ['bi-palette2',          'Graphic Design',       'Stunning brand identities, marketing materials, UI/UX designs that leave a lasting impression.','#design'],
      ['bi-megaphone',         'Social Media Mgmt',    'Strategic social media management to grow your brand and engage your target audience.',        '#social'],
      ['bi-person-gear',       'IT Consultancy',       '15+ years of expert guidance to align your technology investments with business goals.',       '#consulting'],
      ['bi-shield-lock-fill',  'Infrastructure & Security','Enterprise-grade server setup, cloud migration, cybersecurity, and ongoing support.',     '#infra'],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($services as $i => $s): ?>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 100 ?>">
        <div class="service-card">
          <div class="service-icon">
            <i class="bi <?= $s[0] ?>" style="color:var(--accent2);"></i>
          </div>
          <h5><?= $s[1] ?></h5>
          <p><?= $s[2] ?></p>
          <a href="services.php<?= $s[3] ?>" class="arrow-link">
            Learn More <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <a href="services.php" class="btn-primary-custom">
        View All Services <i class="bi bi-arrow-right"></i>
      </a>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     WHY CHOOSE US
══════════════════════════════════════ -->
<section class="why-section" id="why">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge" style="background:rgba(0,194,255,0.1);color:var(--accent);">Why Timeko</span>
        <h2 class="section-title" style="color:#fff;">Why Businesses <span>Choose Us</span></h2>
        <p class="section-sub mx-auto mt-3" style="color:rgba(255,255,255,0.6);">
          We combine technical excellence with genuine partnership — always focused on outcomes that matter to your business.
        </p>
      </div>
    </div>

    <?php
    $why = [
      ['01', 'One Accountable Team',  'A single team handles your software, web, design, and infrastructure — no finger-pointing between vendors.'],
      ['02', 'Tailored Solutions',    'We never sell pre-packaged templates. Every solution is architected around your specific business needs.'],
      ['03', 'Quality Engineering',   '15+ years of best practices baked into every line of code and every cable we install.'],
      ['04', 'Post-Launch Support',   'We stay with you after go-live — continuous maintenance, upgrades, and 24/7 emergency support.'],
      ['05', 'Transparent Pricing',   'Clear proposals, no hidden costs. You always know what you\'re paying for and why.'],
      ['06', 'Proven Track Record',   '200+ successfully delivered projects across industries in Sri Lanka and internationally.'],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($why as $i => $w): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div class="why-card">
          <div class="why-num"><?= $w[0] ?></div>
          <h5><?= $w[1] ?></h5>
          <p><?= $w[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     COUNTER STATS
══════════════════════════════════════ -->
<div class="counter-section">
  <div class="container">
    <div class="row justify-content-center text-center g-4">
      <?php
      $stats = [
        ['200', '+', 'Projects Completed'],
        ['15',  '+', 'Years of Experience'],
        ['150', '+', 'Happy Clients'],
        ['8',   '',  'Service Categories'],
      ];
      foreach($stats as $i => $st): ?>
      <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="counter-card">
          <span class="counter-num" data-target="<?= $st[0] ?>" data-suffix="<?= $st[1] ?>">0<?= $st[1] ?></span>
          <p><?= $st[2] ?></p>
        </div>
        <?php if($i < 3): ?>
        <div class="counter-divider d-none d-md-block" style="position:absolute;"></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>


<!-- ══════════════════════════════════════
     PORTFOLIO PREVIEW
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">

    <div class="row align-items-center mb-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-badge">Our Work</span>
        <h2 class="section-title">Recent <span>Projects</span><br>We're Proud Of</h2>
        <p class="section-sub mt-3">
          A snapshot of the diverse solutions we've delivered for businesses across Sri Lanka and beyond.
        </p>
      </div>
      <div class="col-lg-6 text-lg-end" data-aos="fade-left">
        <a href="portfolio.php" class="btn-outline-custom" style="border-color:var(--border);color:var(--primary);">
          View All Projects <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

    <?php
    $projects = [
      ['🏪', 'RetailPro ERP System',      'ERP',          ['ERP','PHP','MySQL'],         'Complete inventory + POS + HR system for a mid-size retail chain.'],
      ['🌐', 'Corporate Website Redesign', 'Web Design',   ['Bootstrap','PHP','SCSS'],    'Modern, fast, SEO-optimised website for a logistics company.'],
      ['📷', 'IP CCTV Network Install',    'Network',      ['CCTV','Networking','IP Cam'],'64-camera IP surveillance system for a manufacturing facility.'],
      ['📱', 'Mobile Ordering App',        'App Dev',      ['Flutter','Laravel','API'],   'Cross-platform food ordering app with real-time order tracking.'],
      ['🎨', 'Brand Identity Suite',       'Design',       ['Branding','Illustrator'],    'Full brand identity — logo, style guide, print and digital assets.'],
      ['🔒', 'IT Infrastructure Setup',    'Infrastructure',['Server','Linux','Security'],'On-premise server deployment and network security hardening.'],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($projects as $i => $p): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div class="portfolio-card">
          <div class="portfolio-img" style="background:linear-gradient(135deg,
            <?= ['#0A2540,#1a4a8a','#1a4a8a,#7B61FF','#7B61FF,#00C2FF','#00C2FF,#0A2540','#2d1b69,#7B61FF','#0A2540,#00C2FF'][$i] ?>);">
            <span style="font-size:3.5rem;"><?= $p[0] ?></span>
            <div class="portfolio-overlay">
              <a href="portfolio.php">View Details</a>
              <a href="contact.php">Similar Project?</a>
            </div>
          </div>
          <div class="portfolio-info">
            <span><?= $p[2] ?></span>
            <h6><?= $p[1] ?></h6>
            <p style="color:var(--muted);font-size:0.85rem;margin:0.4rem 0 0.6rem;"><?= $p[4] ?></p>
            <?php foreach($p[3] as $tag): ?>
            <span class="portfolio-tag"><?= $tag ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     PROCESS SECTION
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">How We Work</span>
        <h2 class="section-title">Our <span>4-Step</span> Process</h2>
        <p class="section-sub mx-auto mt-3">A proven framework that keeps every project on time, on budget, and on point.</p>
      </div>
    </div>

    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <?php
        $steps = [
          ['Discovery',   'We listen, analyse, and map your business goals into a clear technical specification.'],
          ['Engineering', 'Our developers build dependable, scalable systems using modern best practices.'],
          ['Security',    'Every solution is hardened with robust security measures before delivery.'],
          ['Support',     'Continuous maintenance, updates, and responsive support long after launch.'],
        ];
        foreach($steps as $i => $step): ?>
        <div class="process-step" data-aos="fade-right" data-aos-delay="<?= $i * 100 ?>">
          <div class="step-num"><?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></div>
          <div>
            <h6><?= $step[0] ?></h6>
            <p><?= $step[1] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div style="background:var(--gradient);border-radius:24px;padding:3rem;text-align:center;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;
            border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <div style="position:absolute;bottom:-30px;left:-30px;width:150px;height:150px;
            border-radius:50%;background:rgba(123,97,255,0.1);"></div>
          <div style="position:relative;z-index:1;">
            <div style="font-size:4rem;margin-bottom:1rem;">🚀</div>
            <h3 style="color:#fff;font-size:1.8rem;margin-bottom:1rem;">Ready to Start<br>Your Project?</h3>
            <p style="color:rgba(255,255,255,0.7);margin-bottom:1.5rem;">
              Tell us about your idea and we'll get back to you with a free consultation within 24 hours.
            </p>
            <a href="contact.php" class="btn-cta-white" style="display:inline-flex;align-items:center;gap:8px;">
              Get Free Consultation <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════ -->
<section class="testimonial-section">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Client Love</span>
        <h2 class="section-title">What Our <span>Clients Say</span></h2>
        <p class="section-sub mx-auto mt-3">Real words from real businesses we've helped grow with technology.</p>
      </div>
    </div>

    <?php
    $testimonials = [
      ['Timeko delivered our ERP system ahead of schedule and it has transformed how we run the business. Inventory, HR, and billing — all unified.',
       'Kamal Perera', 'CEO, RetailPlus Lanka', 'KP'],
      ['Their web development team is exceptional. The site they built is fast, modern, and has already doubled our online enquiries.',
       'Sunitha Fernando', 'Director, SunBridge Logistics', 'SF'],
      ['We had a complex CCTV network requirement. Timeko scoped, installed, and commissioned 64 cameras flawlessly. Highly recommended.',
       'Rajan Nair', 'Facility Manager, AgroTech Industries', 'RN'],
      ['The IT consultancy from Timeko helped us save 30% on infrastructure costs while actually improving performance. Money well spent.',
       'Dilsha Gunawardena', 'CTO, FinServe Solutions', 'DG'],
      ['Professional, communicative, and they truly understand business — not just technology. Best IT partner we\'ve worked with.',
       'Amara Wickramasinghe', 'MD, Amara Hotels Group', 'AW'],
    ];
    ?>

    <!-- Swiper -->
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
     CTA SECTION
══════════════════════════════════════ -->
<section class="cta-section">
  <div class="container position-relative" style="z-index:1;">
    <div data-aos="fade-up">
      <h2>Let's Build Something<br>Amazing Together</h2>
      <p>Whether you need a website, custom software, or a full IT infrastructure — we're ready to help.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn-cta-white">
          Start Your Project <i class="bi bi-arrow-right"></i>
        </a>
        <a href="tel:+94743449693" class="btn-outline-custom" style="border-color:rgba(255,255,255,0.4);color:#fff;">
          <i class="bi bi-telephone-fill"></i> +94 74 344 9693
        </a>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>
