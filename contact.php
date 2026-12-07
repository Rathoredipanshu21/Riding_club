<?php
require_once 'config/db.php';

$success_msg = "";
$error_msg   = "";

// Handle Contact Form Submission & Insert into Database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_enquiry') {
    $full_name  = trim($_POST['full_name'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $subject    = trim($_POST['subject'] ?? '');
    $message    = trim($_POST['message'] ?? '');

    if ($full_name === '' || $contact_no === '' || $email === '' || $subject === '' || $message === '') {
        $error_msg = "Please fill in all required fields before submitting your enquiry.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_enquiries (full_name, contact_no, email, subject, message, status) VALUES (?, ?, ?, ?, ?, 'NEW')");
        if ($stmt) {
            $stmt->bind_param("sssss", $full_name, $contact_no, $email, $subject, $message);
            if ($stmt->execute()) {
                $success_msg = "Thank you, " . htmlspecialchars($full_name) . "! Your enquiry has been received. Our Milestone Riding Club team will get back to you shortly.";
            } else {
                $error_msg = "Failed to save your message. Please try again later.";
            }
            $stmt->close();
        } else {
            $error_msg = "Database error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us | Milestone Riding Club</title>
  <link rel="icon" type="image/png" href="Assets/logo.png" />

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <!-- AOS (Animate On Scroll) CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

  <style>
    :root {
      --bg-jet-black: #0a0a0a;
      --bg-slate-charcoal: #161616;
      --bg-graphite: #222222;
      --re-red: #d31e24;
      --re-gold: #cfa334;
      --pure-white: #ffffff;
      --silver-grey: #b8b8b8;
      --active-green: #22c55e;
      --border-dark: rgba(255, 255, 255, 0.09);
      --border-gold: rgba(207, 163, 52, 0.45);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-style: normal !important;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      width: 100%;
      max-width: 100%;
      background-color: var(--bg-jet-black);
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
    }

    .contact-page-wrapper {
      width: 100%;
      max-width: 100%;
      overflow-x: clip;
    }

    .container-wrap {
      width: 100%;
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* ================= SHARED SECTION HEADERS ================= */
    .section-kicker {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 2.8px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 12px;
    }

    .section-kicker::before {
      content: "";
      width: 28px;
      height: 2px;
      background: var(--re-red);
      display: inline-block;
    }

    .section-title {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(28px, 4vw, 46px);
      font-weight: 900;
      line-height: 1.08;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 14px;
    }

    .section-title span.gold {
      color: var(--re-gold);
    }

    .section-title span.red {
      color: var(--re-red);
    }

    /* ================= 1. HERO SECTION (80VH DESKTOP / 60VH PHONE) ================= */
    .contact-hero-section {
      position: relative;
      width: 100%;
      height: 80vh;
      min-height: 440px;
      max-height: 80vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background-color: var(--bg-jet-black);
      background-image: linear-gradient(
          95deg,
          rgba(10, 10, 10, 0.94) 0%,
          rgba(10, 10, 10, 0.78) 54%,
          rgba(10, 10, 10, 0.44) 100%
        ),
        url('Assets/about.png');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      border-bottom: 2px solid var(--border-gold);
    }

    .contact-hero-section::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 80% 30%, rgba(207, 163, 52, 0.14), transparent 55%);
      pointer-events: none;
    }

    .hero-inner {
      position: relative;
      z-index: 3;
      width: 100%;
    }

    .hero-content-box {
      max-width: 700px;
    }

    .breadcrumb-strip {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 6px 14px;
      background: rgba(22, 22, 22, 0.9);
      border: 1px solid var(--border-gold);
      border-left: 3px solid var(--re-red);
      border-radius: 2px;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 18px;
    }

    .breadcrumb-strip a {
      color: var(--pure-white);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .breadcrumb-strip a:hover {
      color: var(--re-gold);
    }

    .contact-hero-title {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(32px, 5vw, 62px);
      font-weight: 900;
      line-height: 1.05;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 16px;
    }

    .contact-hero-title span {
      color: var(--re-gold);
    }

    .contact-hero-desc {
      font-size: clamp(14px, 1.15vw, 17px);
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 26px;
      max-width: 600px;
    }

    .hero-cta-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
    }

    .btn-gold {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 13px 26px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 1.1px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid var(--re-gold);
      transition: all 0.25s ease;
    }

    .btn-gold:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .btn-outline-gold {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 13px 24px;
      background: rgba(22, 22, 22, 0.85);
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1.1px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid var(--border-gold);
      transition: all 0.25s ease;
    }

    .btn-outline-gold:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
    }

    /* ================= 2. CONTACT INFO CARDS + ENQUIRY FORM ================= */
    .contact-main-section {
      padding: 90px 0;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 12% 20%, rgba(207, 163, 52, 0.06), transparent 42%),
                        radial-gradient(circle at 88% 80%, rgba(211, 30, 36, 0.06), transparent 42%);
      border-bottom: 1px solid var(--border-dark);
    }

    .contact-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      gap: 44px;
      align-items: start;
    }

    /* Left Contact Cards */
    .info-cards-stack {
      display: flex;
      flex-direction: column;
      gap: 18px;
      margin-top: 24px;
    }

    .contact-info-card {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 22px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-left: 4px solid var(--re-gold);
      border-radius: 2px;
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .contact-info-card:hover {
      transform: translateX(4px);
      border-color: var(--border-gold);
    }

    .info-icon-box {
      width: 48px;
      height: 48px;
      flex-shrink: 0;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--re-gold);
      font-size: 18px;
    }

    .info-card-body span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 1.6px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 4px;
    }

    .info-card-body h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 18px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 5px;
    }

    .info-card-body p,
    .info-card-body a {
      font-size: 14px;
      line-height: 1.6;
      color: var(--silver-grey);
      text-decoration: none;
      transition: color 0.2s ease;
      word-break: break-word;
    }

    .info-card-body a:hover {
      color: var(--re-gold);
    }

    /* Social Bar inside Left Column */
    .contact-social-strip {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 22px;
      padding-top: 20px;
      border-top: 1px solid var(--border-dark);
    }

    .c-social-btn {
      width: 40px;
      height: 40px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--pure-white);
      font-size: 15px;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .c-social-btn:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
      transform: translateY(-2px);
    }

    /* Right Contact Form Box */
    .enquiry-form-card {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      border-radius: 2px;
      padding: 36px 34px;
      box-shadow: 0 22px 48px rgba(0, 0, 0, 0.85);
    }

    .enquiry-form-card h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 26px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--pure-white);
      margin-bottom: 8px;
    }

    .enquiry-form-card h3 span {
      color: var(--re-gold);
    }

    .enquiry-form-card p.form-intro {
      font-size: 14px;
      line-height: 1.6;
      color: var(--silver-grey);
      margin-bottom: 24px;
    }

    /* Alert Messages */
    .form-alert {
      padding: 14px 16px;
      border-radius: 2px;
      margin-bottom: 22px;
      font-size: 13.5px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-alert.success {
      background: rgba(34, 197, 94, 0.14);
      border: 1px solid var(--active-green);
      color: #86efac;
    }

    .form-alert.error {
      background: rgba(211, 30, 36, 0.15);
      border: 1px solid var(--re-red);
      color: #ff8a8e;
    }

    .form-row-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 0.9px;
      text-transform: uppercase;
      color: var(--silver-grey);
      margin-bottom: 7px;
    }

    .form-group label span.req {
      color: var(--re-red);
    }

    .input-icon-wrap {
      position: relative;
    }

    .input-icon-wrap i {
      position: absolute;
      left: 14px;
      top: 15px;
      color: var(--re-gold);
      font-size: 14px;
      pointer-events: none;
    }

    .form-control {
      width: 100%;
      padding: 12px 14px 12px 40px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-dark);
      border-radius: 2px;
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      outline: none;
      transition: border-color 0.25s ease;
    }

    .form-control:focus {
      border-color: var(--re-gold);
    }

    select.form-control {
      cursor: pointer;
    }

    textarea.form-control {
      min-height: 115px;
      resize: vertical;
    }

    .btn-submit-enquiry {
      width: 100%;
      padding: 14px 26px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 15px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      border: 1px solid var(--re-gold);
      border-radius: 2px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s ease;
    }

    .btn-submit-enquiry:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    /* ================= 3. EXACT GOOGLE MAPS LOCATION SECTION ================= */
    .map-location-section {
      padding: 85px 0 95px;
      background-color: var(--bg-slate-charcoal);
    }

    .map-header-row {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 32px;
    }

    .map-frame-wrapper {
      position: relative;
      width: 100%;
      height: 440px;
      border-radius: 2px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      box-shadow: 0 22px 48px rgba(0, 0, 0, 0.85);
      background: var(--bg-jet-black);
    }

    .map-frame-wrapper iframe {
      width: 100%;
      height: 100%;
      border: 0;
      display: block;
      filter: contrast(1.04);
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1024px) {
      .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
      }
    }

    /* STRICT 60VH HERO ON PHONE SCREENS */
    @media (max-width: 768px) {
      .contact-hero-section {
        height: 60vh;
        min-height: 360px;
        max-height: 60vh;
        background-image: linear-gradient(
            180deg,
            rgba(10, 10, 10, 0.78) 0%,
            rgba(10, 10, 10, 0.88) 65%,
            rgba(10, 10, 10, 0.96) 100%
          ),
          url('Assets/bg4.png');
      }

      .container-wrap {
        padding: 0 18px;
      }

      .contact-hero-desc {
        font-size: 14px;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }

      .btn-gold,
      .btn-outline-gold {
        padding: 11px 18px;
        font-size: 13px;
      }

      .contact-main-section,
      .map-location-section {
        padding: 60px 0;
      }

      .enquiry-form-card {
        padding: 26px 20px;
      }

      .map-frame-wrapper {
        height: 340px;
      }
    }

    @media (max-width: 580px) {
      .form-row-2 {
        grid-template-columns: 1fr;
        gap: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Top Sticky Navbar -->
  <?php include 'navbar.php'; ?>

  <main class="contact-page-wrapper">

    <!-- ================= 1. CONTACT HERO SECTION (80VH DESKTOP / 60VH PHONE) ================= -->
    <section class="contact-hero-section" aria-label="Contact Milestone Riding Club Hero">
      <div class="container-wrap hero-inner">
        <div class="hero-content-box" data-aos="fade-right" data-aos-duration="850">
          <div class="breadcrumb-strip">
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <span>/</span>
            <span>Contact Us</span>
          </div>

          <h1 class="contact-hero-title">
            CONNECT WITH <span>MILESTONE</span> RIDING CLUB
          </h1>

          <p class="contact-hero-desc">
            Have questions about upcoming Sunday rides, road safety drives, charity collaborations, or brand sponsorships? Reach out to our Arambagh, Bankura, and Durgapur chapters directly.
          </p>

          <div class="hero-cta-row">
            <a href="#contact-enquiry-form" class="btn-gold">
              <i class="fa-solid fa-paper-plane"></i>
              <span>Send An Enquiry</span>
            </a>
            <a href="tel:+917890961761" class="btn-outline-gold">
              <i class="fa-solid fa-phone"></i>
              <span>+91 7890961761</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 2. CONTACT INFORMATION & DATABASE ENQUIRY FORM ================= -->
    <section class="contact-main-section" id="contact-enquiry-form">
      <div class="container-wrap">
        <div class="contact-grid">

          <!-- Left Column: Official Contact Information -->
          <div data-aos="fade-right" data-aos-duration="850">
            <span class="section-kicker">Reach Our Chapters</span>
            <h2 class="section-title">
              OFFICIAL <span class="gold">CONTACT</span> DETAILS
            </h2>
            <p style="font-size: 14.5px; line-height: 1.65; color: var(--silver-grey);">
              Connect with Milestone Riding Club for rider membership, road safety awareness workshops, humanitarian relief support, or moto-vlogger brand campaigns.
            </p>

            <div class="info-cards-stack">
              <div class="contact-info-card">
                <div class="info-icon-box"><i class="fa-solid fa-location-dot"></i></div>
                <div class="info-card-body">
                  <span>Registered Headquarters</span>
                  <h3>Arambagh, Hooghly</h3>
                  <p>Arambagh Ward No. 10, PS Arambagh, Dist. Hooghly, Pin – 712601 (Active Chapters: Arambagh, Bankura, Durgapur)</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="info-icon-box"><i class="fa-solid fa-phone-volume"></i></div>
                <div class="info-card-body">
                  <span>Direct Helpline &amp; WhatsApp</span>
                  <h3><a href="tel:+917890961761">+91 7890961761</a></h3>
                  <p>Available for ride coordination, SOS support &amp; event queries</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="info-icon-box"><i class="fa-solid fa-envelope"></i></div>
                <div class="info-card-body">
                  <span>Official Email Address</span>
                  <h3><a href="mailto:Milestoneclub296@gmail.com">Milestoneclub296@gmail.com</a></h3>
                  <p>Send sponsorship proposals, media invites &amp; club enquiries</p>
                </div>
              </div>
            </div>

            <!-- Social & Map Quick Links -->
            <div class="contact-social-strip">
              <a href="https://www.facebook.com/share/1fC1dXSkVL/" target="_blank" rel="noopener noreferrer" class="c-social-btn" title="Facebook Page" aria-label="Facebook Page">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="https://www.facebook.com/share/g/1FXEdnTDYR/" target="_blank" rel="noopener noreferrer" class="c-social-btn" title="Facebook Group" aria-label="Facebook Group">
                <i class="fa-solid fa-users"></i>
              </a>
              <a href="https://www.instagram.com/bengal_riders_meet?evlk=bTNvMDhvdXd6bGVi" target="_blank" rel="noopener noreferrer" class="c-social-btn" title="Instagram" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="c-social-btn" title="Open Google Maps" aria-label="Google Maps">
                <i class="fa-solid fa-map-location-dot"></i>
              </a>
            </div>
          </div>

          <!-- Right Column: Contact Form -->
          <div class="enquiry-form-card" data-aos="fade-left" data-aos-duration="850">
            <h3>SEND US A <span>MESSAGE</span></h3>
            <p class="form-intro">
              Fill out the form below and our road captains or admin desk will respond promptly.
            </p>

            <?php if ($success_msg !== ''): ?>
              <div class="form-alert success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo $success_msg; ?></span>
              </div>
            <?php endif; ?>

            <?php if ($error_msg !== ''): ?>
              <div class="form-alert error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo htmlspecialchars($error_msg); ?></span>
              </div>
            <?php endif; ?>

            <form method="POST" action="contact.php#contact-enquiry-form">
              <input type="hidden" name="action" value="submit_enquiry" />

              <div class="form-row-2">
                <div class="form-group">
                  <label>Your Full Name <span class="req">*</span></label>
                  <div class="input-icon-wrap">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required />
                  </div>
                </div>

                <div class="form-group">
                  <label>Contact / WhatsApp No. <span class="req">*</span></label>
                  <div class="input-icon-wrap">
                    <i class="fa-solid fa-phone"></i>
                    <input type="tel" name="contact_no" class="form-control" placeholder="+91 9876543210" required />
                  </div>
                </div>
              </div>

              <div class="form-row-2">
                <div class="form-group">
                  <label>Email Address <span class="req">*</span></label>
                  <div class="input-icon-wrap">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required />
                  </div>
                </div>

                <div class="form-group">
                  <label>Enquiry Subject <span class="req">*</span></label>
                  <div class="input-icon-wrap">
                    <i class="fa-solid fa-tag"></i>
                    <select name="subject" class="form-control" required>
                      <option value="">Select Enquiry Topic</option>
                      <option value="New Rider Membership">New Rider Membership</option>
                      <option value="Road Safety Awareness Drive">Road Safety Awareness Drive</option>
                      <option value="Brand Promotion / Sponsorship">Brand Promotion / Sponsorship</option>
                      <option value="Charity / Social Welfare Support">Charity / Social Welfare Support</option>
                      <option value="General Enquiry">General Enquiry</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Your Message <span class="req">*</span></label>
                <div class="input-icon-wrap">
                  <i class="fa-solid fa-comment-dots"></i>
                  <textarea name="message" class="form-control" placeholder="Write your message, bike details, or collaboration proposal here..." required></textarea>
                </div>
              </div>

              <button type="submit" class="btn-submit-enquiry">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Submit Enquiry</span>
              </button>
            </form>
          </div>

        </div>
      </div>
    </section>

    <!-- ================= 3. EXACT LOCATION GOOGLE MAP ================= -->
    <section class="map-location-section" id="club-map">
      <div class="container-wrap">
        <div class="map-header-row" data-aos="fade-up">
          <div>
            <span class="section-kicker">Find Our Meetup Hub</span>
            <h2 class="section-title" style="margin-bottom: 0;">EXACT <span class="gold">LOCATION</span> ON MAP</h2>
          </div>

          <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="btn-gold">
            <i class="fa-solid fa-diamond-turn-right"></i>
            <span>Open In Google Maps</span>
          </a>
        </div>

        <div class="map-frame-wrapper" data-aos="zoom-in" data-aos-duration="800">
          <iframe
            src="https://maps.google.com/maps?q=Arambagh%20Ward%20No%2010,%20Arambagh,%20Hooghly,%20West%20Bengal%20712601&t=&z=15&ie=UTF8&iwloc=&output=embed"
            title="Milestone Riding Club Arambagh Location Map"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        </div>
      </div>
    </section>

  </main>

  <!-- Bottom Footer -->
  <?php include 'footer.php'; ?>

  <!-- AOS (Animate On Scroll) JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      offset: 60,
      easing: 'ease-out-cubic'
    });
  </script>

</body>
</html>