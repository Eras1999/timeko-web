<?php
$pageTitle   = 'About Us – Timeko Solutions | IT Experts in Sri Lanka';
$currentPage = 'about';
include 'includes/header.php';
?>

<!-- ══════════════════════════════════════
     PAGE HERO
══════════════════════════════════════ -->
<section class="page-hero">
  <div class="container position-relative" style="z-index:1;">
    <nav aria-label="breadcrumb" data-aos="fade-down">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">About Us</li>
      </ol>
    </nav>
    <div class="row align-items-center">
      <div class="col-lg-7" data-aos="fade-right">
        <span class="section-badge" style="background:rgba(0,194,255,0.1);color:var(--accent);">Our Story</span>
        <h1 class="mt-2">We Are <span style="background:linear-gradient(135deg,#00C2FF,#7B61FF);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Timeko Solutions</span></h1>
        <p class="mt-3">
          For over 15 years, we've been the trusted technology partner for businesses across Sri Lanka —
          turning bold ideas into reliable, scalable digital solutions.
        </p>
      </div>
      <div class="col-lg-5 d-none d-lg-flex justify-content-end" data-aos="fade-left">
        <!-- Floating About Stats -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:320px;">
          <?php
          $heroStats = [
            ['🏆','15+','Years Active'],
            ['🚀','200+','Projects Done'],
            ['🌍','10+','Industries'],
            ['⭐','4.9','Client Rating'],
          ];
          foreach($heroStats as $hs): ?>
          <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);
            border-radius:16px;padding:1.2rem;text-align:center;backdrop-filter:blur(10px);
            transition:all 0.3s;" 
            onmouseover="this.style.background='rgba(0,194,255,0.12)'"
            onmouseout="this.style.background='rgba(255,255,255,0.08)'">
            <div style="font-size:1.8rem;"><?= $hs[0] ?></div>
            <div style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:#fff;line-height:1.1;"><?= $hs[1] ?></div>
            <div style="font-size:0.78rem;color:rgba(255,255,255,0.5);margin-top:2px;"><?= $hs[2] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     WHO WE ARE  (Story + Image)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Visual Side -->
      <div class="col-lg-5" data-aos="fade-right">
        <div style="position:relative;">
          <!-- Main visual card -->
          <div style="background:var(--gradient);border-radius:28px;padding:3rem 2.5rem;text-align:center;
            position:relative;overflow:hidden;">
            <div style="position:absolute;top:-60px;right:-60px;width:220px;height:220px;
              border-radius:50%;background:rgba(0,194,255,0.12);"></div>
            <div style="position:absolute;bottom:-40px;left:-40px;width:160px;height:160px;
              border-radius:50%;background:rgba(123,97,255,0.12);"></div>
            <div style="position:relative;z-index:1;">
              <div style="width:80px;height:80px;border-radius:22px;
                background:linear-gradient(135deg,#00C2FF,#7B61FF);
                display:flex;align-items:center;justify-content:center;
                margin:0 auto 1.5rem;font-size:2.2rem;">
                <i class="bi bi-lightning-charge-fill" style="color:#fff;"></i>
              </div>
              <h3 style="color:#fff;font-size:1.6rem;margin-bottom:0.5rem;">Timeko Solutions</h3>
              <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:2rem;">
                IT Services &amp; Consultancy<br>Piliyandala, Sri Lanka 🇱🇰
              </p>
              <!-- Mini stat grid -->
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <?php
                $miniStats = [
                  ['2009','Founded'],['15+','Years'],['200+','Projects'],['8','Services'],
                ];
                foreach($miniStats as $ms): ?>
                <div style="background:rgba(255,255,255,0.08);border-radius:12px;padding:0.9rem 0.5rem;">
                  <div style="font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:800;color:var(--accent);"><?= $ms[0] ?></div>
                  <div style="font-size:0.78rem;color:rgba(255,255,255,0.5);"><?= $ms[1] ?></div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <!-- Badge floating -->
          <div style="position:absolute;bottom:-20px;right:-20px;
            background:#fff;border-radius:16px;padding:1rem 1.2rem;
            box-shadow:0 20px 50px rgba(0,37,64,0.15);
            border:1px solid rgba(0,194,255,0.15);display:flex;align-items:center;gap:10px;">
            <div style="width:44px;height:44px;border-radius:12px;
              background:linear-gradient(135deg,rgba(0,194,255,0.15),rgba(123,97,255,0.15));
              display:flex;align-items:center;justify-content:center;font-size:1.3rem;">⭐</div>
            <div>
              <div style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;color:var(--primary);">4.9 / 5.0</div>
              <div style="font-size:0.75rem;color:var(--muted);">Client Satisfaction</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Text Side -->
      <div class="col-lg-7" data-aos="fade-left">
        <span class="section-badge">Who We Are</span>
        <h2 class="section-title mt-2">Your One-Stop <span>Technology Partner</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1.2rem;font-size:1rem;">
          Timeko Solutions was founded with a single mission: to make enterprise-grade technology accessible to every business in Sri Lanka —
          regardless of size or budget. What started as a small web development shop has grown into a full-spectrum IT services company
          serving clients across retail, logistics, healthcare, finance, hospitality, and more.
        </p>
        <p style="color:var(--muted);line-height:1.8;margin-top:0.8rem;font-size:1rem;">
          Today, our team of engineers, designers, and consultants operates as one accountable unit — handling everything from 
          custom software and web applications to ERP systems, CCTV networks, cloud infrastructure, and cybersecurity.
          We don't just build technology; we build long-term partnerships.
        </p>

        <!-- Highlights -->
        <div class="row g-3 mt-3">
          <?php
          $highlights = [
            ['bi-check-circle-fill','#22c55e', 'ISO-aligned Development Standards'],
            ['bi-check-circle-fill','#22c55e', 'Dedicated Post-Launch Support Team'],
            ['bi-check-circle-fill','#22c55e', 'Sri Lanka\'s Trusted IT Partner Since 2009'],
            ['bi-check-circle-fill','#22c55e', 'Transparent Pricing — No Hidden Costs'],
          ];
          foreach($highlights as $h): ?>
          <div class="col-sm-6">
            <div style="display:flex;align-items:center;gap:10px;">
              <i class="bi <?= $h[0] ?>" style="color:<?= $h[1] ?>;font-size:1.1rem;flex-shrink:0;"></i>
              <span style="font-size:0.92rem;font-weight:500;color:var(--primary);"><?= $h[2] ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem;">
          <a href="contact.php" class="btn-primary-custom">
            Work With Us <i class="bi bi-arrow-right"></i>
          </a>
          <a href="portfolio.php" class="btn-outline-custom" style="border-color:var(--border);color:var(--primary);">
            See Our Work
          </a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     MISSION · VISION · VALUES  (Cards)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Our Foundation</span>
        <h2 class="section-title">Mission, Vision <span>&amp; Values</span></h2>
      </div>
    </div>

    <div class="row g-4">

      <!-- Mission -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
        <div style="background:#fff;border:1px solid var(--border);border-radius:24px;padding:2.5rem;height:100%;
          transition:all 0.4s;position:relative;overflow:hidden;cursor:default;"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.1)';this.style.borderColor='rgba(0,194,255,0.3)'"
          onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)'">
          <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;
            border-radius:50%;background:rgba(0,194,255,0.05);"></div>
          <div style="width:64px;height:64px;border-radius:18px;
            background:linear-gradient(135deg,#00C2FF,#0A2540);
            display:flex;align-items:center;justify-content:center;
            font-size:1.8rem;margin-bottom:1.5rem;">🎯</div>
          <h4 style="font-size:1.3rem;color:var(--primary);margin-bottom:0.8rem;">Our Mission</h4>
          <p style="color:var(--muted);line-height:1.7;font-size:0.95rem;margin:0;">
            To deliver reliable, innovative, and affordable technology solutions that empower Sri Lankan businesses
            to operate smarter, grow faster, and compete confidently in a digital world.
          </p>
        </div>
      </div>

      <!-- Vision -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div style="background:var(--gradient);border-radius:24px;padding:2.5rem;height:100%;
          transition:all 0.4s;position:relative;overflow:hidden;cursor:default;"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.2)'"
          onmouseout="this.style.transform='';this.style.boxShadow=''">
          <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;
            border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <div style="width:64px;height:64px;border-radius:18px;
            background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);
            display:flex;align-items:center;justify-content:center;
            font-size:1.8rem;margin-bottom:1.5rem;">🌟</div>
          <h4 style="font-size:1.3rem;color:#fff;margin-bottom:0.8rem;">Our Vision</h4>
          <p style="color:rgba(255,255,255,0.75);line-height:1.7;font-size:0.95rem;margin:0;">
            To become Sri Lanka's most trusted IT services company — recognised for engineering excellence,
            integrity in every engagement, and technology that genuinely transforms businesses.
          </p>
        </div>
      </div>

      <!-- Values -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div style="background:#fff;border:1px solid var(--border);border-radius:24px;padding:2.5rem;height:100%;
          transition:all 0.4s;position:relative;overflow:hidden;cursor:default;"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.1)';this.style.borderColor='rgba(123,97,255,0.3)'"
          onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--border)'">
          <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;
            border-radius:50%;background:rgba(123,97,255,0.05);"></div>
          <div style="width:64px;height:64px;border-radius:18px;
            background:linear-gradient(135deg,#7B61FF,#0A2540);
            display:flex;align-items:center;justify-content:center;
            font-size:1.8rem;margin-bottom:1.5rem;">💎</div>
          <h4 style="font-size:1.3rem;color:var(--primary);margin-bottom:0.8rem;">Our Values</h4>
          <div style="display:flex;flex-direction:column;gap:8px;">
            <?php
            $vals = ['Integrity','Innovation','Excellence','Accountability','Partnership'];
            foreach($vals as $v): ?>
            <div style="display:flex;align-items:center;gap:8px;">
              <span style="width:6px;height:6px;border-radius:50%;background:var(--accent2);flex-shrink:0;"></span>
              <span style="color:var(--muted);font-size:0.92rem;"><?= $v ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     TIMELINE — COMPANY JOURNEY
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;overflow:hidden;">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Our Journey</span>
        <h2 class="section-title">15 Years of <span>Growth &amp; Impact</span></h2>
        <p class="section-sub mx-auto mt-3">Every milestone is a story of a client we helped, a challenge we solved, and a team that grew stronger.</p>
      </div>
    </div>

    <?php
    $timeline = [
      ['2009', '🚀', 'Founded',              'Timeko Solutions was born in Piliyandala with a small team of 3, focused on web development for local businesses.'],
      ['2012', '📈', 'ERP Division Launched', 'Expanded into enterprise software. Delivered our first ERP system for a retail chain with 5 branches.'],
      ['2015', '🔒', 'Security Practice',     'Launched our Network & Security division. Installed CCTV and network infrastructure for 30+ clients.'],
      ['2018', '🌐', '100 Projects Milestone','Celebrated 100 successfully delivered projects. Team grew to 15+ professionals.'],
      ['2021', '☁️', 'Cloud & Mobile',        'Entered cloud infrastructure and mobile app development. Partnered with AWS and Google Cloud.'],
      ['2024', '🏆', '200 Projects & Beyond', 'Surpassed 200 projects, 150 active clients, and expanded service offerings to cover full IT consultancy.'],
    ];
    ?>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div style="position:relative;">
          <!-- Centre line -->
          <div style="position:absolute;left:50%;top:0;bottom:0;width:2px;
            background:linear-gradient(to bottom,var(--accent),var(--accent2));
            transform:translateX(-50%);opacity:0.2;"></div>

          <?php foreach($timeline as $i => $tl):
            $isLeft = $i % 2 === 0;
          ?>
          <div class="row align-items-center mb-4" data-aos="<?= $isLeft ? 'fade-right' : 'fade-left' ?>" data-aos-delay="<?= $i * 80 ?>">

            <?php if($isLeft): ?>
            <!-- LEFT side -->
            <div class="col-5 text-end pe-4">
              <div style="background:#fff;border:1px solid var(--border);border-radius:20px;
                padding:1.5rem 1.8rem;display:inline-block;text-align:left;
                transition:all 0.3s;max-width:340px;"
                onmouseover="this.style.borderColor='rgba(0,194,255,0.4)';this.style.transform='translateX(-6px)';this.style.boxShadow='0 20px 40px rgba(0,37,64,0.1)'"
                onmouseout="this.style.borderColor='var(--border)';this.style.transform='';this.style.boxShadow=''">
                <div style="font-size:1.8rem;margin-bottom:0.5rem;"><?= $tl[1] ?></div>
                <h6 style="color:var(--primary);font-size:1rem;margin-bottom:0.3rem;"><?= $tl[2] ?></h6>
                <p style="color:var(--muted);font-size:0.85rem;margin:0;line-height:1.6;"><?= $tl[3] ?></p>
              </div>
            </div>
            <!-- Centre dot -->
            <div class="col-2 d-flex justify-content-center">
              <div style="width:48px;height:48px;border-radius:50%;
                background:var(--gradient);border:3px solid #fff;
                box-shadow:0 0 0 4px rgba(0,194,255,0.2);
                display:flex;align-items:center;justify-content:center;
                font-family:'Syne',sans-serif;font-weight:800;color:#fff;font-size:0.75rem;
                position:relative;z-index:1;">
                <?= $tl[0] ?>
              </div>
            </div>
            <div class="col-5"></div>

            <?php else: ?>
            <div class="col-5"></div>
            <div class="col-2 d-flex justify-content-center">
              <div style="width:48px;height:48px;border-radius:50%;
                background:var(--gradient);border:3px solid #fff;
                box-shadow:0 0 0 4px rgba(123,97,255,0.2);
                display:flex;align-items:center;justify-content:center;
                font-family:'Syne',sans-serif;font-weight:800;color:#fff;font-size:0.75rem;
                position:relative;z-index:1;">
                <?= $tl[0] ?>
              </div>
            </div>
            <!-- RIGHT side -->
            <div class="col-5 ps-4">
              <div style="background:#fff;border:1px solid var(--border);border-radius:20px;
                padding:1.5rem 1.8rem;display:inline-block;
                transition:all 0.3s;max-width:340px;"
                onmouseover="this.style.borderColor='rgba(123,97,255,0.4)';this.style.transform='translateX(6px)';this.style.boxShadow='0 20px 40px rgba(0,37,64,0.1)'"
                onmouseout="this.style.borderColor='var(--border)';this.style.transform='';this.style.boxShadow=''">
                <div style="font-size:1.8rem;margin-bottom:0.5rem;"><?= $tl[1] ?></div>
                <h6 style="color:var(--primary);font-size:1rem;margin-bottom:0.3rem;"><?= $tl[2] ?></h6>
                <p style="color:var(--muted);font-size:0.85rem;margin:0;line-height:1.6;"><?= $tl[3] ?></p>
              </div>
            </div>
            <?php endif; ?>

          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     TEAM SECTION
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">The People</span>
        <h2 class="section-title">Meet the <span>Expert Team</span></h2>
        <p class="section-sub mx-auto mt-3">Passionate professionals united by a love for technology and a commitment to client success.</p>
      </div>
    </div>

    <?php
    $team = [
      ['👨‍💼', 'Nimal Perera',      'Founder & CEO',             'bg-gradient-1', '15 years leading technology strategy for businesses across Sri Lanka.',        ['bi-linkedin','bi-twitter-x']],
      ['👩‍💻', 'Dilini Jayawardena','Lead Software Engineer',     'bg-gradient-2', 'Full-stack expert with deep knowledge in PHP, Laravel, and React ecosystems.',  ['bi-linkedin','bi-github']],
      ['👨‍🎨', 'Kasun Silva',       'UI/UX & Design Lead',        'bg-gradient-3', 'Creates stunning digital experiences — from wireframes to pixel-perfect code.',  ['bi-linkedin','bi-dribbble']],
      ['👩‍🔧', 'Samanthi Fernando', 'Network & Security Engineer', 'bg-gradient-1', 'Certified network specialist with 10+ years in infrastructure and CCTV systems.',['bi-linkedin','bi-twitter-x']],
      ['👨‍💻', 'Ravindu Bandara',   'ERP Solutions Architect',    'bg-gradient-2', 'Designs and deploys enterprise ERP systems that transform business operations.',   ['bi-linkedin','bi-github']],
      ['👩‍📊', 'Amaya Wickrama',    'Client Success Manager',     'bg-gradient-3', 'Ensures every client relationship delivers measurable value and long-term success.', ['bi-linkedin','bi-twitter-x']],
    ];
    $gradients = [
      'bg-gradient-1' => 'linear-gradient(135deg,#0A2540,#1a4a8a)',
      'bg-gradient-2' => 'linear-gradient(135deg,#1a4a8a,#7B61FF)',
      'bg-gradient-3' => 'linear-gradient(135deg,#7B61FF,#00C2FF)',
    ];
    ?>

    <div class="row g-4">
      <?php foreach($team as $i => $m): ?>
      <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
        <div class="team-card" style="border-radius:20px;overflow:hidden;background:#fff;
          border:1px solid var(--border);transition:all 0.4s;text-align:center;"
          onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 30px 60px rgba(0,37,64,0.12)'"
          onmouseout="this.style.transform='';this.style.boxShadow=''">

          <!-- Avatar area -->
          <div style="height:180px;background:<?= $gradients[$m[3]] ?>;
            display:flex;align-items:center;justify-content:center;
            position:relative;overflow:hidden;">
            <!-- Decoration circles -->
            <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;
              border-radius:50%;background:rgba(255,255,255,0.05);"></div>
            <div style="position:absolute;bottom:-20px;left:-20px;width:80px;height:80px;
              border-radius:50%;background:rgba(255,255,255,0.05);"></div>
            <span style="font-size:5rem;position:relative;z-index:1;"><?= $m[0] ?></span>
            <!-- Gradient bottom border -->
            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;
              background:linear-gradient(90deg,#00C2FF,#7B61FF);"></div>
          </div>

          <!-- Info -->
          <div style="padding:1.5rem 1.5rem 1.8rem;">
            <h5 style="color:var(--primary);font-size:1.05rem;margin-bottom:0.2rem;"><?= $m[1] ?></h5>
            <span style="color:var(--accent2);font-size:0.82rem;font-weight:600;
              background:rgba(123,97,255,0.08);padding:3px 12px;border-radius:50px;
              display:inline-block;margin-bottom:0.8rem;"><?= $m[2] ?></span>
            <p style="color:var(--muted);font-size:0.85rem;line-height:1.6;margin-bottom:1rem;"><?= $m[4] ?></p>

            <!-- Social icons -->
            <div style="display:flex;justify-content:center;gap:8px;">
              <?php foreach($m[5] as $icon): ?>
              <a href="#" style="width:34px;height:34px;border-radius:50%;
                border:1px solid var(--border);display:flex;align-items:center;justify-content:center;
                color:var(--muted);text-decoration:none;font-size:0.85rem;transition:all 0.3s;"
                onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)';this.style.background='rgba(0,194,255,0.1)'"
                onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)';this.style.background=''">
                <i class="bi <?= $icon ?>"></i>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     CORE VALUES  (horizontal icon cards)
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">

    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <span class="section-badge">What Drives Us</span>
        <h2 class="section-title mt-2">Built on <span>Strong Values</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;font-size:0.97rem;">
          Our values aren't just words on a wall — they're the principles every team member applies
          in every client interaction, every line of code, and every project decision.
        </p>
        <a href="contact.php" class="btn-primary-custom mt-3" style="display:inline-flex;align-items:center;gap:8px;">
          Join Our Journey <i class="bi bi-arrow-right"></i>
        </a>
      </div>

      <div class="col-lg-7" data-aos="fade-left">
        <div class="row g-3">
          <?php
          $coreVals = [
            ['🤝','Integrity',       'We do what we say. Honest timelines, transparent pricing, no surprises.'],
            ['💡','Innovation',      'We constantly explore better tools and approaches to serve you more effectively.'],
            ['🏅','Excellence',      'We hold ourselves to high standards in code quality, design, and delivery.'],
            ['🎯','Accountability',  'We own our results. If something isn\'t right, we fix it — no excuses.'],
            ['🌱','Client Growth',   'Your success is our metric. We measure ourselves by the impact we create.'],
            ['🔐','Security First',  'Every solution we build has security baked in from day one.'],
          ];
          foreach($coreVals as $i => $cv): ?>
          <div class="col-sm-6" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 100 ?>">
            <div class="value-card">
              <div class="value-icon"><?= $cv[0] ?></div>
              <div>
                <h6><?= $cv[1] ?></h6>
                <p><?= $cv[2] ?></p>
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
     INDUSTRIES WE SERVE
══════════════════════════════════════ -->
<section style="padding:100px 0;background:var(--light-bg);">
  <div class="container">

    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Industries</span>
        <h2 class="section-title">Sectors We <span>Serve</span></h2>
        <p class="section-sub mx-auto mt-3">We've built solutions for a wide range of industries — bringing domain knowledge and technical depth to every engagement.</p>
      </div>
    </div>

    <?php
    $industries = [
      ['🛒','Retail & E-Commerce',   'POS systems, inventory management, e-commerce platforms.'],
      ['🏥','Healthcare',            'Patient management, clinic systems, health data security.'],
      ['🏭','Manufacturing',          'Production tracking, quality control, CCTV & access systems.'],
      ['🏦','Finance & Insurance',    'Secure portals, CRM systems, document management.'],
      ['🚚','Logistics & Transport',  'Fleet tracking, route optimisation, delivery management.'],
      ['🏨','Hospitality',           'Hotel management systems, booking engines, guest Wi-Fi.'],
      ['🎓','Education',             'School ERP, LMS platforms, student portals.'],
      ['🏗️','Construction & Real Estate','Project tracking, client portals, reporting dashboards.'],
    ];
    ?>

    <div class="row g-3">
      <?php foreach($industries as $i => $ind): ?>
      <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 80 ?>">
        <div style="background:#fff;border:1px solid var(--border);border-radius:16px;
          padding:1.5rem;text-align:center;height:100%;transition:all 0.35s;cursor:default;"
          onmouseover="this.style.transform='translateY(-6px)';this.style.borderColor='rgba(0,194,255,0.3)';this.style.boxShadow='0 20px 40px rgba(0,37,64,0.08)'"
          onmouseout="this.style.transform='';this.style.borderColor='var(--border)';this.style.boxShadow=''">
          <div style="font-size:2.2rem;margin-bottom:0.8rem;"><?= $ind[0] ?></div>
          <h6 style="color:var(--primary);font-size:0.92rem;margin-bottom:0.4rem;"><?= $ind[1] ?></h6>
          <p style="color:var(--muted);font-size:0.8rem;margin:0;line-height:1.5;"><?= $ind[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>


<!-- ══════════════════════════════════════
     TESTIMONIAL
══════════════════════════════════════ -->
<section class="testimonial-section">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up">
        <span class="section-badge">Kind Words</span>
        <h2 class="section-title">What Clients <span>Say About Us</span></h2>
      </div>
    </div>

    <?php
    $abTestimonials = [
      ['Timeko are not just a vendor — they\'ve become a strategic partner for our business. They understand our goals and always propose the right technology.',
       'Pradeep Jayasena', 'MD, Jayasena Holdings', 'PJ'],
      ['In 15 years of running my business, Timeko is the first IT company that actually delivered exactly what they promised, on time and within budget.',
       'Nalini De Silva', 'Director, De Silva Properties', 'ND'],
      ['Their support team responds within the hour — even on weekends. That kind of reliability is rare and genuinely valuable for our operations.',
       'Thilak Bandara', 'COO, LankaBev Distributors', 'TB'],
    ];
    ?>

    <div class="row g-4">
      <?php foreach($abTestimonials as $i => $t): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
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

  </div>
</section>


<!-- ══════════════════════════════════════
     CTA
══════════════════════════════════════ -->
<section class="cta-section">
  <div class="container position-relative" style="z-index:1;">
    <div data-aos="fade-up">
      <h2>Ready to Work<br>With Timeko?</h2>
      <p>Let's talk about your project — free consultation, no pressure, just good advice.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="contact.php" class="btn-cta-white">
          Start a Conversation <i class="bi bi-arrow-right"></i>
        </a>
        <a href="services.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,0.4);color:#fff;">
          Explore Services
        </a>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>