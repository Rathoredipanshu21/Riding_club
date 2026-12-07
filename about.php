<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us | Milestone Riding Club</title>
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
      --border-dark: rgba(255, 255, 255, 0.08);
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

    .about-page-wrapper {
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
      font-size: clamp(28px, 4vw, 48px);
      font-weight: 900;
      line-height: 1.08;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 16px;
    }

    .section-title span.gold {
      color: var(--re-gold);
    }

    .section-title span.red {
      color: var(--re-red);
    }

    .section-subtext {
      font-size: 15.5px;
      line-height: 1.7;
      color: var(--silver-grey);
    }

    /* ================= 1. HERO SECTION (80VH DESKTOP / 60VH PHONE) ================= */
    .about-hero-section {
      position: relative;
      width: 100%;
      height: 80vh;
      min-height: 460px;
      max-height: 80vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      background-color: var(--bg-jet-black);
      background-image: linear-gradient(
          95deg,
          rgba(10, 10, 10, 0.94) 0%,
          rgba(10, 10, 10, 0.78) 52%,
          rgba(10, 10, 10, 0.45) 100%
        ),
        url('Assets/bg4.png');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      border-bottom: 2px solid var(--border-gold);
    }

    .about-hero-section::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 80% 30%, rgba(207, 163, 52, 0.14), transparent 55%);
      pointer-events: none;
    }

    .about-hero-inner {
      position: relative;
      z-index: 3;
      width: 100%;
    }

    .about-hero-content {
      max-width: 720px;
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

    .about-hero-title {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(32px, 5vw, 62px);
      font-weight: 900;
      line-height: 1.05;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 16px;
    }

    .about-hero-title span {
      color: var(--re-gold);
    }

    .about-hero-desc {
      font-size: clamp(14px, 1.15vw, 17px);
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 26px;
      max-width: 610px;
    }

    .hero-btn-row {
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

    /* ================= 2. ABOUT MILESTONE RIDING CLUB STORY ================= */
    .club-story-section {
      padding: 90px 0;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 12% 20%, rgba(207, 163, 52, 0.06), transparent 42%);
      border-bottom: 1px solid var(--border-dark);
    }

    .story-grid {
      display: grid;
      grid-template-columns: 0.95fr 1.05fr;
      gap: 54px;
      align-items: center;
    }

    .story-image-stack {
      position: relative;
      padding-bottom: 34px;
      padding-right: 26px;
    }

    .story-main-photo {
      width: 100%;
      height: 460px;
      border-radius: 2px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.85);
    }

    .story-main-photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    .story-image-stack:hover .story-main-photo img {
      transform: scale(1.04);
    }

    .story-sub-photo {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 225px;
      height: 160px;
      border-radius: 2px;
      overflow: hidden;
      border: 3px solid var(--bg-jet-black);
      outline: 1px solid var(--re-gold);
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.9);
      z-index: 3;
    }

    .story-sub-photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .chapter-tag-box {
      position: absolute;
      top: 20px;
      left: -12px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-left: 4px solid var(--re-red);
      padding: 12px 18px;
      border-radius: 2px;
      box-shadow: 0 12px 26px rgba(0, 0, 0, 0.8);
      z-index: 4;
    }

    .chapter-tag-box span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--silver-grey);
    }

    .chapter-tag-box strong {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 18px;
      font-weight: 900;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-top: 2px;
    }

    .story-paragraphs p {
      font-size: 15px;
      line-height: 1.75;
      color: var(--silver-grey);
      margin-bottom: 16px;
    }

    .story-paragraphs strong {
      color: var(--pure-white);
    }

    .story-highlights-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
      margin-top: 24px;
    }

    .highlight-chip {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 15px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-left: 3px solid var(--re-gold);
      border-radius: 2px;
    }

    .highlight-chip i {
      color: var(--re-gold);
      font-size: 16px;
    }

    .highlight-chip span {
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--pure-white);
    }

    /* ================= 3. OFFICIAL LEGAL CREDENTIALS (PAN CARD & GOVT CERTIFICATE) ================= */
    .credentials-section {
      padding: 90px 0;
      background-color: var(--bg-slate-charcoal);
      background-image: radial-gradient(circle at 85% 20%, rgba(211, 30, 36, 0.07), transparent 42%);
      border-bottom: 1px solid var(--border-dark);
    }

    .centered-header {
      text-align: center;
      max-width: 760px;
      margin: 0 auto 52px;
    }

    .centered-header .section-kicker {
      justify-content: center;
    }

    .credentials-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 32px;
    }

    /* PAN Card & Certificate Styled Cards */
    .legal-doc-card {
      background: var(--bg-jet-black);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      border-radius: 2px;
      padding: 32px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.8);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .doc-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding-bottom: 16px;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--border-dark);
    }

    .doc-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 5px 12px;
      background: rgba(207, 163, 52, 0.14);
      border: 1px solid var(--border-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 1.4px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    .doc-verified {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: #22c55e;
    }

    .legal-doc-card h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 24px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--pure-white);
      margin-bottom: 6px;
    }

    .legal-doc-card p.doc-issuer {
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--silver-grey);
      margin-bottom: 22px;
    }

    /* Highlighted PAN Number Box */
    .pan-number-display {
      background: linear-gradient(135deg, #161616 0%, #222222 100%);
      border: 1px dashed var(--re-gold);
      padding: 18px 20px;
      border-radius: 2px;
      margin-bottom: 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }

    .pan-number-display span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--silver-grey);
    }

    .pan-number-display strong {
      font-family: 'Barlow', sans-serif;
      font-size: 28px;
      font-weight: 900;
      letter-spacing: 2.5px;
      color: var(--re-gold);
    }

    .doc-details-table {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .doc-details-table li {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      padding-bottom: 10px;
      border-bottom: 1px solid var(--border-dark);
      font-size: 13.5px;
    }

    .doc-details-table li:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .doc-details-table li span {
      color: #9e9e9e;
      flex-shrink: 0;
    }

    .doc-details-table li strong {
      color: var(--pure-white);
      text-align: right;
      font-weight: 600;
    }

    .doc-details-table li strong.gold {
      color: var(--re-gold);
    }

    /* ================= 4. MISSION, VISION & SCOPE ================= */
    .mvs-section {
      padding: 90px 0;
      background-color: var(--bg-jet-black);
      border-bottom: 1px solid var(--border-dark);
    }

    .mvs-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }

    .mvs-card {
      position: relative;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-bottom: 3px solid var(--re-gold);
      padding: 36px 28px;
      border-radius: 2px;
      transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .mvs-card:hover {
      transform: translateY(-6px);
      border-color: var(--border-gold);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.8);
    }

    .mvs-number {
      position: absolute;
      top: 22px;
      right: 24px;
      font-family: 'Barlow', sans-serif;
      font-size: 40px;
      font-weight: 900;
      color: rgba(255, 255, 255, 0.05);
      line-height: 1;
    }

    .mvs-icon {
      width: 58px;
      height: 58px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--re-gold);
      margin-bottom: 22px;
      transition: all 0.3s ease;
    }

    .mvs-card:hover .mvs-icon {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .mvs-card h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 24px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--pure-white);
      margin-bottom: 14px;
    }

    .mvs-card p {
      font-size: 14.5px;
      line-height: 1.7;
      color: var(--silver-grey);
      margin-bottom: 18px;
    }

    .mvs-points {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 9px;
      padding-top: 14px;
      border-top: 1px solid var(--border-dark);
    }

    .mvs-points li {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 13px;
      font-weight: 600;
      color: var(--pure-white);
    }

    .mvs-points li i {
      color: var(--re-gold);
      font-size: 12px;
    }

    /* ================= 5. MORE ABOUT OUR IMPACT, RIDING CODE & CHAPTERS ================= */
    .more-about-section {
      padding: 90px 0;
      background-color: var(--bg-slate-charcoal);
      background-image: radial-gradient(circle at 15% 80%, rgba(207, 163, 52, 0.07), transparent 45%);
    }

    .more-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 48px;
      align-items: center;
    }

    .more-text-block p {
      font-size: 15px;
      line-height: 1.75;
      color: var(--silver-grey);
      margin-bottom: 16px;
    }

    .impact-cards-stack {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .impact-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 20px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-dark);
      border-left: 3px solid var(--re-red);
      border-radius: 2px;
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .impact-item:hover {
      transform: translateX(4px);
      border-color: var(--border-gold);
    }

    .impact-item-icon {
      width: 46px;
      height: 46px;
      flex-shrink: 0;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--re-gold);
      font-size: 18px;
    }

    .impact-item h4 {
      font-family: 'Barlow', sans-serif;
      font-size: 17px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 5px;
    }

    .impact-item p {
      font-size: 13.5px;
      line-height: 1.6;
      color: var(--silver-grey);
      margin: 0;
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1024px) {
      .story-grid,
      .credentials-grid,
      .more-grid {
        grid-template-columns: 1fr;
        gap: 36px;
      }

      .mvs-grid {
        grid-template-columns: 1fr;
      }

      .story-image-stack {
        max-width: 650px;
        margin: 0 auto;
        width: 100%;
      }
    }

    /* STRICT 60VH HERO ON PHONE SCREENS */
    @media (max-width: 768px) {
      .about-hero-section {
        height: 60vh;
        min-height: 380px;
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

      .about-hero-desc {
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

      .club-story-section,
      .credentials-section,
      .mvs-section,
      .more-about-section {
        padding: 64px 0;
      }

      .story-main-photo {
        height: 310px;
      }

      .story-sub-photo {
        width: 155px;
        height: 110px;
      }

      .chapter-tag-box {
        left: 10px;
        top: 12px;
        padding: 9px 14px;
      }

      .chapter-tag-box strong {
        font-size: 14px;
      }

      .story-highlights-grid {
        grid-template-columns: 1fr;
      }

      .legal-doc-card {
        padding: 24px 20px;
      }

      .pan-number-display strong {
        font-size: 22px;
      }

      .doc-details-table li {
        flex-direction: column;
        gap: 4px;
      }

      .doc-details-table li strong {
        text-align: left;
      }
    }
  </style>
</head>
<body>

  <!-- Top Sticky Navbar -->
  <?php include 'navbar.php'; ?>

  <main class="about-page-wrapper">

    <!-- ================= 1. ABOUT HERO SECTION (80VH DESKTOP / 60VH PHONE) ================= -->
    <section class="about-hero-section" aria-label="About Milestone Riding Club Hero">
      <div class="container-wrap about-hero-inner">
        <div class="about-hero-content" data-aos="fade-right" data-aos-duration="850">
          <div class="breadcrumb-strip">
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <span>/</span>
            <span>About Us</span>
          </div>

          <h1 class="about-hero-title">
            ABOUT <span>MILESTONE</span> RIDING CLUB
          </h1>

          <p class="about-hero-desc">
            A Government of West Bengal registered motorcycling brotherhood and moto-vlogger community dedicated to highway road safety, disciplined group touring, and humanitarian service across Bengal.
          </p>

          <div class="hero-btn-row">
            <a href="#legal-credentials" class="btn-gold">
              <i class="fa-solid fa-certificate"></i>
              <span>Official Credentials</span>
            </a>
            <a href="register.php" class="btn-outline-gold">
              <i class="fa-solid fa-motorcycle"></i>
              <span>Join Our Brotherhood</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= 2. STORY OF MILESTONE RIDING CLUB ================= -->
    <section class="club-story-section">
      <div class="container-wrap">
        <div class="story-grid">

          <!-- Left Visual Stack -->
          <div class="story-image-stack" data-aos="fade-right" data-aos-duration="850">
            <div class="chapter-tag-box">
              <span>Active Bengal Chapters</span>
              <strong>Arambagh • Bankura • Durgapur</strong>
            </div>

            <div class="story-main-photo">
              <img src="Assets/hero5.png" alt="Milestone Riding Club Convoy" />
            </div>

            <div class="story-sub-photo" data-aos="zoom-in" data-aos-delay="200">
              <img src="Assets/hero4.png" alt="Certified Riding Helmet and Safety" />
            </div>
          </div>

          <!-- Right Story Content -->
          <div data-aos="fade-left" data-aos-duration="850">
            <span class="section-kicker">Our Identity &amp; Heritage</span>
            <h2 class="section-title">
              MORE THAN MACHINES — A <span class="gold">BROTHERHOOD</span> WITH <span class="red">PURPOSE</span>
            </h2>

            <div class="story-paragraphs">
              <p>
                <strong>Milestone Riding Club</strong> was founded with a clear conviction: motorcycling is not just about horsepower and distance, it is about discipline, mutual respect on the highway, and serving society. Headquartered at <strong>Arambagh Ward No. 10, Dist. Hooghly, West Bengal (Pin 712601)</strong>, our club brings together passionate riders and moto-vloggers from Arambagh, Bankura, Durgapur, and neighboring districts.
              </p>
              <p>
                Every ride we organize is structured around strict traffic rule adherence, mandatory protective gear (ATGATT), staggered group formations, and road safety awareness. Beyond the highway, our members actively pool resources for winter blanket distributions, poor sister marriage assistance, blood donation drives, and community relief initiatives.
              </p>
            </div>

            <div class="story-highlights-grid">
              <div class="highlight-chip" data-aos="fade-up" data-aos-delay="100">
                <i class="fa-solid fa-shield-halved"></i>
                <span>100% Road Safety Focus</span>
              </div>
              <div class="highlight-chip" data-aos="fade-up" data-aos-delay="180">
                <i class="fa-solid fa-video"></i>
                <span>Moto-Vlogger Network</span>
              </div>
              <div class="highlight-chip" data-aos="fade-up" data-aos-delay="260">
                <i class="fa-solid fa-hand-holding-heart"></i>
                <span>Humanitarian Welfare</span>
              </div>
              <div class="highlight-chip" data-aos="fade-up" data-aos-delay="340">
                <i class="fa-solid fa-award"></i>
                <span>Castrol Featured Club</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ================= 3. OFFICIAL PAN CARD & GOVT REGISTRATION CERTIFICATE ================= -->
    <section class="credentials-section" id="legal-credentials">
      <div class="container-wrap">
        <div class="centered-header" data-aos="fade-up">
          <span class="section-kicker">Transparency &amp; Legal Recognition</span>
          <h2 class="section-title">OFFICIAL <span class="gold">PAN CARD</span> &amp; REGISTRATION <span class="red">CERTIFICATE</span></h2>
          <p class="section-subtext">
            Milestone Riding Club operates as a legally registered non-trading society under the Government of West Bengal with full statutory compliance and transparent governance.
          </p>
        </div>

        <div class="credentials-grid">

          <!-- Card 1: Permanent Account Number (PAN) Card -->
          <div class="legal-doc-card" data-aos="fade-up" data-aos-delay="100">
            <div>
              <div class="doc-card-top">
                <span class="doc-badge"><i class="fa-solid fa-id-card"></i> Income Tax Department</span>
                <span class="doc-verified"><i class="fa-solid fa-circle-check"></i> Govt. of India</span>
              </div>

              <h3>Permanent Account Number (PAN)</h3>
              <p class="doc-issuer">Official Entity Tax &amp; Compliance Identity</p>

              <div class="pan-number-display">
                <div>
                  <span>Permanent Account Number</span>
                  <strong>AAXAM4112B</strong>
                </div>
                <i class="fa-solid fa-shield-check" style="font-size: 30px; color: var(--re-gold);"></i>
              </div>

              <ul class="doc-details-table">
                <li>
                  <span>Registered Entity Name</span>
                  <strong>MILESTONE RIDING CLUB</strong>
                </li>
                <li>
                  <span>PAN Card Number</span>
                  <strong class="gold">AAXAM4112B</strong>
                </li>
                <li>
                  <span>Date of Incorporation / Formation</span>
                  <strong>16 / 12 / 2024</strong>
                </li>
                <li>
                  <span>Issuing Authority</span>
                  <strong>Income Tax Department, Govt. of India</strong>
                </li>
              </ul>
            </div>
          </div>

          <!-- Card 2: Certificate of Registration of Societies -->
          <div class="legal-doc-card" data-aos="fade-up" data-aos-delay="220">
            <div>
              <div class="doc-card-top">
                <span class="doc-badge"><i class="fa-solid fa-certificate"></i> West Bengal Form No. 264</span>
                <span class="doc-verified"><i class="fa-solid fa-circle-check"></i> Digitally Signed</span>
              </div>

              <h3>Certificate of Registration of Societies</h3>
              <p class="doc-issuer">Government of West Bengal • West Bengal Act XXVI of 1961</p>

              <div class="pan-number-display">
                <div>
                  <span>Society Registration No.</span>
                  <strong>S0054250 OF 2024–2025</strong>
                </div>
                <i class="fa-solid fa-landmark" style="font-size: 28px; color: var(--re-gold);"></i>
              </div>

              <ul class="doc-details-table">
                <li>
                  <span>Registration Date &amp; Place</span>
                  <strong>16 / 12 / 2024 at Hooghly</strong>
                </li>
                <li>
                  <span>Act &amp; Statutory Statute</span>
                  <strong class="gold">West Bengal Societies Registration Act, 1961</strong>
                </li>
                <li>
                  <span>Registered Office Address</span>
                  <strong>Arambagh Ward No. 10, PS Arambagh, Dist. Hooghly, Arambagh HO, Pin – 712601</strong>
                </li>
                <li>
                  <span>Issuing Authority</span>
                  <strong>Joint Registrar of Firms, Societies &amp; Non-Trading Corporations, Hooghly, WB</strong>
                </li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ================= 4. MISSION, VISION & SCOPE ================= -->
    <section class="mvs-section" id="mission-vision">
      <div class="container-wrap">
        <div class="centered-header" data-aos="fade-up">
          <span class="section-kicker">Our Core Direction</span>
          <h2 class="section-title">OUR <span class="gold">MISSION</span>, <span class="red">VISION</span> &amp; SCOPE</h2>
          <p class="section-subtext">
            Every ride, workshop, and community drive we undertake is guided by three foundational pillars designed to create safer roads and stronger communities.
          </p>
        </div>

        <div class="mvs-grid">

          <!-- Mission -->
          <article class="mvs-card" data-aos="fade-up" data-aos-delay="100">
            <span class="mvs-number">01</span>
            <div class="mvs-icon"><i class="fa-solid fa-bullseye"></i></div>
            <h3>Our <span style="color: var(--re-gold);">Mission</span></h3>
            <p>
              To cultivate a disciplined motorcycling culture where every rider prioritizes road safety rules, wears certified protective gear, and uses the reach of moto-vlogging to educate commuters and uplift underprivileged families.
            </p>
            <ul class="mvs-points">
              <li><i class="fa-solid fa-check"></i> Zero-rash-riding highway discipline</li>
              <li><i class="fa-solid fa-check"></i> Mandatory ISI/DOT helmet &amp; gear culture</li>
              <li><i class="fa-solid fa-check"></i> Direct grassroots charity &amp; relief drives</li>
            </ul>
          </article>

          <!-- Vision -->
          <article class="mvs-card" data-aos="fade-up" data-aos-delay="200">
            <span class="mvs-number">02</span>
            <div class="mvs-icon"><i class="fa-solid fa-eye"></i></div>
            <h3>Our <span style="color: var(--re-gold);">Vision</span></h3>
            <p>
              To become Eastern India's most respected and socially impactful riding brotherhood — setting the benchmark for responsible group touring, highway first-aid readiness, and youth road-safety mentorship.
            </p>
            <ul class="mvs-points">
              <li><i class="fa-solid fa-check"></i> Accident-free highways through education</li>
              <li><i class="fa-solid fa-check"></i> United rider chapters across West Bengal</li>
              <li><i class="fa-solid fa-check"></i> Inspiring positive digital creator leadership</li>
            </ul>
          </article>

          <!-- Scope -->
          <article class="mvs-card" data-aos="fade-up" data-aos-delay="300">
            <span class="mvs-number">03</span>
            <div class="mvs-icon"><i class="fa-solid fa-compass"></i></div>
            <h3>Our <span style="color: var(--re-gold);">Scope</span></h3>
            <p>
              Our operational scope spans structured touring expeditions, technical DIY bike maintenance clinics, public road-safety rallies, humanitarian welfare programs, and authentic brand collaborations.
            </p>
            <ul class="mvs-points">
              <li><i class="fa-solid fa-check"></i> Highway safety &amp; traffic awareness camps</li>
              <li><i class="fa-solid fa-check"></i> Blanket distribution &amp; sister wedding aid</li>
              <li><i class="fa-solid fa-check"></i> Brand roadshows &amp; Castrol-style promotions</li>
            </ul>
          </article>

        </div>
      </div>
    </section>

    <!-- ================= 5. MORE ABOUT MILESTONE RIDING CLUB ================= -->
    <section class="more-about-section">
      <div class="container-wrap">
        <div class="more-grid">

          <div class="more-text-block" data-aos="fade-right" data-aos-duration="850">
            <span class="section-kicker">How We Operate</span>
            <h2 class="section-title">
              DISCIPLINED TOURING, <span class="gold">CREATOR REACH</span> &amp; SOCIAL RESPONSIBILITY
            </h2>

            <p>
              At Milestone Riding Club, every group ride is carefully planned with designated Lead Road Captains, Mid-Pack Marshals, and Sweep Riders carrying emergency toolkits and first-aid supplies. Whether welcoming a beginner rider on a Sunday breakfast run or leading a multi-district expedition, no rider is ever left behind.
            </p>

            <p>
              Alongside our road safety campaigns, our active network of moto-vloggers documents Bengal's scenic highways, heritage routes, and social initiatives — bringing credible visibility to partner brands like <strong>Castrol</strong> while inspiring thousands of viewers to ride responsibly.
            </p>

            <div class="hero-btn-row" style="margin-top: 26px;">
              <a href="register.php" class="btn-gold">
                <i class="fa-solid fa-id-card"></i>
                <span>Register For Next Ride</span>
              </a>
              <a href="index.php#contact" class="btn-outline-gold">
                <i class="fa-solid fa-phone"></i>
                <span>Contact Club Office</span>
              </a>
            </div>
          </div>

          <div class="impact-cards-stack" data-aos="fade-left" data-aos-duration="850">
            <div class="impact-item">
              <div class="impact-item-icon"><i class="fa-solid fa-traffic-light"></i></div>
              <div>
                <h4>Public Road Safety Rallies</h4>
                <p>Conducting helmet-awareness rides, school traffic workshops, and anti-drunk-driving campaigns across Hooghly, Bankura, and Durgapur.</p>
              </div>
            </div>

            <div class="impact-item">
              <div class="impact-item-icon"><i class="fa-solid fa-hands-holding-heart"></i></div>
              <div>
                <h4>Standing With Families In Need</h4>
                <p>Executing winter blanket drives for the homeless, contributing toward underprivileged sisters' weddings, and organizing blood donation camps.</p>
              </div>
            </div>

            <div class="impact-item">
              <div class="impact-item-icon"><i class="fa-solid fa-gears"></i></div>
              <div>
                <h4>Rider Skill &amp; Machine Mentorship</h4>
                <p>Training members in T-CLOCS pre-ride inspections, cornering balance, wet-road braking, and emergency roadside repairs.</p>
              </div>
            </div>
          </div>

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
      offset: 70,
      easing: 'ease-out-cubic'
    });
  </script>

</body>
</html>
```[cite: 9, 10]