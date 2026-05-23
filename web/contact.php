<?php
$pageTitle   = 'Contact Us – Timeko Solutions | Get a Free IT Consultation';
$currentPage = 'contact';

// ── Handle form submission ──
$formSent  = false;
$formError = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
  $name    = htmlspecialchars(trim($_POST['name']    ?? ''));
  $email   = htmlspecialchars(trim($_POST['email']   ?? ''));
  $phone   = htmlspecialchars(trim($_POST['phone']   ?? ''));
  $service = htmlspecialchars(trim($_POST['service'] ?? ''));
  $budget  = htmlspecialchars(trim($_POST['budget']  ?? ''));
  $message = htmlspecialchars(trim($_POST['message'] ?? ''));

  if ($name && $email && $message) {
    // Mail configuration — update with your SMTP or use PHP mail()
    $to      = 'info@timeko.online';
    $subject = "New Enquiry from $name – Timeko Website";
    $body    = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\nBudget: $budget\n\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email";
    // mail($to, $subject, $body, $headers); // Uncomment when hosting
    $formSent = true;
  } else {
    $formError = true;
  }
}

include 'includes/header.php';
?>

<!-- ══════════════════════════════════════
     PAGE HERO
══════════════════════════════════════ -->
<section class="page-hero" style="padding:150px 0 90px;">
  <div class="container position-relative" style="z-index:1;">
    <nav aria-label="breadcrumb" data-aos="fade-down">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Contact Us</li>
      </ol>
    </nav>
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="section-badge" style="background:rgba(0,194,255,0.1);color:var(--accent);">Let's Talk</span>
        <h1 class="mt-2">
          Start Your
          <span style="background:linear-gradient(135deg,#00C2FF,#7B61FF);
            -webkit-background-clip:text;-webkit-text-fill-color:transparent;
            background-clip:text;">Project Today</span>
        </h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.7);font-size:1.05rem;line-height:1.7;max-width:480px;">
          Whether you have a clear brief or just an idea — we'd love to hear from you. Free consultation, honest advice, no pressure.
        </p>
        <div style="display:flex;align-items:center;gap:12px;margin-top:2rem;">
          <div style="display:flex;">
            <?php for($i=0;$i<5;$i++): ?>
            <div style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,0.3);
              background:linear-gradient(135deg,<?= ['#00C2FF,#0A2540','#7B61FF,#1a4a8a','#00C2FF,#7B61FF','#1a4a8a,#00C2FF','#7B61FF,#00C2FF'][$i] ?>);
              margin-left:<?= $i>0?'-10px':'0' ?>;display:flex;align-items:center;justify-content:center;
              font-size:0.8rem;color:#fff;font-weight:700;">
              <?= ['KP','SF','RN','DK','AW'][$i] ?>
            </div>
            <?php endfor; ?>
          </div>
          <div>
            <div style="display:flex;gap:2px;margin-bottom:2px;">
              <?php for($i=0;$i<5;$i++): ?><i class="bi bi-star-fill" style="color:#FFB800;font-size:0.75rem;"></i><?php endfor; ?>
            </div>
            <span style="color:rgba(255,255,255,0.6);font-size:0.8rem;">Trusted by 150+ clients across Sri Lanka</span>
          </div>
        </div>
      </div>
      <!-- Response time badges -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-end" data-aos="fade-left">
        <div style="display:flex;flex-direction:column;gap:14px;max-width:320px;width:100%;">
          <?php
          $promises = [
            ['bi-lightning-charge-fill','#00C2FF','Response within 2 hours','We reply to every enquiry within 2 business hours.'],
            ['bi-shield-check-fill',   '#7B61FF','Free consultation included','No cost, no commitment — just expert advice.'],
            ['bi-lock-fill',           '#22c55e','Your data is safe with us', 'We never share your information with third parties.'],
          ];
          foreach($promises as $pr): ?>
          <div style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);
            border-radius:16px;padding:1.1rem 1.3rem;backdrop-filter:blur(10px);
            display:flex;align-items:flex-start;gap:12px;transition:all 0.3s;"
            onmouseover="this.style.background='rgba(0,194,255,0.1)';this.style.borderColor='rgba(0,194,255,0.3)'"
            onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.borderColor='rgba(255,255,255,0.12)'">
            <div style="width:40px;height:40px;border-radius:11px;flex-shrink:0;
              background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);
              display:flex;align-items:center;justify-content:center;">
              <i class="bi <?= $pr[0] ?>" style="color:<?= $pr[1] ?>;font-size:1rem;"></i>
            </div>
            <div>
              <div style="color:#fff;font-size:0.9rem;font-weight:600;margin-bottom:2px;"><?= $pr[2] ?></div>
              <div style="color:rgba(255,255,255,0.5);font-size:0.8rem;"><?= $pr[3] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     CONTACT INFO CARDS
══════════════════════════════════════ -->
<section style="padding:70px 0 0;background:#fff;">
  <div class="container">
    <div class="row g-4">
      <?php
      $contactCards = [
        ['bi-telephone-fill',     '#00C2FF', 'Call Us Directly',
         '+94 74 344 9693',        'Mon–Fri, 8:30am – 6:00pm',
         'tel:+94743449693'],
        ['bi-envelope-fill',      '#7B61FF', 'Send an Email',
         'info@timeko.online',    'We reply within 2 business hours',
         'mailto:info@timeko.online'],
        ['bi-geo-alt-fill',       '#FF6B9D', 'Visit Our Office',
         '287/1A, Thumbowilla',   'Piliyandala, Sri Lanka',
         'https://maps.google.com'],
        ['bi-whatsapp',           '#22c55e', 'WhatsApp Us',
         '+94 74 344 9693',       'Chat with us instantly',
         'https://wa.me/94743449693'],
      ];
      foreach($contactCards as $i => $cc): ?>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i*100 ?>">
        <a href="<?= $cc[5] ?>" target="<?= $i>1?'_blank':'_self' ?>"
          style="display:block;text-decoration:none;">
          <div style="background:#fff;border:1px solid var(--border);border-radius:20px;
            padding:1.8rem;text-align:center;height:100%;transition:all 0.4s;"
            onmouseover="this.style.transform='translateY(-8px)';this.style.borderColor='<?= $cc[1] ?>40';this.style.boxShadow='0 24px 50px rgba(0,37,64,0.1)'"
            onmouseout="this.style.transform='';this.style.borderColor='var(--border)';this.style.boxShadow=''">
            <div style="width:64px;height:64px;border-radius:18px;margin:0 auto 1.2rem;
              background:<?= $cc[1] ?>15;border:1px solid <?= $cc[1] ?>25;
              display:flex;align-items:center;justify-content:center;font-size:1.6rem;
              transition:all 0.4s;"
              onmouseover="this.style.background='<?= $cc[1] ?>25'"
              onmouseout="this.style.background='<?= $cc[1] ?>15'">
              <i class="bi <?= $cc[0] ?>" style="color:<?= $cc[1] ?>;"></i>
            </div>
            <h6 style="color:var(--primary);font-size:0.9rem;margin-bottom:0.3rem;"><?= $cc[2] ?></h6>
            <p style="color:var(--text);font-weight:600;font-size:0.95rem;margin-bottom:0.2rem;"><?= $cc[3] ?></p>
            <p style="color:var(--muted);font-size:0.8rem;margin:0;"><?= $cc[4] ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     MAIN CONTACT FORM + SIDEBAR
══════════════════════════════════════ -->
<section class="form-section" style="padding:80px 0 100px;">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- ── LEFT: Form ── -->
      <div class="col-lg-7" data-aos="fade-right">
        <div class="form-card">

          <div style="margin-bottom:2rem;">
            <span class="section-badge">Get In Touch</span>
            <h2 class="section-title mt-2">Send Us a <span>Message</span></h2>
            <p style="color:var(--muted);font-size:0.93rem;margin-top:0.6rem;">
              Fill in the form below and our team will get back to you within 2 hours on business days.
            </p>
          </div>

          <!-- Success message -->
          <?php if($formSent): ?>
          <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.25);
            border-radius:16px;padding:1.5rem;margin-bottom:1.5rem;
            display:flex;align-items:flex-start;gap:12px;">
            <div style="width:40px;height:40px;border-radius:50%;background:#22c55e;
              display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem;">✅</div>
            <div>
              <strong style="color:#16a34a;font-size:1rem;">Message Sent Successfully!</strong>
              <p style="color:#15803d;font-size:0.88rem;margin:4px 0 0;">
                Thank you, <?= $name ?>! We've received your enquiry and will respond within 2 business hours.
              </p>
            </div>
          </div>
          <?php elseif($formError): ?>
          <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);
            border-radius:16px;padding:1.2rem 1.5rem;margin-bottom:1.5rem;
            display:flex;align-items:center;gap:10px;">
            <i class="bi bi-exclamation-triangle-fill" style="color:#ef4444;font-size:1.1rem;"></i>
            <span style="color:#dc2626;font-size:0.9rem;">Please fill in all required fields (Name, Email, Message).</span>
          </div>
          <?php endif; ?>

          <form id="contactForm" method="POST" action="contact.php" novalidate>

            <!-- Row 1: Name + Email -->
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label-custom">Full Name <span style="color:#ef4444;">*</span></label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;">
                    <i class="bi bi-person"></i>
                  </span>
                  <input type="text" name="name" required
                    placeholder="Kamal Perera"
                    class="form-control-custom"
                    style="padding-left:2.4rem;"
                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label-custom">Email Address <span style="color:#ef4444;">*</span></label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;">
                    <i class="bi bi-envelope"></i>
                  </span>
                  <input type="email" name="email" required
                    placeholder="you@company.com"
                    class="form-control-custom"
                    style="padding-left:2.4rem;"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
              </div>
            </div>

            <!-- Row 2: Phone + Company -->
            <div class="row g-3 mt-1">
              <div class="col-sm-6">
                <label class="form-label-custom">Phone Number</label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;">
                    <i class="bi bi-telephone"></i>
                  </span>
                  <input type="tel" name="phone"
                    placeholder="+94 7X XXX XXXX"
                    class="form-control-custom"
                    style="padding-left:2.4rem;"
                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label-custom">Company Name</label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;">
                    <i class="bi bi-building"></i>
                  </span>
                  <input type="text" name="company"
                    placeholder="Your Company Ltd"
                    class="form-control-custom"
                    style="padding-left:2.4rem;"
                    value="<?= htmlspecialchars($_POST['company'] ?? '') ?>">
                </div>
              </div>
            </div>

            <!-- Row 3: Service + Budget -->
            <div class="row g-3 mt-1">
              <div class="col-sm-6">
                <label class="form-label-custom">Service Interested In</label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;z-index:1;">
                    <i class="bi bi-grid-3x3-gap"></i>
                  </span>
                  <select name="service" class="form-control-custom" style="padding-left:2.4rem;cursor:pointer;">
                    <option value="">Select a service…</option>
                    <option value="software" <?= ($_POST['service']??'')==='software'?'selected':'' ?>>Software Development</option>
                    <option value="web"      <?= ($_POST['service']??'')==='web'?'selected':'' ?>>Web Development</option>
                    <option value="erp"      <?= ($_POST['service']??'')==='erp'?'selected':'' ?>>ERP Solutions</option>
                    <option value="network"  <?= ($_POST['service']??'')==='network'?'selected':'' ?>>Network & CCTV</option>
                    <option value="design"   <?= ($_POST['service']??'')==='design'?'selected':'' ?>>Graphic Design</option>
                    <option value="social"   <?= ($_POST['service']??'')==='social'?'selected':'' ?>>Social Media Management</option>
                    <option value="consult"  <?= ($_POST['service']??'')==='consult'?'selected':'' ?>>IT Consultancy</option>
                    <option value="infra"    <?= ($_POST['service']??'')==='infra'?'selected':'' ?>>Infrastructure & Security</option>
                    <option value="other"    <?= ($_POST['service']??'')==='other'?'selected':'' ?>>Other / Not Sure</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label-custom">Approximate Budget</label>
                <div style="position:relative;">
                  <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);
                    color:var(--muted);font-size:0.9rem;pointer-events:none;z-index:1;">
                    <i class="bi bi-cash-coin"></i>
                  </span>
                  <select name="budget" class="form-control-custom" style="padding-left:2.4rem;cursor:pointer;">
                    <option value="">Select budget range…</option>
                    <option value="under50k"  <?= ($_POST['budget']??'')==='under50k'?'selected':'' ?>>Under LKR 50,000</option>
                    <option value="50-150k"   <?= ($_POST['budget']??'')==='50-150k'?'selected':'' ?>>LKR 50,000 – 150,000</option>
                    <option value="150-500k"  <?= ($_POST['budget']??'')==='150-500k'?'selected':'' ?>>LKR 150,000 – 500,000</option>
                    <option value="500k-1m"   <?= ($_POST['budget']??'')==='500k-1m'?'selected':'' ?>>LKR 500,000 – 1,000,000</option>
                    <option value="over1m"    <?= ($_POST['budget']??'')==='over1m'?'selected':'' ?>>Over LKR 1,000,000</option>
                    <option value="discuss"   <?= ($_POST['budget']??'')==='discuss'?'selected':'' ?>>Let's discuss</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Row 4: Message -->
            <div class="form-group mt-3">
              <label class="form-label-custom">Your Message <span style="color:#ef4444;">*</span></label>
              <div style="position:relative;">
                <span style="position:absolute;left:14px;top:16px;
                  color:var(--muted);font-size:0.9rem;pointer-events:none;">
                  <i class="bi bi-chat-text"></i>
                </span>
                <textarea name="message" rows="5" required
                  placeholder="Tell us about your project — what you need, your timeline, any specific requirements…"
                  class="form-control-custom"
                  style="padding-left:2.4rem;"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
              </div>
            </div>

            <!-- How did you hear? -->
            <div class="form-group">
              <label class="form-label-custom">How did you hear about us?</label>
              <div style="display:flex;flex-wrap:wrap;gap:8px;">
                <?php
                $sources = ['Google Search','Social Media','Referral','LinkedIn','Walk-in','Other'];
                foreach($sources as $src):
                  $val = strtolower(str_replace(' ','-',$src));
                  $checked = ($_POST['source'] ?? '') === $val;
                ?>
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;
                  background:<?= $checked ? 'rgba(0,194,255,0.1)' : 'var(--light-bg)' ?>;
                  border:1px solid <?= $checked ? 'rgba(0,194,255,0.3)' : 'var(--border)' ?>;
                  border-radius:50px;padding:7px 15px;font-size:0.82rem;
                  color:var(--text);transition:all 0.2s;user-select:none;"
                  onmouseover="this.style.borderColor='rgba(0,194,255,0.3)';this.style.background='rgba(0,194,255,0.08)'"
                  onmouseout="<?= $checked ? '' : "this.style.borderColor='var(--border)';this.style.background='var(--light-bg)'" ?>">
                  <input type="radio" name="source" value="<?= $val ?>"
                    <?= $checked ? 'checked' : '' ?>
                    style="accent-color:var(--accent2);width:14px;height:14px;">
                  <?= $src ?>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Submit -->
            <div style="margin-top:1.5rem;">
              <button type="submit"
                style="width:100%;background:linear-gradient(135deg,#00C2FF,#7B61FF);
                  border:none;color:#fff;padding:1rem 2rem;border-radius:14px;
                  font-weight:700;font-size:1rem;font-family:'DM Sans',sans-serif;
                  cursor:pointer;transition:all 0.3s;
                  box-shadow:0 8px 30px rgba(0,194,255,0.35);
                  display:flex;align-items:center;justify-content:center;gap:10px;"
                onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 16px 40px rgba(0,194,255,0.5)'"
                onmouseout="this.style.transform='';this.style.boxShadow='0 8px 30px rgba(0,194,255,0.35)'">
                <i class="bi bi-send-fill"></i>
                Send Message — It's Free
              </button>
              <p style="text-align:center;color:var(--muted);font-size:0.78rem;margin-top:0.8rem;">
                <i class="bi bi-lock-fill me-1" style="color:#22c55e;"></i>
                Your information is 100% secure. We never spam or share your data.
              </p>
            </div>

          </form>
        </div>
      </div>

      <!-- ── RIGHT: Sidebar ── -->
      <div class="col-lg-5" data-aos="fade-left">

        <!-- Why choose us quick card -->
        <div style="background:var(--gradient);border-radius:24px;padding:2rem;
          margin-bottom:1.5rem;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-30px;right:-30px;width:130px;height:130px;
            border-radius:50%;background:rgba(0,194,255,0.1);"></div>
          <h5 style="color:#fff;font-size:1.1rem;margin-bottom:1.2rem;position:relative;z-index:1;">
            ⚡ Why Work With Timeko?
          </h5>
          <?php
          $whyPoints = [
            ['bi-check-circle-fill','#22c55e','Free consultation — no commitment required'],
            ['bi-check-circle-fill','#22c55e','Detailed proposal within 24–48 hours'],
            ['bi-check-circle-fill','#22c55e','15+ years of proven experience'],
            ['bi-check-circle-fill','#22c55e','Fixed-price or milestone-based contracts'],
            ['bi-check-circle-fill','#22c55e','Post-launch support included'],
            ['bi-check-circle-fill','#22c55e','NDA available on request'],
          ];
          foreach($whyPoints as $wp): ?>
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;position:relative;z-index:1;">
            <i class="bi <?= $wp[0] ?>" style="color:<?= $wp[1] ?>;flex-shrink:0;font-size:0.95rem;"></i>
            <span style="color:rgba(255,255,255,0.85);font-size:0.88rem;"><?= $wp[2] ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Business hours -->
        <div style="background:#fff;border:1px solid var(--border);border-radius:20px;
          padding:1.8rem;margin-bottom:1.5rem;">
          <h6 style="color:var(--primary);font-size:0.95rem;margin-bottom:1.2rem;
            display:flex;align-items:center;gap:8px;">
            <i class="bi bi-clock" style="color:var(--accent);"></i> Business Hours
          </h6>
          <?php
          $hours = [
            ['Monday – Friday',  '8:30 AM – 6:00 PM', true],
            ['Saturday',         '9:00 AM – 1:00 PM', true],
            ['Sunday',           'Closed',             false],
            ['Public Holidays',  'Emergency only',     false],
          ];
          foreach($hours as $h): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;
            padding:8px 0;border-bottom:1px solid rgba(10,37,64,0.05);">
            <span style="font-size:0.87rem;color:var(--text);"><?= $h[0] ?></span>
            <span style="font-size:0.85rem;font-weight:600;
              color:<?= $h[2] ? 'var(--accent2)' : '#ef4444' ?>;">
              <?= $h[1] ?>
            </span>
          </div>
          <?php endforeach; ?>
          <div style="margin-top:1rem;background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);
            border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:8px;">
            <span style="width:8px;height:8px;border-radius:50%;background:#22c55e;
              animation:blink 1.5s ease-in-out infinite;flex-shrink:0;"></span>
            <span style="font-size:0.82rem;color:#16a34a;font-weight:500;">
              We're currently open — reply time ~1 hour
            </span>
          </div>
        </div>

        <!-- Quick contact buttons -->
        <div style="background:#fff;border:1px solid var(--border);border-radius:20px;padding:1.8rem;margin-bottom:1.5rem;">
          <h6 style="color:var(--primary);font-size:0.95rem;margin-bottom:1.2rem;
            display:flex;align-items:center;gap:8px;">
            <i class="bi bi-lightning-charge" style="color:var(--accent);"></i> Quick Connect
          </h6>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="tel:+94743449693"
              style="display:flex;align-items:center;gap:12px;padding:12px 16px;
                border:1px solid var(--border);border-radius:14px;text-decoration:none;
                transition:all 0.3s;background:var(--light-bg);"
              onmouseover="this.style.borderColor='#00C2FF';this.style.background='rgba(0,194,255,0.05)'"
              onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--light-bg)'">
              <div style="width:40px;height:40px;border-radius:12px;background:rgba(0,194,255,0.1);
                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-telephone-fill" style="color:#00C2FF;"></i>
              </div>
              <div>
                <div style="font-size:0.75rem;color:var(--muted);">Call us now</div>
                <div style="font-size:0.92rem;font-weight:600;color:var(--primary);">+94 74 344 9693</div>
              </div>
              <i class="bi bi-arrow-right ms-auto" style="color:var(--muted);font-size:0.9rem;"></i>
            </a>

            <a href="mailto:info@timeko.online"
              style="display:flex;align-items:center;gap:12px;padding:12px 16px;
                border:1px solid var(--border);border-radius:14px;text-decoration:none;
                transition:all 0.3s;background:var(--light-bg);"
              onmouseover="this.style.borderColor='#7B61FF';this.style.background='rgba(123,97,255,0.05)'"
              onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--light-bg)'">
              <div style="width:40px;height:40px;border-radius:12px;background:rgba(123,97,255,0.1);
                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-envelope-fill" style="color:#7B61FF;"></i>
              </div>
              <div>
                <div style="font-size:0.75rem;color:var(--muted);">Email us</div>
                <div style="font-size:0.92rem;font-weight:600;color:var(--primary);">info@timeko.online</div>
              </div>
              <i class="bi bi-arrow-right ms-auto" style="color:var(--muted);font-size:0.9rem;"></i>
            </a>

            <a href="https://wa.me/94743449693" target="_blank"
              style="display:flex;align-items:center;gap:12px;padding:12px 16px;
                border:1px solid var(--border);border-radius:14px;text-decoration:none;
                transition:all 0.3s;background:var(--light-bg);"
              onmouseover="this.style.borderColor='#22c55e';this.style.background='rgba(34,197,94,0.05)'"
              onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--light-bg)'">
              <div style="width:40px;height:40px;border-radius:12px;background:rgba(34,197,94,0.1);
                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-whatsapp" style="color:#22c55e;font-size:1.1rem;"></i>
              </div>
              <div>
                <div style="font-size:0.75rem;color:var(--muted);">WhatsApp chat</div>
                <div style="font-size:0.92rem;font-weight:600;color:var(--primary);">Start a conversation</div>
              </div>
              <i class="bi bi-arrow-right ms-auto" style="color:var(--muted);font-size:0.9rem;"></i>
            </a>
          </div>
        </div>

        <!-- Social links -->
        <div style="background:#fff;border:1px solid var(--border);border-radius:20px;padding:1.8rem;">
          <h6 style="color:var(--primary);font-size:0.95rem;margin-bottom:1.2rem;
            display:flex;align-items:center;gap:8px;">
            <i class="bi bi-share" style="color:var(--accent);"></i> Follow Us
          </h6>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <?php
            $socials = [
              ['bi-facebook',  '#1877F2','Facebook',  'facebook.com/timeko'],
              ['bi-linkedin',  '#0A66C2','LinkedIn',  'linkedin.com/company/timeko'],
              ['bi-instagram', '#E4405F','Instagram', '@timekosolutions'],
              ['bi-twitter-x', '#000000','Twitter/X', '@timekosolutions'],
            ];
            foreach($socials as $s): ?>
            <a href="#" style="display:flex;align-items:center;gap:8px;padding:10px 12px;
              border:1px solid var(--border);border-radius:12px;text-decoration:none;
              transition:all 0.3s;background:var(--light-bg);"
              onmouseover="this.style.borderColor='<?= $s[1] ?>60';this.style.background='<?= $s[1] ?>0d'"
              onmouseout="this.style.borderColor='var(--border)';this.style.background='var(--light-bg)'">
              <i class="bi <?= $s[0] ?>" style="color:<?= $s[1] ?>;font-size:1rem;flex-shrink:0;"></i>
              <div>
                <div style="font-size:0.78rem;font-weight:600;color:var(--primary);"><?= $s[2] ?></div>
                <div style="font-size:0.7rem;color:var(--muted);"><?= $s[3] ?></div>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     GOOGLE MAP EMBED
══════════════════════════════════════ -->
<section style="padding:0 0 100px;background:var(--light-bg);">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-6" data-aos="fade-up" style="padding-top:80px;">
        <span class="section-badge">Find Us</span>
        <h2 class="section-title">Our <span>Office Location</span></h2>
        <p class="section-sub mx-auto mt-3">Visit us at our Piliyandala office — we'd love to meet you in person.</p>
      </div>
    </div>

    <div data-aos="fade-up">
      <div style="border-radius:24px;overflow:hidden;border:1px solid var(--border);
        box-shadow:0 20px 60px rgba(0,37,64,0.08);position:relative;">

        <!-- Map overlay card -->
        <div style="position:absolute;top:1.5rem;left:1.5rem;z-index:10;
          background:#fff;border-radius:16px;padding:1.2rem 1.5rem;
          box-shadow:0 10px 40px rgba(0,37,64,0.15);
          border:1px solid rgba(0,194,255,0.15);min-width:240px;">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:0.8rem;">
            <div style="width:36px;height:36px;border-radius:10px;
              background:linear-gradient(135deg,#00C2FF,#7B61FF);
              display:flex;align-items:center;justify-content:center;">
              <i class="bi bi-geo-alt-fill" style="color:#fff;font-size:0.9rem;"></i>
            </div>
            <div>
              <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:0.9rem;color:var(--primary);">Timeko Solutions</div>
              <div style="font-size:0.73rem;color:var(--muted);">Head Office</div>
            </div>
          </div>
          <p style="font-size:0.82rem;color:var(--muted);margin:0;line-height:1.5;">
            287/1A, Thumbowilla,<br>Piliyandala, Sri Lanka 🇱🇰
          </p>
          <a href="https://maps.google.com/?q=Piliyandala,Sri+Lanka" target="_blank"
            style="display:inline-flex;align-items:center;gap:5px;margin-top:0.8rem;
              font-size:0.8rem;font-weight:600;color:var(--accent2);text-decoration:none;">
            Get Directions <i class="bi bi-arrow-right"></i>
          </a>
        </div>

        <!-- Actual map embed -->
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.2!2d79.9204!3d6.8014!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25b5e0e0e0e0e%3A0x0!2sPiliyandala!5e0!3m2!1sen!2slk!4v1"
          width="100%" height="440" style="border:0;display:block;" allowfullscreen=""
          loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════
     FAQ — CONTACT RELATED
══════════════════════════════════════ -->
<section style="padding:100px 0;background:#fff;">
  <div class="container">
    <div class="row align-items-start g-5">

      <div class="col-lg-4" data-aos="fade-right">
        <span class="section-badge">FAQ</span>
        <h2 class="section-title mt-2">Common <span>Questions</span></h2>
        <p style="color:var(--muted);line-height:1.8;margin-top:1rem;font-size:0.93rem;">
          Still have questions? We're always happy to chat — give us a call or send a WhatsApp message.
        </p>
        <a href="https://wa.me/94743449693" target="_blank" class="btn-primary-custom mt-3"
          style="display:inline-flex;align-items:center;gap:8px;">
          <i class="bi bi-whatsapp"></i> Chat on WhatsApp
        </a>
      </div>

      <div class="col-lg-8" data-aos="fade-left">
        <div class="accordion" id="contactFaq">
          <?php
          $faqs = [
            ['How quickly will you respond to my enquiry?',
             'We reply to all website enquiries within 2 business hours Monday–Friday, and within 4 hours on Saturdays. For urgent matters, calling or WhatsApp is fastest.'],
            ['Do I need a big budget to work with Timeko?',
             'Not at all. We work with startups, SMEs, and large enterprises alike. We have flexible packages starting from small business websites to enterprise ERP systems. Tell us your budget and we\'ll propose what\'s possible within it.'],
            ['Can we meet in person before committing?',
             'Absolutely — we welcome face-to-face meetings at our Piliyandala office or at your premises. We also do video calls via Google Meet or Zoom for remote clients.'],
            ['What happens after I submit this form?',
             'Our team reviews your enquiry and one of our consultants contacts you within 2 hours to schedule a free consultation call. From there, we\'ll put together a detailed proposal at no cost.'],
            ['Do you sign NDAs?',
             'Yes — we\'re happy to sign a Non-Disclosure Agreement before any sensitive discussions. Just let us know when you get in touch and we\'ll have it ready.'],
            ['Do you work with clients outside Colombo?',
             'Yes — we serve clients island-wide across Sri Lanka, and also work with international clients remotely. Distance is no barrier to quality delivery.'],
          ];
          foreach($faqs as $i => $faq): ?>
          <div class="accordion-item" style="border:1px solid var(--border);border-radius:14px;
            margin-bottom:10px;overflow:hidden;background:#fff;">
            <h2 class="accordion-header">
              <button class="accordion-button <?= $i>0?'collapsed':'' ?>"
                type="button" data-bs-toggle="collapse"
                data-bs-target="#cfaq<?= $i ?>"
                style="font-family:'Syne',sans-serif;font-size:0.92rem;font-weight:600;
                  color:var(--primary);background:#fff;box-shadow:none;padding:1.1rem 1.4rem;">
                <?= $faq[0] ?>
              </button>
            </h2>
            <div id="cfaq<?= $i ?>" class="accordion-collapse collapse <?= $i===0?'show':'' ?>"
              data-bs-parent="#contactFaq">
              <div class="accordion-body" style="color:var(--muted);font-size:0.9rem;
                line-height:1.7;padding:0 1.4rem 1.4rem;">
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
     FINAL CTA STRIP
══════════════════════════════════════ -->
<section class="cta-section">
  <div class="container position-relative" style="z-index:1;">
    <div data-aos="fade-up">
      <h2>Don't Wait — Let's Build<br>Something Great Together</h2>
      <p>Every successful project starts with a single conversation. Reach out today.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="tel:+94743449693" class="btn-cta-white">
          <i class="bi bi-telephone-fill"></i> Call +94 74 344 9693
        </a>
        <a href="https://wa.me/94743449693" target="_blank"
          class="btn-outline-custom" style="border-color:rgba(255,255,255,0.4);color:#fff;">
          <i class="bi bi-whatsapp"></i> WhatsApp Us
        </a>
      </div>
      <div style="display:flex;justify-content:center;gap:2.5rem;margin-top:2rem;flex-wrap:wrap;">
        <?php foreach(['✅ No Spam','⚡ 2hr Response','🔒 Confidential','🆓 Free Consultation'] as $b): ?>
        <span style="color:rgba(255,255,255,0.65);font-size:0.85rem;"><?= $b ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>