<?php /* Pipeworx Plumbing — Membership Plans */ ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="initial-scale=1">
<meta name="description" content="Protect your home year-round with a Pipeworx Plumbing membership plan. Choose from Essential, Premium, or Elite coverage — priority scheduling, discounts, and peace of mind.">
<meta property="og:title" content="Membership Plans | Pipeworx Plumbing">
<meta property="og:description" content="Protect your home year-round with a Pipeworx Plumbing membership plan.">
<meta property="og:image" content="https://mypipeworx.com/assets/Social-Share.jpg">
<meta property="og:site_name" content="Pipeworx Plumbing Inc.">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://mypipeworx.com/membership/index.php">
<title>Membership Plans | Pipeworx Plumbing</title>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-5GQDCNGW');</script>
<!-- End Google Tag Manager -->

<!-- Site assets (same as every other page) -->
<link rel="stylesheet" href="/css/styles.css" type="text/css">
<link rel="stylesheet" href="/css/fontawesome-all.min.css" type="text/css">

<style>
/* ════════════════════════════════════════════════════════════════════════════
   MEMBERSHIP PAGE — scoped styles
   All colours pulled from the existing Pipeworx palette:
     Primary blue   #1b7ecf  (bright header blue)
     Dark blue      #0a4272  (nav / membership btn)
     Darkest blue   #072f55  (footer, hover)
     Light blue bg  #e8f3fb
     Accent cyan    #40b4e5  (wave accents on mainstage)
     Text dark      #333333
     Text mid       #555555
════════════════════════════════════════════════════════════════════════════ */

/* ── Header utility bar addition ──────────────────────────────────────── */
.pw-membership-btn {
  display: inline-flex;
  align-items: center;
  background-color: #0a4272;
  color: #fff !important;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  padding: 7px 16px;
  border-radius: 3px;
  text-decoration: none !important;
  margin-left: 6px;
  transition: background-color 0.18s ease;
  white-space: nowrap;
}
.pw-membership-btn:hover { background-color: #072f55; color: #fff !important; }

/* ── Page hero banner ─────────────────────────────────────────────────── */
.mem-hero {
  background: linear-gradient(135deg, #072f55 0%, #0a4272 50%, #1b7ecf 100%);
  color: #fff;
  text-align: center;
  padding: 60px 20px 50px;
}
.mem-hero h1 {
  font-size: clamp(26px, 4vw, 44px);
  font-weight: 800;
  margin: 0 0 12px;
  letter-spacing: -0.3px;
}
.mem-hero p {
  font-size: clamp(15px, 2vw, 18px);
  max-width: 640px;
  margin: 0 auto;
  opacity: 0.9;
  line-height: 1.6;
}

/* ── Plans grid ───────────────────────────────────────────────────────── */
.mem-plans-section {
  background: #f4f8fc;
  padding: 56px 20px 70px;
}
.mem-plans-section > .mem-inner {
  max-width: 1120px;
  margin: 0 auto;
}
.mem-plans-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 28px;
  margin-top: 36px;
}

/* ── Individual plan card ─────────────────────────────────────────────── */
.mem-card {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 18px rgba(10,66,114,0.10);
  display: flex;
  flex-direction: column;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.mem-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 32px rgba(10,66,114,0.16);
}

/* Card header stripe */
.mem-card-header {
  background: #1b7ecf;
  color: #fff;
  padding: 26px 24px 20px;
  text-align: center;
}
.mem-card.elite .mem-card-header { background: #072f55; }
.mem-card.premium .mem-card-header { background: #0a4272; }
.mem-card.essential .mem-card-header { background: #1b7ecf; }

.mem-card-header h2 {
  font-size: 22px;
  font-weight: 800;
  margin: 0 0 6px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.mem-card-header .mem-badge {
  display: inline-block;
  background: rgba(255,255,255,0.18);
  border-radius: 20px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  padding: 3px 10px;
  margin-bottom: 14px;
}
.mem-price-annual {
  font-size: 36px;
  font-weight: 900;
  line-height: 1;
}
.mem-price-annual span { font-size: 18px; font-weight: 600; }
.mem-price-monthly {
  font-size: 13px;
  opacity: 0.85;
  margin-top: 5px;
}

/* Card body */
.mem-card-body {
  padding: 24px 24px 28px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.mem-section-label {
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #1b7ecf;
  border-bottom: 2px solid #e0edf8;
  padding-bottom: 5px;
  margin: 0 0 12px;
}
.mem-card.premium .mem-section-label { color: #0a4272; }
.mem-card.elite .mem-section-label { color: #072f55; }

.mem-card-body ul {
  list-style: none;
  padding: 0;
  margin: 0 0 20px;
}
.mem-card-body ul li {
  font-size: 14px;
  color: #444;
  line-height: 1.55;
  padding: 5px 0 5px 22px;
  position: relative;
  border-bottom: 1px solid #f0f4f8;
}
.mem-card-body ul li:last-child { border-bottom: none; }
.mem-card-body ul li::before {
  content: "✓";
  position: absolute;
  left: 0;
  color: #1b7ecf;
  font-weight: 800;
  font-size: 13px;
  top: 6px;
}
.mem-card.premium .mem-card-body ul li::before { color: #0a4272; }
.mem-card.elite .mem-card-body ul li::before { color: #072f55; }

.mem-note {
  font-size: 12px;
  color: #777;
  font-style: italic;
  margin: -8px 0 16px;
  padding-left: 0;
  line-height: 1.5;
}

/* CTA button inside card */
.mem-cta {
  display: block;
  text-align: center;
  background: #1b7ecf;
  color: #fff !important;
  font-weight: 700;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 20px;
  border-radius: 4px;
  text-decoration: none !important;
  margin-top: auto;
  transition: background 0.18s ease;
}
.mem-cta:hover { background: #0a4272; color: #fff !important; }
.mem-card.premium .mem-cta { background: #0a4272; }
.mem-card.premium .mem-cta:hover { background: #072f55; }
.mem-card.elite .mem-cta { background: #072f55; }
.mem-card.elite .mem-cta:hover { background: #041e37; }

/* ── Popular badge for Elite ─────────────────────────────────────────── */
.mem-card.elite { position: relative; }
.mem-popular-tag {
  position: absolute;
  top: 14px;
  right: -30px;
  background: #40b4e5;
  color: #fff;
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.7px;
  padding: 4px 36px;
  transform: rotate(45deg);
  transform-origin: center;
  width: 130px;
  text-align: center;
}

/* ── Intro copy ───────────────────────────────────────────────────────── */
.mem-intro {
  text-align: center;
  max-width: 760px;
  margin: 0 auto;
}
.mem-intro h2 {
  font-size: clamp(20px, 3vw, 30px);
  color: #072f55;
  font-weight: 800;
  margin: 0 0 10px;
}
.mem-intro p {
  color: #555;
  font-size: 15px;
  line-height: 1.7;
  margin: 0;
}

/* ── Bottom CTA band ─────────────────────────────────────────────────── */
.mem-cta-band {
  background: linear-gradient(135deg, #1b7ecf 0%, #072f55 100%);
  color: #fff;
  text-align: center;
  padding: 48px 20px;
}
.mem-cta-band h2 {
  font-size: clamp(20px, 3vw, 32px);
  font-weight: 800;
  margin: 0 0 10px;
}
.mem-cta-band p { font-size: 16px; opacity: 0.9; margin: 0 0 22px; }
.mem-cta-band a.btn-phone {
  display: inline-block;
  background: #fff;
  color: #0a4272 !important;
  font-weight: 800;
  font-size: 18px;
  padding: 13px 30px;
  border-radius: 4px;
  text-decoration: none !important;
  transition: background 0.15s ease;
}
.mem-cta-band a.btn-phone:hover { background: #e8f3fb; }

/* ── Responsive ──────────────────────────────────────────────────────── */
@media (max-width: 680px) {
  .mem-plans-grid { grid-template-columns: 1fr; }
  .mem-popular-tag { display: none; }
}
</style>
</head>
<body class="interior-page membership-page">

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5GQDCNGW"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<?php
/*
 * ═══════════════════════════════════════════════════════════════════════════
 *  HEADER — loaded from site include (same header as every other page)
 *  The header file is whatever your CMS uses; adjust the path as needed.
 *  Common paths on this type of CMS:
 *    includes/header.php
 *    _includes/header.php
 *    parts/header.php
 * ═══════════════════════════════════════════════════════════════════════════
 */
$headerFile = dirname(__DIR__) . '/includes/header.php';
if (file_exists($headerFile)) {
    include $headerFile;
} else {
    // Fallback standalone header that matches the live site visually
    // (used if the include path is different on your server)
?>
<!-- ═══════════════ FALLBACK HEADER (matches live site) ═════════════════ -->
<header id="site-header" style="background:#fff;border-bottom:1px solid #dde8f0;position:sticky;top:0;z-index:9000;">
  <!-- Utility bar -->
  <div style="background:#072f55;padding:6px 20px;display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
    <span style="color:#cde4f5;font-size:13px;font-weight:600;">
      <strong style="color:#fff;">Call Our Team Today!</strong>
      <a href="tel:9197751019" style="color:#40b4e5;margin-left:8px;font-weight:700;text-decoration:none;">919-775-1019</a>
    </span>
    <a href="https://mypipeworx.com/financing/" style="display:inline-block;background:#1b7ecf;color:#fff;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.5px;padding:7px 16px;border-radius:3px;text-decoration:none;">Financing</a>
    <a href="/membership/index.php" class="pw-membership-btn" title="View Membership Plans">Membership</a>
  </div>
  <!-- Logo / Nav bar -->
  <div style="max-width:1200px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <a href="https://mypipeworx.com/index.php">
      <img src="https://mypipeworx.com/images/logos/Logo.png" alt="Pipeworx Plumbing" style="height:54px;width:auto;">
    </a>
    <nav style="display:flex;flex-wrap:wrap;gap:4px;align-items:center;">
      <a href="https://mypipeworx.com/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">Home</a>
      <a href="https://mypipeworx.com/about/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">About</a>
      <a href="https://mypipeworx.com/plumbing-services/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">Plumbing Services</a>
      <a href="https://mypipeworx.com/commercial-plumbing/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">Commercial Plumbing</a>
      <a href="https://mypipeworx.com/reviews/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">Reviews</a>
      <a href="https://mypipeworx.com/contact-us/" style="color:#072f55;font-weight:600;font-size:14px;text-decoration:none;padding:6px 10px;">Contact Us</a>
    </nav>
  </div>
</header>
<?php } ?>

<!-- ══════════════════════════════════════════════════════════════════════
     PAGE HERO
══════════════════════════════════════════════════════════════════════ -->
<section class="mem-hero">
  <h1>Pipeworx Membership Plans</h1>
  <p>Peace of mind for your home's plumbing — all year long. Choose the plan that fits your household and budget.</p>
</section>

<!-- ══════════════════════════════════════════════════════════════════════
     PLANS
══════════════════════════════════════════════════════════════════════ -->
<section class="mem-plans-section">
  <div class="mem-inner">

    <div class="mem-intro">
      <h2>Choose Your Coverage Level</h2>
      <p>Every Pipeworx membership includes scheduled professional inspections, priority scheduling, and exclusive discounts — because catching a small problem early is always better than a big repair later.</p>
    </div>

    <div class="mem-plans-grid">

      <!-- ── ESSENTIAL ───────────────────────────────────────────── -->
      <div class="mem-card essential">
        <div class="mem-card-header">
          <div class="mem-badge">Essential</div>
          <h2>Pipeworx Essential</h2>
          <div class="mem-price-annual"><span>$</span>199 <span style="font-size:16px;opacity:.8;">/ year</span></div>
          <div class="mem-price-monthly">or $16.58 / month</div>
        </div>

        <div class="mem-card-body">

          <div class="mem-section-label">Included Inspections</div>
          <p class="mem-note">1 inspection per year — schedule by calling our office.</p>
          <ul>
            <li>Comprehensive plumbing system check (fixtures, pipes, drains)</li>
            <li>Leak detection and inspection</li>
            <li>Water pressure and flow evaluation</li>
          </ul>

          <div class="mem-section-label">Additional Benefits</div>
          <ul>
            <li>10% discount on all parts &amp; labor beyond plan coverage (up to $250)</li>
            <li>Priority scheduling within 24 hours <em style="font-size:12px;color:#777;">(subject to availability)</em></li>
          </ul>

          <a href="https://mypipeworx.com/contact-us/" class="mem-cta">Get Started</a>
        </div>
      </div>

      <!-- ── PREMIUM ────────────────────────────────────────────── -->
      <div class="mem-card premium">
        <div class="mem-card-header">
          <div class="mem-badge">Premium</div>
          <h2>Pipeworx Premium</h2>
          <div class="mem-price-annual"><span>$</span>349 <span style="font-size:16px;opacity:.8;">/ year</span></div>
          <div class="mem-price-monthly">or $29.08 / month</div>
        </div>

        <div class="mem-card-body">

          <div class="mem-section-label">Included Inspections</div>
          <p class="mem-note">2 inspections per year — schedule by calling our office.</p>
          <ul>
            <li>Comprehensive plumbing system check (fixtures, pipes, drains)</li>
            <li>Leak detection and inspection</li>
            <li>Water pressure and flow evaluation</li>
          </ul>

          <div class="mem-section-label">Additional Benefits</div>
          <ul>
            <li>10% discount on all parts &amp; labor beyond plan coverage (up to $250)</li>
            <li>Emergency after-hours service — pro-rated at $150 before 8 pm / $250 after 8 pm</li>
            <li>Priority scheduling within 24 hrs when possible <em style="font-size:12px;color:#aac;">(subject to availability)</em></li>
          </ul>

          <a href="https://mypipeworx.com/contact-us/" class="mem-cta">Get Started</a>
        </div>
      </div>

      <!-- ── ELITE ──────────────────────────────────────────────── -->
      <div class="mem-card elite">
        <div class="mem-popular-tag">Best Value</div>
        <div class="mem-card-header">
          <div class="mem-badge">Elite</div>
          <h2>Pipeworx Elite</h2>
          <div class="mem-price-annual"><span>$</span>499 <span style="font-size:16px;opacity:.8;">/ year</span></div>
          <div class="mem-price-monthly">or $41.58 / month</div>
        </div>

        <div class="mem-card-body">

          <div class="mem-section-label">Included Inspections</div>
          <p class="mem-note">2 inspections per year — schedule by calling our office.</p>
          <ul>
            <li>Comprehensive plumbing system check (fixtures, pipes, drains)</li>
            <li>Leak detection and inspection</li>
            <li>Water pressure and flow evaluation</li>
            <li>Water heater inspection &amp; flush <em style="font-size:12px;color:#9ab;">(one tankless or tank unit)</em></li>
          </ul>

          <div class="mem-section-label">Additional Benefits</div>
          <ul>
            <li>15% discount on all parts &amp; labor beyond plan coverage (up to $250)</li>
            <li>Emergency after-hours service <strong>FREE</strong> before 8 pm</li>
            <li>After 8 pm emergency service at a pro-rated cost of $250</li>
            <li>Priority scheduling with same-day response when possible</li>
          </ul>

          <a href="https://mypipeworx.com/contact-us/" class="mem-cta">Get Started</a>
        </div>
      </div>

    </div><!-- /.mem-plans-grid -->
  </div><!-- /.mem-inner -->
</section>

<!-- ══════════════════════════════════════════════════════════════════════
     BOTTOM CTA BAND
══════════════════════════════════════════════════════════════════════ -->
<section class="mem-cta-band">
  <h2>Ready to Join? Give Us a Call.</h2>
  <p>Our team is happy to walk you through the plans and help you pick the right fit for your home.</p>
  <a href="tel:9197751019" class="btn-phone">📞 919-775-1019</a>
</section>

<?php
/*
 * FOOTER — loaded from site include (same as every other page).
 * Adjust the path if needed.
 */
$footerFile = dirname(__DIR__) . '/includes/footer.php';
if (file_exists($footerFile)) {
    include $footerFile;
} else {
    // Fallback standalone footer
?>
<!-- ═════════════════ FALLBACK FOOTER ══════════════════════════════════ -->
<footer style="background:#072f55;color:#cde4f5;padding:40px 20px 24px;">
  <div style="max-width:1100px;margin:0 auto;display:flex;flex-wrap:wrap;gap:30px;justify-content:space-between;">
    <div>
      <img src="https://mypipeworx.com/images/logos/Logo2.png" alt="Pipeworx Plumbing" style="height:50px;margin-bottom:12px;display:block;">
      <p style="margin:0;font-size:14px;line-height:1.7;">
        104 McNeill Rd<br>Sanford, NC 27330<br>
        <a href="tel:919-775-1019" style="color:#40b4e5;font-weight:700;text-decoration:none;">919-775-1019</a>
      </p>
    </div>
    <div>
      <strong style="display:block;margin-bottom:10px;color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.7px;">Quick Links</strong>
      <ul style="list-style:none;padding:0;margin:0;font-size:14px;line-height:2;">
        <li><a href="https://mypipeworx.com/index.php" style="color:#cde4f5;text-decoration:none;">Home</a></li>
        <li><a href="https://mypipeworx.com/membership/index.php" style="color:#40b4e5;text-decoration:none;font-weight:600;">Membership Plans</a></li>
        <li><a href="https://mypipeworx.com/our-service-areas/" style="color:#cde4f5;text-decoration:none;">Our Service Areas</a></li>
        <li><a href="https://mypipeworx.com/contact-us/" style="color:#cde4f5;text-decoration:none;">Contact Us</a></li>
        <li><a href="https://mypipeworx.com/privacy-policy/" style="color:#cde4f5;text-decoration:none;">Privacy Policy</a></li>
      </ul>
    </div>
    <div>
      <strong style="display:block;margin-bottom:10px;color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.7px;">Follow Us</strong>
      <a href="https://www.facebook.com/PipeworxPlumbing/" style="color:#40b4e5;text-decoration:none;font-size:14px;display:block;margin-bottom:6px;">Facebook</a>
      <a href="https://www.yelp.com/biz/pipeworx-plumbing-sanford" style="color:#40b4e5;text-decoration:none;font-size:14px;">Yelp</a>
    </div>
  </div>
  <div style="text-align:center;margin-top:28px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.1);font-size:12px;color:#7eaac8;">
    License #31056 &nbsp;|&nbsp; &copy; <?php echo date('Y'); ?> All Rights Reserved.
  </div>
</footer>
<?php } ?>

<!-- Google Tag Manager (second instance per existing site) -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-N5Z8STWX');</script>

</body>
</html>
