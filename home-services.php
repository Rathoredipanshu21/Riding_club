<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Services &amp; Initiatives - Milestone Riding Club</title>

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

    html,
    body {
      width: 100%;
      max-width: 100%;
      overflow-x: hidden;
      background-color: var(--bg-jet-black);
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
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
      font-size: clamp(30px, 4.2vw, 50px);
      font-weight: 900;
      line-height: 1.06;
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
      max-width: 680px;
    }

    /* ================= 1. PAGE HERO BANNER ================= */
    .services-hero {
      position: relative;
      width: 100%;
      padding: 100px 0 85px;
      background: linear-gradient(110deg, rgba(10, 10, 10, 0.94) 0%, rgba(10, 10, 10, 0.82) 55%, rgba(211, 30, 36, 0.18) 100%),
                  url('Assets/castrol.png') center/cover no-repeat;
      border-bottom: 2px solid var(--border-gold);
      overflow: hidden;
    }

    .services-hero-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 40px;
      align-items: center;
    }

    .hero-highlight-box {
      background: rgba(22, 22, 22, 0.92);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      padding: 28px;
      border-radius: 2px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.8);
    }

    .hero-highlight-box h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 20px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--re-gold);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hero-highlight-box p {
      font-size: 14px;
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 18px;
    }

    .reg-mini-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 14px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--pure-white);
    }

    .reg-mini-badge i {
      color: var(--re-gold);
    }

    /* ================= 2. ROAD SAFETY & RIDER DISCIPLINE (DESIGN 1: 6-CARD GRID) ================= */
    .road-safety-section {
      padding: 95px 0;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 85% 15%, rgba(207, 163, 52, 0.06), transparent 40%);
      border-bottom: 1px solid var(--border-dark);
    }

    .safety-header {
      text-align: center;
      max-width: 760px;
      margin: 0 auto 56px;
    }

    .safety-header .section-kicker {
      justify-content: center;
    }

    .safety-header .section-subtext {
      margin: 0 auto;
    }

    .safety-cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .safety-card {
      position: relative;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-bottom: 3px solid var(--re-gold);
      padding: 32px 26px;
      border-radius: 2px;
      transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .safety-card:hover {
      transform: translateY(-6px);
      border-color: var(--border-gold);
      box-shadow: 0 18px 36px rgba(0, 0, 0, 0.75);
    }

    .safety-card-num {
      position: absolute;
      top: 20px;
      right: 22px;
      font-family: 'Barlow', sans-serif;
      font-size: 34px;
      font-weight: 900;
      color: rgba(255, 255, 255, 0.05);
      line-height: 1;
    }

    .safety-icon-box {
      width: 54px;
      height: 54px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: var(--re-gold);
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .safety-card:hover .safety-icon-box {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .safety-card h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 0.6px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 10px;
    }

    .safety-card p {
      font-size: 14px;
      line-height: 1.65;
      color: var(--silver-grey);
    }

    /* ================= FULL-WIDTH FIXED PARALLAX BANDS (4 SECTIONS) ================= */
    .parallax-band {
      position: relative;
      width: 100%;
      min-height: 460px;
      padding: 90px 0;
      display: flex;
      align-items: center;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      border-top: 1px solid var(--border-gold);
      border-bottom: 1px solid var(--border-gold);
      overflow: hidden;
    }

    .parallax-band::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(
        95deg,
        rgba(10, 10, 10, 0.93) 0%,
        rgba(10, 10, 10, 0.82) 52%,
        rgba(10, 10, 10, 0.58) 100%
      );
      z-index: 1;
    }

    .parallax-band.center-overlay::before {
      background: rgba(10, 10, 10, 0.84);
    }

    .parallax-inner {
      position: relative;
      z-index: 3;
      width: 100%;
    }

    .parallax-content-card {
      max-width: 680px;
      background: rgba(18, 18, 18, 0.78);
      backdrop-filter: blur(6px);
      border: 1px solid var(--border-gold);
      border-left: 4px solid var(--re-red);
      padding: 36px 38px;
      border-radius: 2px;
    }

    .parallax-content-card.centered {
      max-width: 820px;
      margin: 0 auto;
      text-align: center;
      border-left: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-gold);
    }

    .parallax-content-card.centered .section-kicker {
      justify-content: center;
    }

    .parallax-content-card p {
      font-size: 15.5px;
      line-height: 1.7;
      color: #d0d0d0;
      margin-bottom: 22px;
    }

    .parallax-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .parallax-content-card.centered .parallax-tags {
      justify-content: center;
    }

    .p-tag {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 13px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    /* ================= 3. SOCIAL WELFARE & HUMANITY SERVICES (DESIGN 2: ALTERNATING FEATURE ROWS) ================= */
    .social-welfare-section {
      padding: 95px 0;
      background-color: var(--bg-slate-charcoal);
      border-bottom: 1px solid var(--border-dark);
    }

    .welfare-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
      margin-bottom: 70px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-dark);
      padding: 32px;
      border-radius: 2px;
    }

    .welfare-row:last-child {
      margin-bottom: 0;
    }

    .welfare-row.reverse .welfare-img-box {
      order: 2;
    }

    .welfare-row.reverse .welfare-text-box {
      order: 1;
    }

    .welfare-img-box {
      position: relative;
      height: 360px;
      border-radius: 2px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
    }

    .welfare-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.6s ease;
    }

    .welfare-row:hover .welfare-img-box img {
      transform: scale(1.05);
    }

    .welfare-badge {
      position: absolute;
      top: 16px;
      left: 16px;
      padding: 6px 14px;
      background: var(--re-red);
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

    .welfare-text-box h3 {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(24px, 2.8vw, 34px);
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--pure-white);
      margin-bottom: 14px;
    }

    .welfare-text-box h3 span {
      color: var(--re-gold);
    }

    .welfare-text-box p {
      font-size: 15px;
      line-height: 1.7;
      color: var(--silver-grey);
      margin-bottom: 18px;
    }

    .welfare-checklist {
      list-style: none;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .welfare-checklist li {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--pure-white);
    }

    .welfare-checklist li i {
      color: var(--re-gold);
      font-size: 13px;
    }

    /* ================= 4. BRAND COLLABORATIONS & CASTROL PROMOTION SHOWCASE (DESIGN 3: SPOTLIGHT + PARTNER GRID) ================= */
    .brand-promo-section {
      padding: 95px 0;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 15% 50%, rgba(211, 30, 36, 0.08), transparent 45%);
      border-bottom: 1px solid var(--border-dark);
    }

    .castrol-spotlight-card {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 40px;
      align-items: center;
      background: linear-gradient(135deg, #161616 0%, #202020 100%);
      border: 1px solid var(--border-gold);
      border-left: 5px solid var(--re-red);
      padding: 40px;
      border-radius: 2px;
      margin-bottom: 48px;
      box-shadow: 0 22px 48px rgba(0, 0, 0, 0.85);
    }

    .featured-ribbon {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      background: rgba(207, 163, 52, 0.15);
      border: 1px solid var(--re-gold);
      color: var(--re-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 14px;
    }

    .castrol-spotlight-card h3 {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(26px, 3vw, 38px);
      font-weight: 900;
      text-transform: uppercase;
      line-height: 1.1;
      color: var(--pure-white);
      margin-bottom: 14px;
    }

    .castrol-spotlight-card h3 span {
      color: var(--re-gold);
    }

    .castrol-spotlight-card p {
      font-size: 15px;
      line-height: 1.7;
      color: var(--silver-grey);
      margin-bottom: 22px;
    }

    .promo-metrics {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
      padding-top: 18px;
      border-top: 1px solid var(--border-dark);
    }

    .promo-metric strong {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 24px;
      font-weight: 900;
      color: var(--re-gold);
    }

    .promo-metric span {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: var(--silver-grey);
    }

    .castrol-media-box {
      position: relative;
      height: 320px;
      border-radius: 2px;
      overflow: hidden;
      border: 1px solid var(--border-gold);
    }

    .castrol-media-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .castrol-caption-bar {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      padding: 12px 16px;
      background: rgba(10, 10, 10, 0.9);
      border-top: 1px solid var(--border-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--re-gold);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    /* Business Promotion Services Grid */
    .promo-services-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .promo-box {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      padding: 26px 22px;
      border-radius: 2px;
      transition: all 0.25s ease;
    }

    .promo-box:hover {
      border-color: var(--re-gold);
      transform: translateY(-4px);
    }

    .promo-box i {
      font-size: 24px;
      color: var(--re-gold);
      margin-bottom: 14px;
      display: inline-block;
    }

    .promo-box h4 {
      font-family: 'Barlow', sans-serif;
      font-size: 18px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 8px;
    }

    .promo-box p {
      font-size: 13.5px;
      line-height: 1.6;
      color: var(--silver-grey);
    }

    /* ================= 5. ADDITIONAL CLUB & COMMUNITY SERVICES (DESIGN 4: ICON STRIP MATRIX) ================= */
    .more-services-section {
      padding: 90px 0;
      background-color: var(--bg-slate-charcoal);
      border-bottom: 1px solid var(--border-dark);
    }

    .matrix-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-top: 46px;
    }

    .matrix-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
      padding: 24px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-dark);
      border-left: 3px solid var(--re-red);
      border-radius: 2px;
      transition: all 0.25s ease;
    }

    .matrix-item:hover {
      border-color: var(--border-gold);
      transform: translateY(-3px);
    }

    .matrix-icon {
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

    .matrix-item h4 {
      font-family: 'Barlow', sans-serif;
      font-size: 17px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 6px;
    }

    .matrix-item p {
      font-size: 13.5px;
      line-height: 1.55;
      color: var(--silver-grey);
    }

    /* ================= 6. BOTTOM ACTION BANNER ================= */
    .services-cta-footer {
      padding: 75px 0;
      background: var(--bg-jet-black);
      text-align: center;
    }

    .cta-box-inner {
      max-width: 780px;
      margin: 0 auto;
    }

    .cta-btn-row {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 16px;
      margin-top: 28px;
    }

    .btn-gold-solid {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 30px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 14.5px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid var(--re-gold);
      transition: all 0.25s ease;
    }

    .btn-gold-solid:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .btn-red-outline {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 28px;
      background: transparent;
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid var(--border-gold);
      transition: all 0.25s ease;
    }

    .btn-red-outline:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
    }

    /* ================= RESPONSIVE & MOBILE PARALLAX FALLBACK ================= */
    @media (max-width: 1024px) {
      /* Smooth scroll fallback on iOS/Android touch devices where background-attachment: fixed stutters */
      .parallax-band {
        background-attachment: scroll;
      }

      .services-hero-grid,
      .castrol-spotlight-card {
        grid-template-columns: 1fr;
      }

      .safety-cards-grid,
      .matrix-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .promo-services-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .container-wrap {
        padding: 0 18px;
      }

      .services-hero {
        padding: 72px 0 60px;
      }

      .road-safety-section,
      .social-welfare-section,
      .brand-promo-section,
      .more-services-section {
        padding: 64px 0;
      }

      .welfare-row {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 20px;
      }

      .welfare-row.reverse .welfare-img-box {
        order: 1;
      }

      .welfare-row.reverse .welfare-text-box {
        order: 2;
      }

      .welfare-img-box {
        height: 250px;
      }

      .welfare-checklist {
        grid-template-columns: 1fr;
      }

      .parallax-band {
        min-height: 380px;
        padding: 60px 0;
      }

      .parallax-content-card {
        padding: 26px 22px;
      }

      .castrol-spotlight-card {
        padding: 24px 20px;
      }
    }

    @media (max-width: 576px) {
      .safety-cards-grid,
      .promo-services-grid,
      .matrix-grid {
        grid-template-columns: 1fr;
      }

      .promo-metrics {
        grid-template-columns: 1fr;
        gap: 10px;
      }

      .btn-gold-solid,
      .btn-red-outline {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <!-- ================= 1. SERVICES & MISSION HERO BANNER ================= -->
  <section class="services-hero" aria-label="Services and Road Safety Mission">
    <div class="container-wrap">
      <div class="services-hero-grid">
        <div data-aos="fade-right" data-aos-duration="800">
          <span class="section-kicker">Services, Safety &amp; Social Impact</span>
          <h1 class="section-title">
            RIDING FOR <span class="gold">ROAD SAFETY</span>, HUMANITY &amp; <span class="red">BRAND GROWTH</span>
          </h1>
          <p class="section-subtext">
            Milestone Riding Club goes far beyond weekend highway rides. As a Government of West Bengal registered riding society, we lead road safety awareness movements, serve underprivileged families across Bengal, and execute high-impact brand promotions featured alongside global leaders like Castrol.
          </p>
        </div>

        <div class="hero-highlight-box" data-aos="fade-left" data-aos-duration="800">
          <h3><i class="fa-solid fa-shield-halved"></i> Registered Social &amp; Rider Body</h3>
          <p>
            Headquartered in Arambagh, Hooghly with active chapters in Bankura and Durgapur, our club unites moto-vloggers and responsible riders to protect lives on highways and uplift local communities.
          </p>
          <div class="reg-mini-badge">
            <i class="fa-solid fa-certificate"></i>
            <span>WB Societies Act Reg. No. S0054250</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 2. ROAD SAFETY & RIDER DISCIPLINE (DESIGN 1: 6-CARD GRID) ================= -->
  <section class="road-safety-section" id="road-safety">
    <div class="container-wrap">
      <div class="safety-header" data-aos="fade-up">
        <span class="section-kicker">Zero-Compromise Highway Code</span>
        <h2 class="section-title">ROAD SAFETY <span class="gold">AWARENESS</span> &amp; RIDER TRAINING</h2>
        <p class="section-subtext">
          Every ride organized by Milestone Riding Club acts as a moving awareness campaign to educate young riders, commuters, and highway travelers on life-saving traffic discipline.
        </p>
      </div>

      <div class="safety-cards-grid">
        <div class="safety-card" data-aos="fade-up" data-aos-delay="100">
          <span class="safety-card-num">01</span>
          <div class="safety-icon-box"><i class="fa-solid fa-helmet-safety"></i></div>
          <h3>Helmet &amp; ATGATT Drives</h3>
          <p>Public awareness rallies and free helmet distribution campaigns encouraging ISI/DOT certified helmets and full protective riding gear for riders and pillions.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="180">
          <span class="safety-card-num">02</span>
          <div class="safety-icon-box"><i class="fa-solid fa-traffic-light"></i></div>
          <h3>Traffic Rule Education</h3>
          <p>Collaborating with local traffic authorities to educate school students and daily commuters on lane discipline, speed limits, and zebra-crossing safety.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="260">
          <span class="safety-card-num">03</span>
          <div class="safety-icon-box"><i class="fa-solid fa-hand-holding-heart"></i></div>
          <h3>No Drink &amp; Drive Campaigns</h3>
          <p>Highway pitstop awareness banners and moto-vlog public messages fighting intoxicated driving, mobile phone distraction, and reckless street racing.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="100">
          <span class="safety-card-num">04</span>
          <div class="safety-icon-box"><i class="fa-solid fa-route"></i></div>
          <h3>Staggered Group Riding</h3>
          <p>Strict road-captain lead and sweep formation protocols, standardized hand signals, and pre-ride T-CLOCS mechanical inspections before every tour.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="180">
          <span class="safety-card-num">05</span>
          <div class="safety-icon-box"><i class="fa-solid fa-kit-medical"></i></div>
          <h3>Highway First-Aid Response</h3>
          <p>Training riders in basic trauma care, emergency roadside assistance, and carrying medical first-aid kits during all district and interstate rides.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="260">
          <span class="safety-card-num">06</span>
          <div class="safety-icon-box"><i class="fa-solid fa-video"></i></div>
          <h3>Moto-Vlog Safety Outreach</h3>
          <p>Using our creators' digital reach to publish educational tutorials on defensive braking, wet-road riding, night visibility, and motorcycle maintenance.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FIXED PARALLAX IMAGE 1: HIGHWAY DISCIPLINE ================= -->
  <section class="parallax-band" style="background-image: url('Assets/bg1.png');">
    <div class="container-wrap parallax-inner">
      <div class="parallax-content-card" data-aos="fade-up" data-aos-duration="850">
        <span class="section-kicker">Discipline On Two Wheels</span>
        <h2 class="section-title">EVERY HELMET SAVES A <span class="gold">FAMILY</span></h2>
        <p>
          Whether riding 50 kilometers on a Sunday morning or 1,000 kilometers across state borders, Milestone Riding Club stands for zero rash riding, complete respect for fellow road users, and strict adherence to safety protocols.
        </p>
        <div class="parallax-tags">
          <span class="p-tag"><i class="fa-solid fa-check"></i> ISI / DOT Certified</span>
          <span class="p-tag"><i class="fa-solid fa-check"></i> Zero Rash Riding</span>
          <span class="p-tag"><i class="fa-solid fa-check"></i> Highway First-Aid</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 3. SOCIAL WELFARE & HUMANITY SERVICES (DESIGN 2: ALTERNATING FEATURE ROWS) ================= -->
  <section class="social-welfare-section" id="social-service">
    <div class="container-wrap">
      <div class="safety-header" data-aos="fade-up">
        <span class="section-kicker">Service Before Self</span>
        <h2 class="section-title">HUMANITY &amp; <span class="gold">COMMUNITY</span> WELFARE DRIVES</h2>
        <p class="section-subtext">
          True brotherhood is measured by how we stand beside people in need. Our members actively pool resources and ride into rural and urban pockets to deliver direct humanitarian support.
        </p>
      </div>

      <!-- Service Row 1: Blanket Distribution & Winter Relief -->
      <div class="welfare-row" data-aos="fade-up">
        <div class="welfare-img-box">
          <span class="welfare-badge">Winter Relief Drive</span>
          <img src="Assets/blanket.png" alt="Blanket Distribution and Helping Needy Families" />
        </div>
        <div class="welfare-text-box">
          <h3>BLANKET DISTRIBUTION &amp; <span>HELPING THE NEEDY</span></h3>
          <p>
            During harsh winter nights, our riders organize midnight and early-morning blanket distribution rides across railway stations, rural villages, and roadside shelters in Hooghly, Bankura, and Durgapur — providing warm blankets, winter clothing, and food packets directly to elderly and homeless individuals.
          </p>
          <ul class="welfare-checklist">
            <li><i class="fa-solid fa-circle-check"></i> Warm Blanket Distribution</li>
            <li><i class="fa-solid fa-circle-check"></i> Ration &amp; Food Packet Drives</li>
            <li><i class="fa-solid fa-circle-check"></i> Winter Clothing Assistance</li>
            <li><i class="fa-solid fa-circle-check"></i> Rural Village Outreach</li>
          </ul>
        </div>
      </div>

      <!-- Service Row 2: Support in Poor Sister's Wedding -->
      <div class="welfare-row reverse" data-aos="fade-up">
        <div class="welfare-img-box">
          <span class="welfare-badge">Dignity &amp; Family Support</span>
          <img src="Assets/wedding.png" alt="Supporting Underprivileged Sister Wedding" />
        </div>
        <div class="welfare-text-box">
          <h3>SUPPORT IN <span>POOR SISTER'S WEDDING</span></h3>
          <p>
            Standing together like an extended family, Milestone Riding Club extends financial aid, essential household gifts, marriage attire, and logistical support to underprivileged families struggling to arrange their daughter's or sister's wedding with dignity and joy.
          </p>
          <ul class="welfare-checklist">
            <li><i class="fa-solid fa-circle-check"></i> Financial &amp; Gift Assistance</li>
            <li><i class="fa-solid fa-circle-check"></i> Essential Household Items</li>
            <li><i class="fa-solid fa-circle-check"></i> Community Feast Support</li>
            <li><i class="fa-solid fa-circle-check"></i> Direct Family Verification</li>
          </ul>
        </div>
      </div>

      <!-- Service Row 3: Blood Donation & Disaster Relief -->
      <div class="welfare-row" data-aos="fade-up">
        <div class="welfare-img-box">
          <span class="welfare-badge">Emergency &amp; Health Care</span>
          <img src="Assets/donation.png" alt="Community Charity and Relief Work" />
        </div>
        <div class="welfare-text-box">
          <h3>BLOOD DONATION, EDUCATION &amp; <span>DISASTER RELIEF</span></h3>
          <p>
            From organizing voluntary blood donation camps and distributing school books to underprivileged children, to delivering emergency relief kits during floods and natural calamities — our riders respond rapidly whenever society calls.
          </p>
          <ul class="welfare-checklist">
            <li><i class="fa-solid fa-circle-check"></i> Voluntary Blood Donation</li>
            <li><i class="fa-solid fa-circle-check"></i> Books &amp; Stationery for Kids</li>
            <li><i class="fa-solid fa-circle-check"></i> Flood &amp; Crisis Relief</li>
            <li><i class="fa-solid fa-circle-check"></i> Tree Plantation Drives</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FIXED PARALLAX IMAGE 2: HUMANITY & BROTHERHOOD ================= -->
  <section class="parallax-band center-overlay" style="background-image: url('Assets/bg2.png');">
    <div class="container-wrap parallax-inner">
      <div class="parallax-content-card centered" data-aos="zoom-in" data-aos-duration="850">
        <span class="section-kicker">United By Purpose</span>
        <h2 class="section-title">MORE THAN A RIDING CLUB — <span class="gold">A SOCIAL MOVEMENT</span></h2>
        <p>
          Every kilometer we ride carries a responsibility toward society. Together with our members, well-wishers, and sponsors, we turn the passion for motorcycling into real-world hope for families in need.
        </p>
        <div class="parallax-tags">
          <span class="p-tag"><i class="fa-solid fa-heart"></i> Blanket Drives</span>
          <span class="p-tag"><i class="fa-solid fa-hands-holding-child"></i> Sister Wedding Aid</span>
          <span class="p-tag"><i class="fa-solid fa-droplet"></i> Blood Donation</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 4. BRAND COLLABORATIONS & CASTROL PROMOTION SHOWCASE (DESIGN 3) ================= -->
  <section class="brand-promo-section" id="brand-promotions">
    <div class="container-wrap">
      <div class="safety-header" data-aos="fade-up">
        <span class="section-kicker">Brand Activations &amp; Media Reach</span>
        <h2 class="section-title">FEATURED WITH <span class="gold">CASTROL</span> &amp; BUSINESS <span class="red">PROMOTIONS</span></h2>
        <p class="section-subtext">
          With a disciplined squad of active moto-vloggers, touring riders, and strong grassroots presence across West Bengal, Milestone Riding Club partners with automotive and lifestyle brands for authentic, high-visibility promotions.
        </p>
      </div>

      <!-- Featured Castrol Collaboration Card -->
      <div class="castrol-spotlight-card" data-aos="fade-up" data-aos-duration="850">
        <div>
          <span class="featured-ribbon">
            <i class="fa-solid fa-award"></i> Featured Brand Collaboration — Castrol
          </span>
          <h3>PROUDLY FEATURED IN <span>CASTROL</span> RIDER CAMPAIGN &amp; PROMOTIONS</h3>
          <p>
            Milestone Riding Club earned recognition through our featured association with <strong>Castrol</strong> — showcasing engine care awareness, long-distance touring reliability, and authentic biker storytelling. Our riders and moto-vloggers bring brands directly to thousands of passionate motorcyclists and local audiences both on-ground and across digital platforms.
          </p>

          <div class="promo-metrics">
            <div class="promo-metric">
              <strong>CASTROL</strong>
              <span>Featured Campaign</span>
            </div>
            <div class="promo-metric">
              <strong>MULTI-CITY</strong>
              <span>Bengal Roadshows</span>
            </div>
            <div class="promo-metric">
              <strong>VLOGGER</strong>
              <span>Digital Amplification</span>
            </div>
          </div>
        </div>

        <div class="castrol-media-box">
          <img src="Assets/castrol.png" alt="Motorcycle Engine Care and Castrol Brand Promotion Ride" />
          <div class="castrol-caption-bar">
            <span><i class="fa-solid fa-bolt"></i> Brand Activation &amp; Touring Showcase</span>
            <span>Bengal Chapter</span>
          </div>
        </div>
      </div>

      <!-- 4 Business & Brand Promotion Offerings -->
      <div class="promo-services-grid">
        <div class="promo-box" data-aos="fade-up" data-aos-delay="100">
          <i class="fa-solid fa-bullhorn"></i>
          <h4>Brand Roadshows</h4>
          <p>High-attention convoy rides, dealership launches, and branded rally activations across Arambagh, Bankura, and Durgapur.</p>
        </div>

        <div class="promo-box" data-aos="fade-up" data-aos-delay="180">
          <i class="fa-solid fa-clapperboard"></i>
          <h4>Moto-Vlog Reviews</h4>
          <p>Dedicated YouTube and Instagram video features reviewing lubricants, riding gear, helmets, tyres, and motorcycle accessories.</p>
        </div>

        <div class="promo-box" data-aos="fade-up" data-aos-delay="260">
          <i class="fa-solid fa-store"></i>
          <h4>Local Business Promo</h4>
          <p>Promotional group rides and social media coverage for cafes, automobile showrooms, service hubs, and regional brands.</p>
        </div>

        <div class="promo-box" data-aos="fade-up" data-aos-delay="340">
          <i class="fa-solid fa-handshake"></i>
          <h4>Event Sponsorships</h4>
          <p>Co-branded road safety awareness drives, charity events, and annual rider meets with prominent sponsor visibility.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FIXED PARALLAX IMAGE 3: BRANDS & CREATOR NETWORK ================= -->
  <section class="parallax-band" style="background-image: url(Assets/bg3.png);">
    <div class="container-wrap parallax-inner">
      <div class="parallax-content-card" data-aos="fade-right" data-aos-duration="850">
        <span class="section-kicker">Promote Your Brand With Riders</span>
        <h2 class="section-title">HIGH-IMPACT <span class="gold">ON-ROAD</span> &amp; DIGITAL VISIBILITY</h2>
        <p>
          Partner with Milestone Riding Club to connect your business with an engaged community of riders, creators, and families across West Bengal through credible storytelling and disciplined rallies.
        </p>
        <div class="parallax-tags">
          <span class="p-tag"><i class="fa-solid fa-star"></i> Castrol Featured</span>
          <span class="p-tag"><i class="fa-solid fa-video"></i> Creator Reels &amp; Vlogs</span>
          <span class="p-tag"><i class="fa-solid fa-flag-checkered"></i> Live Event Branding</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 5. MORE CLUB & RIDER FACILITIES (DESIGN 4: ICON MATRIX) ================= -->
  <section class="more-services-section">
    <div class="container-wrap">
      <div class="safety-header" data-aos="fade-up">
        <span class="section-kicker">Complete Rider Ecosystem</span>
        <h2 class="section-title">MORE <span class="gold">FACILITIES</span> WE PROVIDE</h2>
        <p class="section-subtext">
          Everything a motorcyclist, content creator, or community partner needs under one trusted riding club banner.
        </p>
      </div>

      <div class="matrix-grid">
        <div class="matrix-item" data-aos="fade-up" data-aos-delay="100">
          <div class="matrix-icon"><i class="fa-solid fa-wrench"></i></div>
          <div>
            <h4>DIY Mechanical Workshops</h4>
            <p>Hands-on training in puncture repair, chain lubrication, clutch cable checks, and pre-ride inspection.</p>
          </div>
        </div>

        <div class="matrix-item" data-aos="fade-up" data-aos-delay="160">
          <div class="matrix-icon"><i class="fa-solid fa-mug-hot"></i></div>
          <div>
            <h4>Sunday Breakfast Rides</h4>
            <p>Well-planned short-distance weekend rides designed to welcome new riders into safe group touring.</p>
          </div>
        </div>

        <div class="matrix-item" data-aos="fade-up" data-aos-delay="220">
          <div class="matrix-icon"><i class="fa-solid fa-mountain-sun"></i></div>
          <div>
            <h4>Long-Distance Expeditions</h4>
            <p>Multi-day interstate and hill tours with full route planning, backup support, and accommodation coordination.</p>
          </div>
        </div>

        <div class="matrix-item" data-aos="fade-up" data-aos-delay="100">
          <div class="matrix-icon"><i class="fa-solid fa-camera-retro"></i></div>
          <div>
            <h4>Creator Collaboration Hub</h4>
            <p>Rolling highway shots, camera-mount guidance, and cross-promotion for upcoming Bengal moto-vloggers.</p>
          </div>
        </div>

        <div class="matrix-item" data-aos="fade-up" data-aos-delay="160">
          <div class="matrix-icon"><i class="fa-solid fa-seedling"></i></div>
          <div>
            <h4>Green Highway Plantation</h4>
            <p>Tree plantation campaigns along state highways and rural school campuses to promote a cleaner environment.</p>
          </div>
        </div>

        <div class="matrix-item" data-aos="fade-up" data-aos-delay="220">
          <div class="matrix-icon"><i class="fa-solid fa-truck-medical"></i></div>
          <div>
            <h4>24/7 Rider SOS Network</h4>
            <p>Emergency breakdown and highway assistance network connecting riders across Hooghly, Bankura, and Durgapur.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FIXED PARALLAX IMAGE 4: JOIN OR PARTNER CTA ================= -->
  <section class="parallax-band center-overlay" style="background-image: url('Assets/bg4.png');">
    <div class="container-wrap parallax-inner">
      <div class="parallax-content-card centered" data-aos="fade-up" data-aos-duration="850">
        <span class="section-kicker">Ride • Serve • Collaborate</span>
        <h2 class="section-title">READY TO RIDE OR <span class="gold">PROMOTE YOUR BRAND</span> WITH US?</h2>
        <p>
          Join Milestone Riding Club as a disciplined rider, contribute to our upcoming blanket and wedding relief drives, or collaborate with us for your next brand campaign.
        </p>
        <div class="cta-btn-row">
          <a href="#register" class="btn-gold-solid">
            <i class="fa-solid fa-motorcycle"></i>
            <span>Join Milestone Riding Club</span>
          </a>
          <a href="#contact" class="btn-red-outline">
            <i class="fa-solid fa-handshake"></i>
            <span>Partner / Sponsor With Us</span>
          </a>
        </div>
      </div>
    </div>
  </section>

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