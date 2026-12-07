<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Milestone Riding Club - Hero</title>

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    :root {
      --bg-jet-black: #0a0a0a;
      --bg-slate-charcoal: #222222;
      --re-red: #d31e24;
      --re-gold: #cfa334;
      --pure-white: #ffffff;
      --silver-grey: #c4c4c4;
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

    /* ================= HERO SECTION (STRICT 80VH DESKTOP / 60VH MOBILE) ================= */
    .rider-hero-section {
      position: relative;
      width: 100%;
      max-width: 100%;
      height: 80vh;
      min-height: 480px;
      max-height: 80vh;
      overflow: hidden;
      background-color: var(--bg-jet-black);
      border-bottom: 2px solid var(--border-gold);
    }

    .hero-slides-wrapper {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .hero-slide {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
      z-index: 1;
    }

    .hero-slide.active {
      opacity: 1;
      visibility: visible;
      z-index: 2;
    }

    /* Moto Vlogger Background Image */
    .hero-slide-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      transform: scale(1);
      transition: transform 6s ease-out;
    }

    .hero-slide.active .hero-slide-bg {
      transform: scale(1.06);
    }

    /* Clean Cinematic Dark Overlay */
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        90deg,
        rgba(10, 10, 10, 0.92) 0%,
        rgba(10, 10, 10, 0.72) 55%,
        rgba(10, 10, 10, 0.35) 100%
      );
      z-index: 2;
    }

    /* Content Container */
    .hero-container {
      position: relative;
      z-index: 5;
      width: 100%;
      max-width: 1320px;
      height: 100%;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      align-items: center;
    }

    .hero-content {
      max-width: 640px;
      transform: translateY(18px);
      opacity: 0;
      transition: transform 0.6s ease 0.15s, opacity 0.6s ease 0.15s;
    }

    .hero-slide.active .hero-content {
      transform: translateY(0);
      opacity: 1;
    }

    .hero-tag {
      display: inline-block;
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--re-gold);
      border-left: 3px solid var(--re-red);
      padding-left: 12px;
      margin-bottom: 14px;
    }

    .hero-title {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(34px, 5vw, 62px);
      font-weight: 900;
      line-height: 1.05;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 16px;
    }

    .hero-title span {
      color: var(--re-gold);
    }

    .hero-desc {
      font-size: clamp(14.5px, 1.15vw, 17px);
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 30px;
      max-width: 540px;
    }

    /* Clean Primary & Secondary Buttons */
    .hero-btn-group {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 13px 28px;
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

    .btn-primary:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 13px 26px;
      background: transparent;
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      text-decoration: none;
      border-radius: 2px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      transition: all 0.25s ease;
    }

    .btn-outline:hover {
      border-color: var(--re-gold);
      color: var(--re-gold);
    }

    /* ================= MINIMAL CAROUSEL INDICATORS ================= */
    .hero-indicators {
      position: absolute;
      bottom: 24px;
      left: 0;
      right: 0;
      z-index: 10;
    }

    .hero-indicators-inner {
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hero-dot {
      width: 32px;
      height: 3px;
      background: rgba(255, 255, 255, 0.28);
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .hero-dot.active {
      width: 54px;
      background: var(--re-gold);
    }

    /* ================= RESPONSIVE (MOBILE 60VH) ================= */
    @media (max-width: 768px) {
      .rider-hero-section {
        height: 60vh;
        min-height: 60vh;
        max-height: 60vh;
      }

      .hero-overlay {
        background: linear-gradient(
          180deg,
          rgba(10, 10, 10, 0.75) 0%,
          rgba(10, 10, 10, 0.88) 70%,
          rgba(10, 10, 10, 0.96) 100%
        );
      }

      .hero-container,
      .hero-indicators-inner {
        padding: 0 18px;
      }

      .hero-tag {
        font-size: 11px;
        letter-spacing: 2px;
        margin-bottom: 10px;
      }

      .hero-title {
        font-size: clamp(26px, 7.5vw, 36px);
        margin-bottom: 10px;
      }

      .hero-desc {
        font-size: 13.5px;
        line-height: 1.5;
        margin-bottom: 18px;
      }

      .hero-btn-group {
        gap: 10px;
      }

      .btn-primary,
      .btn-outline {
        padding: 10px 18px;
        font-size: 12.5px;
      }

      .hero-indicators {
        bottom: 14px;
      }
    }
  </style>
</head>
<body>

  <!-- ================= MILESTONE RIDING CLUB HERO ================= -->
  <section class="rider-hero-section" id="home" aria-label="Milestone Riding Club Hero">
    <div class="hero-slides-wrapper">

      <!-- SLIDE 1 -->
      <article class="hero-slide active">
        <div class="hero-slide-bg" style="background-image: url('Assets/hero2.png');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-container">
          <div class="hero-content">
            <span class="hero-tag">Milestone Riding Club</span>
            <h1 class="hero-title">RIDE WITH <span>PASSION</span> &amp; BROTHERHOOD</h1>
            <p class="hero-desc">
              A united community of moto-vloggers and touring riders sharing highway experiences, riding knowledge, and disciplined group expeditions.
            </p>
            <div class="hero-btn-group">
              <a href="#register" class="btn-primary">Join The Club</a>
              <a href="#about" class="btn-outline">Learn More</a>
            </div>
          </div>
        </div>
      </article>

      <!-- SLIDE 2 -->
      <article class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('Assets/hero1.png');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-container">
          <div class="hero-content">
            <span class="hero-tag">Road Safety First</span>
            <h2 class="hero-title">CHAMPIONING <span>SAFE RIDING</span> AWARENESS</h2>
            <p class="hero-desc">
              Promoting certified riding gear, defensive highway habits, and road safety awareness for every motorcyclist on every journey.
            </p>
            <div class="hero-btn-group">
              <a href="#register" class="btn-primary">Join The Club</a>
              <a href="#gallery" class="btn-outline">View Gallery</a>
            </div>
          </div>
        </div>
      </article>

      <!-- SLIDE 3 -->
      <article class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('Assets/hero4.png');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-container">
          <div class="hero-content">
            <span class="hero-tag">Rider Mentorship</span>
            <h2 class="hero-title">MASTER YOUR <span>MACHINE</span> &amp; SKILLS</h2>
            <p class="hero-desc">
              Practical riding techniques, pre-ride bike inspection guidance, and hands-on touring knowledge led by experienced road captains.
            </p>
            <div class="hero-btn-group">
              <a href="#our-team" class="btn-primary">Meet Our Team</a>
              <a href="#contact" class="btn-outline">Get In Touch</a>
            </div>
          </div>
        </div>
      </article>

      <!-- SLIDE 4 -->
      <article class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('Assets/hero5.png');"></div>
        <div class="hero-overlay"></div>
        <div class="hero-container">
          <div class="hero-content">
            <span class="hero-tag">Moto-Vlogger Community</span>
            <h2 class="hero-title">CAPTURE EVERY <span>MILE</span> ON THE ROAD</h2>
            <p class="hero-desc">
              Collaborate with fellow moto-vloggers, document scenic Bengal routes, and share authentic riding stories with the world.
            </p>
            <div class="hero-btn-group">
              <a href="#register" class="btn-primary">Register Now</a>
              <a href="#gallery" class="btn-outline">Ride Memories</a>
            </div>
          </div>
        </div>
      </article>

    </div>

    <!-- Minimal Slide Indicators -->
    <div class="hero-indicators">
      <div class="hero-indicators-inner">
        <button class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
        <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
        <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
        <button class="hero-dot" data-slide="3" aria-label="Slide 4"></button>
      </div>
    </div>
  </section>

  <script>
    (function () {
      const slides = document.querySelectorAll('.hero-slide');
      const dots = document.querySelectorAll('.hero-dot');
      let currentIndex = 0;

      function goToSlide(index) {
        currentIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('active', i === currentIndex));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === currentIndex));
      }

      dots.forEach((dot) => {
        dot.addEventListener('click', () => {
          goToSlide(parseInt(dot.getAttribute('data-slide'), 10));
        });
      });

      setInterval(() => {
        goToSlide(currentIndex + 1);
      }, 4500);
    })();
  </script>

</body>
</html>