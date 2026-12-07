<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - Milestone Riding Club</title>

  <!-- Google Fonts: Barlow & Inter (Clean heritage riding club aesthetic) -->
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
      --bg-slate-charcoal: #181818;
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

    html,
    body {
      width: 100%;
      max-width: 100%;
      overflow-x: hidden;
      background-color: var(--bg-jet-black);
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
    }

    /* ================= HOME ABOUT SECTION (70VH ON DESKTOP) ================= */
    .rider-about-section {
      position: relative;
      width: 100%;
      max-width: 100%;
      height: 70vh;
      min-height: 560px;
      max-height: 70vh;
      overflow: hidden;
      display: flex;
      align-items: center;
      padding: 28px 0;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 12% 20%, rgba(207, 163, 52, 0.07), transparent 40%),
                        radial-gradient(circle at 88% 80%, rgba(211, 30, 36, 0.07), transparent 40%);
      border-bottom: 1px solid var(--border-dark);
    }

    .about-container {
      width: 100%;
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .about-grid {
      display: grid;
      grid-template-columns: 0.92fr 1.15fr;
      gap: 44px;
      align-items: center;
    }

    /* ================= LEFT VISUAL COLLAGE ================= */
    .about-media-wrap {
      position: relative;
      padding-bottom: 24px;
      padding-right: 22px;
    }

    .about-main-img {
      position: relative;
      width: 100%;
      height: calc(70vh - 110px);
      min-height: 360px;
      max-height: 440px;
      border-radius: 2px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.85);
    }

    .about-main-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    .about-media-wrap:hover .about-main-img img {
      transform: scale(1.04);
    }

    /* Secondary Overlapping Image */
    .about-secondary-img {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 195px;
      height: 135px;
      border-radius: 2px;
      overflow: hidden;
      border: 3px solid var(--bg-jet-black);
      outline: 1px solid var(--re-gold);
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.88);
      z-index: 3;
    }

    .about-secondary-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Official Govt Registration Card */
    .about-est-card {
      position: absolute;
      top: 16px;
      left: -10px;
      background: rgba(18, 18, 18, 0.96);
      border: 1px solid var(--border-gold);
      border-left: 4px solid var(--re-red);
      padding: 10px 16px;
      border-radius: 2px;
      box-shadow: 0 12px 26px rgba(0, 0, 0, 0.8);
      z-index: 4;
    }

    .about-est-card span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: var(--silver-grey);
    }

    .about-est-card strong {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 17px;
      font-weight: 900;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-top: 2px;
    }

    /* ================= RIGHT CONTENT AREA ================= */
    .about-top-meta {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 8px;
    }

    .about-subtitle {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    .about-subtitle::before {
      content: "";
      width: 22px;
      height: 2px;
      background: var(--re-red);
      display: inline-block;
    }

    .govt-reg-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      background: rgba(207, 163, 52, 0.12);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    .about-heading {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(26px, 3vw, 40px);
      font-weight: 900;
      line-height: 1.06;
      letter-spacing: 0.7px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 10px;
    }

    .about-heading span {
      color: var(--re-gold);
    }

    .about-lead {
      font-size: 14px;
      line-height: 1.55;
      color: var(--silver-grey);
      margin-bottom: 14px;
    }

    /* Official Registration Details Strip */
    .reg-cert-strip {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      padding: 10px 14px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-left: 3px solid var(--re-red);
      border-radius: 2px;
      margin-bottom: 14px;
    }

    .reg-cert-item span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: #9e9e9e;
    }

    .reg-cert-item strong {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.5px;
      color: var(--pure-white);
      margin-top: 2px;
    }

    .reg-cert-item strong.gold {
      color: var(--re-gold);
    }

    /* Core Pillars Grid */
    .about-pillars {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 16px;
    }

    .pillar-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 10px 12px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-left: 3px solid var(--re-gold);
      border-radius: 2px;
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .pillar-item:hover {
      transform: translateY(-2px);
      border-color: var(--border-gold);
    }

    .pillar-icon {
      width: 34px;
      height: 34px;
      flex-shrink: 0;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--re-gold);
      font-size: 14px;
    }

    .pillar-info h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 2px;
    }

    .pillar-info p {
      font-size: 12px;
      line-height: 1.4;
      color: var(--silver-grey);
    }

    /* Bottom Action & Highlights Row */
    .about-footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 14px;
      padding-top: 12px;
      border-top: 1px solid var(--border-dark);
    }

    .btn-about-cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 22px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 13.5px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid var(--re-gold);
      transition: all 0.25s ease;
    }

    .btn-about-cta:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .about-address-note {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 12px;
      color: var(--silver-grey);
    }

    .about-address-note i {
      color: var(--re-gold);
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1024px) {
      .rider-about-section {
        height: auto;
        min-height: auto;
        max-height: none;
        padding: 60px 0;
      }

      .about-grid {
        grid-template-columns: 1fr;
        gap: 36px;
      }

      .about-media-wrap {
        max-width: 650px;
        margin: 0 auto;
        width: 100%;
      }

      .about-main-img {
        height: 360px;
        max-height: none;
      }
    }

    @media (max-width: 640px) {
      .rider-about-section {
        padding: 48px 0;
      }

      .about-container {
        padding: 0 18px;
      }

      .about-media-wrap {
        padding-bottom: 20px;
        padding-right: 12px;
      }

      .about-main-img {
        height: 280px;
        min-height: 280px;
      }

      .about-secondary-img {
        width: 150px;
        height: 105px;
      }

      .about-est-card {
        left: 10px;
        top: 10px;
        padding: 8px 12px;
      }

      .about-est-card strong {
        font-size: 14px;
      }

      .reg-cert-strip {
        grid-template-columns: 1fr;
        gap: 8px;
      }

      .about-pillars {
        grid-template-columns: 1fr;
      }

      .btn-about-cta {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <!-- ================= MILESTONE RIDING CLUB ABOUT SECTION (70VH) ================= -->
  <section class="rider-about-section" id="about" aria-label="About Milestone Riding Club">
    <div class="about-container">
      <div class="about-grid">

        <!-- Left Column: Layered Visuals -->
        <div class="about-media-wrap" data-aos="fade-right" data-aos-duration="800">
          <div class="about-est-card">
            <span>Govt. of West Bengal Registered</span>
            <strong>Reg. No. S0054250 (2024–2025)</strong>
          </div>

          <div class="about-main-img">
            <img src="Assets/about.png" alt="Milestone Riding Club Group Formation" />
          </div>

          <div class="about-secondary-img" data-aos="zoom-in" data-aos-delay="150" data-aos-duration="700">
            <img src="Assets/about2.png" alt="Certified Helmet and Riding Safety Gear" />
          </div>
        </div>

        <!-- Right Column: Club Story, Govt Registration & Safety Pillars -->
        <div class="about-content-wrap" data-aos="fade-left" data-aos-duration="800">
          <div class="about-top-meta">
            <span class="about-subtitle">Who We Are</span>
            <span class="govt-reg-pill"><i class="fa-solid fa-certificate"></i> WB Act XXVI of 1961</span>
          </div>

          <h2 class="about-heading">
            BUILT ON <span>DISCIPLINE</span>, ROAD SAFETY &amp; BROTHERHOOD
          </h2>

          <p class="about-lead">
            Milestone Riding Club is a Government of West Bengal registered riding community and moto-vlogger brotherhood headquartered in Arambagh, Hooghly (Pin 712601), promoting responsible highway riding, traffic rule discipline, and road safety awareness across Bengal.
          </p>

          <!-- Official Certificate of Registration Details -->
          <div class="reg-cert-strip" data-aos="fade-up" data-aos-delay="100">
            <div class="reg-cert-item">
              <span>Registration No.</span>
              <strong class="gold">S0054250 of 2024–2025</strong>
            </div>
            <div class="reg-cert-item">
              <span>Certified Date</span>
              <strong>16 / 12 / 2024 (Hooghly)</strong>
            </div>
            <div class="reg-cert-item">
              <span>Act &amp; Form</span>
              <strong>WB Act XXVI of 1961</strong>
            </div>
          </div>

          <!-- 4 Core Club Pillars -->
          <div class="about-pillars">
            <div class="pillar-item" data-aos="fade-up" data-aos-delay="150">
              <div class="pillar-icon">
                <i class="fa-solid fa-traffic-light"></i>
              </div>
              <div class="pillar-info">
                <h3>Road Safety Rules</h3>
                <p>Strict lane discipline, speed control, and highway traffic awareness campaigns.</p>
              </div>
            </div>

            <div class="pillar-item" data-aos="fade-up" data-aos-delay="200">
              <div class="pillar-icon">
                <i class="fa-solid fa-helmet-safety"></i>
              </div>
              <div class="pillar-info">
                <h3>Protective Gear</h3>
                <p>Mandatory ISI/DOT certified helmets, jackets, gloves, and riding boots.</p>
              </div>
            </div>

            <div class="pillar-item" data-aos="fade-up" data-aos-delay="250">
              <div class="pillar-icon">
                <i class="fa-solid fa-route"></i>
              </div>
              <div class="pillar-info">
                <h3>Structured Riding</h3>
                <p>Disciplined staggered formations led by certified road captains and sweepers.</p>
              </div>
            </div>

            <div class="pillar-item" data-aos="fade-up" data-aos-delay="300">
              <div class="pillar-icon">
                <i class="fa-solid fa-video"></i>
              </div>
              <div class="pillar-info">
                <h3>Moto-Vlog Culture</h3>
                <p>Sharing authentic touring stories and rider safety education across Bengal.</p>
              </div>
            </div>
          </div>

          <!-- Bottom CTA & Registered Office Location -->
          <div class="about-footer-row" data-aos="fade-up" data-aos-delay="350">
            <a href="#register" class="btn-about-cta">
              <i class="fa-solid fa-motorcycle"></i>
              <span>Ride With Us</span>
            </a>

            <div class="about-address-note">
              <i class="fa-solid fa-location-dot"></i>
              <span>Ward No. 10, Arambagh, Dist. Hooghly, WB – 712601</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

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
