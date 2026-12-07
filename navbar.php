<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Milestone Riding Club</title>

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    :root {
      --mrc-jet-black: #0a0a0a;
      --mrc-slate: #222222;
      --mrc-graphite: #2c2c2c;
      --mrc-red: #d31e24;
      --mrc-gold: #cfa334;
      --mrc-white: #ffffff;
      --mrc-silver: #b8b8b8;
      --mrc-border-dark: rgba(255, 255, 255, 0.08);
      --mrc-border-gold: rgba(207, 163, 52, 0.45);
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

    /* ================= TOP UTILITY BAR (NOT STICKY) ================= */
    .mrc-top-strip {
      background-color: var(--mrc-slate) !important;
      border-bottom: 1px solid var(--mrc-border-dark) !important;
      font-size: 12.5px !important;
      color: var(--mrc-silver) !important;
      position: relative !important;
      z-index: 1031 !important;
    }

    .mrc-top-strip-inner {
      min-height: 40px !important;
      padding: 5px 0 !important;
      max-width: 1320px !important;
    }

    .mrc-top-link {
      color: var(--mrc-silver) !important;
      text-decoration: none !important;
      font-weight: 500 !important;
      font-family: 'Inter', sans-serif !important;
      transition: color 0.2s ease !important;
    }

    .mrc-top-link i {
      color: var(--mrc-gold) !important;
      font-size: 12px !important;
    }

    .mrc-top-link:hover {
      color: var(--mrc-white) !important;
    }

    .mrc-top-sep {
      width: 1px !important;
      height: 13px !important;
      background: rgba(255, 255, 255, 0.14) !important;
      display: inline-block !important;
    }

    .mrc-social-btn {
      width: 28px !important;
      height: 28px !important;
      background: var(--mrc-graphite) !important;
      border: 1px solid var(--mrc-border-dark) !important;
      border-radius: 2px !important;
      color: var(--mrc-white) !important;
      text-decoration: none !important;
      font-size: 12.5px !important;
      transition: all 0.2s ease !important;
    }

    .mrc-social-btn:hover {
      background: var(--mrc-gold) !important;
      border-color: var(--mrc-gold) !important;
      color: var(--mrc-jet-black) !important;
      transform: translateY(-1px) !important;
    }

    /* ================= ONLY MAIN HEADER STICKY ================= */
    .mrc-main-header-sticky {
      position: -webkit-sticky !important;
      position: sticky !important;
      top: 0px !important;
      left: 0px !important;
      right: 0px !important;
      width: 100% !important;
      z-index: 99999 !important;
      background-color: var(--mrc-jet-black) !important;
      border-bottom: 1px solid var(--mrc-border-dark) !important;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.75) !important;
      transition: box-shadow 0.25s ease, border-color 0.25s ease !important;
    }

    /* Bulletproof Fixed Fallback when Scrolled (Bypassing html/body overflow-x:hidden) */
    .mrc-main-header-sticky.mrc-is-fixed {
      position: fixed !important;
      top: 0px !important;
      left: 0px !important;
      width: 100% !important;
      z-index: 99999 !important;
      border-bottom: 1px solid var(--mrc-border-gold) !important;
      box-shadow: 0 14px 36px rgba(0, 0, 0, 0.94) !important;
    }

    .mrc-main-header-inner {
      max-width: 1320px !important;
      min-height: 76px !important;
    }

    /* Brand Logo + Text */
    .mrc-brand-wrap {
      text-decoration: none !important;
    }

    .mrc-logo-frame {
      width: 50px !important;
      height: 50px !important;
      background: var(--mrc-slate) !important;
      border: 1.5px solid var(--mrc-gold) !important;
      border-radius: 2px !important;
      padding: 4px !important;
      overflow: hidden !important;
      transition: border-color 0.2s ease, transform 0.2s ease !important;
    }

    .mrc-brand-wrap:hover .mrc-logo-frame {
      border-color: var(--mrc-red) !important;
      transform: scale(1.02) !important;
    }

    .mrc-logo-frame img {
      width: 100% !important;
      height: 100% !important;
      object-fit: contain !important;
    }

    .mrc-brand-title {
      font-family: 'Barlow', sans-serif !important;
      font-size: 25px !important;
      font-weight: 900 !important;
      letter-spacing: 1.4px !important;
      text-transform: uppercase !important;
      color: var(--mrc-red) !important;
      line-height: 1.05 !important;
    }

    .mrc-brand-title span {
      color: var(--mrc-white) !important;
    }

    .mrc-brand-tagline {
      font-family: 'Barlow', sans-serif !important;
      font-size: 11px !important;
      font-weight: 700 !important;
      letter-spacing: 3.2px !important;
      text-transform: uppercase !important;
      color: var(--mrc-gold) !important;
      margin-top: 4px !important;
      line-height: 1.05 !important;
    }

    .mrc-brand-tagline::before {
      content: "" !important;
      display: inline-block !important;
      width: 14px !important;
      height: 2px !important;
      background: var(--mrc-red) !important;
    }

    /* Desktop Menu Links */
    .mrc-menu-list .mrc-menu-anchor {
      position: relative !important;
      padding: 10px 15px !important;
      font-family: 'Barlow', sans-serif !important;
      font-size: 14.5px !important;
      font-weight: 700 !important;
      letter-spacing: 0.7px !important;
      text-transform: uppercase !important;
      color: var(--mrc-white) !important;
      text-decoration: none !important;
      transition: color 0.2s ease !important;
    }

    .mrc-menu-list .mrc-menu-anchor::after {
      content: "" !important;
      position: absolute !important;
      left: 15px !important;
      right: 15px !important;
      bottom: 4px !important;
      height: 2px !important;
      background: var(--mrc-gold) !important;
      transform: scaleX(0) !important;
      transform-origin: left !important;
      transition: transform 0.25s ease !important;
    }

    .mrc-menu-list .mrc-menu-anchor:hover,
    .mrc-menu-list .mrc-menu-anchor:focus {
      color: var(--mrc-gold) !important;
    }

    .mrc-menu-list .mrc-menu-anchor:hover::after {
      transform: scaleX(1) !important;
    }

    .mrc-menu-list .mrc-menu-anchor.mrc-active {
      color: var(--mrc-gold) !important;
    }

    .mrc-menu-list .mrc-menu-anchor.mrc-active::after {
      transform: scaleX(1) !important;
      background: var(--mrc-red) !important;
    }

    /* Register CTA Button */
    .mrc-cta-register {
      padding: 11px 22px !important;
      background: var(--mrc-gold) !important;
      color: var(--mrc-jet-black) !important;
      font-family: 'Barlow', sans-serif !important;
      font-size: 14px !important;
      font-weight: 800 !important;
      letter-spacing: 1px !important;
      text-transform: uppercase !important;
      text-decoration: none !important;
      border-radius: 2px !important;
      border: 1px solid var(--mrc-gold) !important;
      transition: all 0.2s ease !important;
      white-space: nowrap !important;
    }

    .mrc-cta-register i {
      color: var(--mrc-jet-black) !important;
      transition: color 0.2s ease !important;
    }

    .mrc-cta-register:hover {
      background: var(--mrc-red) !important;
      color: var(--mrc-white) !important;
      border-color: var(--mrc-red) !important;
      transform: translateY(-1px) !important;
    }

    .mrc-cta-register:hover i {
      color: var(--mrc-white) !important;
    }

    /* Mobile Hamburger Button */
    .mrc-burger-btn {
      width: 42px !important;
      height: 42px !important;
      background: var(--mrc-slate) !important;
      border: 1px solid var(--mrc-border-gold) !important;
      border-radius: 2px !important;
      color: var(--mrc-gold) !important;
      font-size: 18px !important;
      transition: all 0.2s ease !important;
    }

    .mrc-burger-btn:hover,
    .mrc-burger-btn:focus {
      background: var(--mrc-gold) !important;
      color: var(--mrc-jet-black) !important;
      box-shadow: none !important;
    }

    /* Mobile Drawer */
    .mrc-mobile-panel {
      background: var(--mrc-slate) !important;
      border-top: 1px solid var(--mrc-border-dark) !important;
      border-bottom: 2px solid var(--mrc-gold) !important;
      padding: 18px 20px 24px !important;
      max-height: calc(100vh - 68px) !important;
      overflow-y: auto !important;
    }

    .mrc-mobile-links .mrc-menu-anchor {
      padding: 12px 14px !important;
      background: var(--mrc-jet-black) !important;
      border-left: 3px solid transparent !important;
      color: var(--mrc-white) !important;
      font-family: 'Barlow', sans-serif !important;
      font-size: 15px !important;
      font-weight: 700 !important;
      letter-spacing: 0.8px !important;
      text-transform: uppercase !important;
      text-decoration: none !important;
      transition: all 0.2s ease !important;
    }

    .mrc-mobile-links .mrc-menu-anchor:hover,
    .mrc-mobile-links .mrc-menu-anchor.mrc-active {
      border-left-color: var(--mrc-red) !important;
      color: var(--mrc-gold) !important;
    }

    .mrc-mobile-contact {
      border-top: 1px solid var(--mrc-border-dark) !important;
      padding-top: 14px !important;
      font-size: 12.5px !important;
    }

    @media (max-width: 1080px) {
      .mrc-menu-list .mrc-menu-anchor {
        padding: 10px 10px !important;
        font-size: 13.5px !important;
      }
    }

    @media (max-width: 991.98px) {
      .mrc-main-header-inner {
        min-height: 68px !important;
      }

      .mrc-brand-title {
        font-size: 22px !important;
      }
    }

    @media (max-width: 400px) {
      .mrc-logo-frame {
        width: 44px !important;
        height: 44px !important;
      }

      .mrc-brand-title {
        font-size: 19px !important;
      }

      .mrc-brand-tagline {
        font-size: 10px !important;
        letter-spacing: 2px !important;
      }
    }
  </style>
</head>
<body>

  <!-- ================= TOP UTILITY BAR (SCROLLS AWAY NORMALLY) ================= -->
  <div class="mrc-top-strip d-none d-lg-block" id="mrcTopUtilityBar" style="background-color: #222222 !important; border-bottom: 1px solid rgba(255,255,255,0.08) !important; position: relative !important; z-index: 1031 !important;">
    <div class="container-xl px-3 px-md-4 mrc-top-strip-inner d-flex align-items-center justify-content-between flex-wrap gap-2">
      
      <!-- Left: Contact Details & Address -->
      <div class="d-flex align-items-center flex-wrap gap-3">
        <a href="mailto:Milestoneclub296@gmail.com" class="mrc-top-link d-inline-flex align-items-center gap-2">
          <i class="fa-solid fa-envelope"></i>
          <span>Milestoneclub296@gmail.com</span>
        </a>

        <span class="mrc-top-sep"></span>

        <a href="tel:+917890961761" class="mrc-top-link d-inline-flex align-items-center gap-2">
          <i class="fa-solid fa-phone"></i>
          <span>+91 7890961761</span>
        </a>

        <span class="mrc-top-sep"></span>

        <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="mrc-top-link d-inline-flex align-items-center gap-2" title="View Club Location on Google Maps">
          <i class="fa-solid fa-location-dot"></i>
          <span>ARAMBAGH, BANKURA, DURGAPUR</span>
        </a>
      </div>

      <!-- Right: Icon-Only Social Media & Map Links -->
      <div class="d-flex align-items-center gap-2">
        <a href="https://www.facebook.com/share/1fC1dXSkVL/" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Facebook Page" title="Facebook Page">
          <i class="fa-brands fa-facebook-f"></i>
        </a>

        <a href="https://www.facebook.com/share/g/1FXEdnTDYR/" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Facebook Group" title="Facebook Group">
          <i class="fa-solid fa-users"></i>
        </a>

        <a href="https://www.instagram.com/bengal_riders_meet?evlk=bTNvMDhvdXd6bGVi" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Instagram" title="Instagram">
          <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Google Maps Location" title="Club Google Location">
          <i class="fa-solid fa-map-location-dot"></i>
        </a>
      </div>

    </div>
  </div>

  <!-- ================= SPACER TO PREVENT JUMP WHEN HEADER FIXES ================= -->
  <div id="mrcHeaderSpacer" style="display: none !important; width: 100% !important;"></div>

  <!-- ================= ONLY MAIN HEADER STICKY ================= -->
  <header class="mrc-main-header-sticky" id="mrcStickyMainHeader" style="position: -webkit-sticky !important; position: sticky !important; top: 0px !important; left: 0px !important; width: 100% !important; z-index: 99999 !important; background-color: #0a0a0a !important;">
    <nav class="navbar navbar-expand-lg p-0" style="background-color: #0a0a0a !important; width: 100% !important;" aria-label="Main Navigation">
      <div class="container-xl px-3 px-md-4 mrc-main-header-inner d-flex align-items-center justify-content-between">
        
        <!-- Brand Logo + Name + Slogan -->
        <a href="index" class="navbar-brand mrc-brand-wrap d-flex align-items-center gap-3 m-0 p-0">
          <div class="mrc-logo-frame d-flex align-items-center justify-content-center">
            <img src="Assets/icon.png" alt="Milestone Riding Club Logo" />
          </div>
          <div class="d-flex flex-column">
            <span class="mrc-brand-title">MILE<span>STONE</span></span>
            <span class="mrc-brand-tagline d-flex align-items-center gap-2">Riding Club</span>
          </div>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="d-none d-lg-flex align-items-center justify-content-center flex-grow-1">
          <ul class="navbar-nav mrc-menu-list flex-row gap-1">
            <li class="nav-item">
              <a href="index" class="nav-link mrc-menu-anchor mrc-active">Home</a>
            </li>
            <li class="nav-item">
              <a href="about" class="nav-link mrc-menu-anchor">About</a>
            </li>
            <li class="nav-item">
              <a href="our-team" class="nav-link mrc-menu-anchor">Our Team</a>
            </li>
            <li class="nav-item">
              <a href="gallery" class="nav-link mrc-menu-anchor">Gallery</a>
            </li>
            <li class="nav-item">
              <a href="contact" class="nav-link mrc-menu-anchor">Contact</a>
            </li>
          </ul>
        </div>

        <!-- CTA & Mobile Bootstrap Toggler -->
        <div class="d-flex align-items-center gap-2">
          <a href="register" class="mrc-cta-register d-none d-lg-inline-flex align-items-center gap-2">
            <i class="fa-solid fa-motorcycle"></i>
            <span>Register Now</span>
          </a>

          <button class="navbar-toggler mrc-burger-btn d-inline-flex d-lg-none align-items-center justify-content-center p-0" type="button" data-bs-toggle="collapse" data-bs-target="#mrcMobileDrawer" aria-controls="mrcMobileDrawer" aria-expanded="false" aria-label="Toggle Menu">
            <i class="fa-solid fa-bars" id="mrcBurgerIcon"></i>
          </button>
        </div>

      </div>

      <!-- Mobile Responsive Collapse Drawer -->
      <div class="collapse w-100 d-lg-none" id="mrcMobileDrawer">
        <div class="mrc-mobile-panel">
          <ul class="navbar-nav mrc-mobile-links d-flex flex-column gap-1 mb-3">
            <li class="nav-item">
              <a href="#home" class="nav-link mrc-menu-anchor mrc-active d-flex align-items-center justify-content-between">
                <span>Home</span> <i class="fa-solid fa-chevron-right"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="about" class="nav-link mrc-menu-anchor d-flex align-items-center justify-content-between">
                <span>About</span> <i class="fa-solid fa-chevron-right"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="our-team" class="nav-link mrc-menu-anchor d-flex align-items-center justify-content-between">
                <span>Our Team</span> <i class="fa-solid fa-chevron-right"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="gallery" class="nav-link mrc-menu-anchor d-flex align-items-center justify-content-between">
                <span>Gallery</span> <i class="fa-solid fa-chevron-right"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="contact" class="nav-link mrc-menu-anchor d-flex align-items-center justify-content-between">
                <span>Contact</span> <i class="fa-solid fa-chevron-right"></i>
              </a>
            </li>
          </ul>

          <div class="mb-3">
            <a href="register" class="mrc-cta-register d-flex align-items-center justify-content-center gap-2 w-100 py-2">
              <i class="fa-solid fa-motorcycle"></i>
              <span>Register Now</span>
            </a>
          </div>

          <div class="mrc-mobile-contact d-flex flex-column gap-2">
            <a href="mailto:Milestoneclub296@gmail.com" class="mrc-top-link d-inline-flex align-items-center gap-2">
              <i class="fa-solid fa-envelope"></i>
              <span>Milestoneclub296@gmail.com</span>
            </a>

            <a href="tel:+917890961761" class="mrc-top-link d-inline-flex align-items-center gap-2">
              <i class="fa-solid fa-phone"></i>
              <span>+91 7890961761</span>
            </a>

            <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="mrc-top-link d-inline-flex align-items-center gap-2">
              <i class="fa-solid fa-location-dot"></i>
              <span>ARAMBAGH, BANKURA, DURGAPUR</span>
            </a>

            <!-- Icon-Only Social Icons on Mobile Drawer -->
            <div class="d-flex align-items-center gap-2 mt-2">
              <a href="https://www.facebook.com/share/1fC1dXSkVL/" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Facebook Page" title="Facebook Page">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="https://www.facebook.com/share/g/1FXEdnTDYR/" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Facebook Group" title="Facebook Group">
                <i class="fa-solid fa-users"></i>
              </a>
              <a href="https://www.instagram.com/bengal_riders_meet?evlk=bTNvMDhvdXd6bGVi" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Instagram" title="Instagram">
                <i class="fa-brands fa-instagram"></i>
              </a>
              <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="mrc-social-btn d-inline-flex align-items-center justify-content-center" aria-label="Google Maps Location" title="Club Google Location">
                <i class="fa-solid fa-map-location-dot"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    (function () {
      const mrcTopBar = document.getElementById('mrcTopUtilityBar');
      const mrcHeader = document.getElementById('mrcStickyMainHeader');
      const mrcSpacer = document.getElementById('mrcHeaderSpacer');
      const mrcDrawer = document.getElementById('mrcMobileDrawer');
      const mrcBurgerIcon = document.getElementById('mrcBurgerIcon');
      const mrcLinks = document.querySelectorAll('.mrc-menu-anchor');

      // Sync Hamburger Icon with Bootstrap Collapse
      if (mrcDrawer && mrcBurgerIcon) {
        mrcDrawer.addEventListener('show.bs.collapse', function () {
          mrcBurgerIcon.className = 'fa-solid fa-xmark';
        });
        mrcDrawer.addEventListener('hide.bs.collapse', function () {
          mrcBurgerIcon.className = 'fa-solid fa-bars';
        });
      }

      // Active Nav Link & Auto-Close Mobile Menu
      mrcLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          const href = link.getAttribute('href');
          mrcLinks.forEach(function (item) {
            item.classList.toggle('mrc-active', item.getAttribute('href') === href);
          });

          if (mrcDrawer) {
            const bsCollapse = bootstrap.Collapse.getInstance(mrcDrawer);
            if (bsCollapse) {
              bsCollapse.hide();
            }
          }
        });
      });

      // Force Only Main Header Sticky Even When Other Files Set overflow-x: hidden on html/body
      function handleStickyMainHeader() {
        const topBarHeight = (mrcTopBar && window.getComputedStyle(mrcTopBar).display !== 'none')
          ? mrcTopBar.offsetHeight
          : 0;

        if (window.scrollY > topBarHeight) {
          if (!mrcHeader.classList.contains('mrc-is-fixed')) {
            mrcSpacer.style.setProperty('height', mrcHeader.offsetHeight + 'px', 'important');
            mrcSpacer.style.setProperty('display', 'block', 'important');
            mrcHeader.classList.add('mrc-is-fixed');
            mrcHeader.style.setProperty('position', 'fixed', 'important');
            mrcHeader.style.setProperty('top', '0px', 'important');
            mrcHeader.style.setProperty('left', '0px', 'important');
            mrcHeader.style.setProperty('width', '100%', 'important');
            mrcHeader.style.setProperty('z-index', '99999', 'important');
          }
        } else {
          if (mrcHeader.classList.contains('mrc-is-fixed')) {
            mrcHeader.classList.remove('mrc-is-fixed');
            mrcSpacer.style.setProperty('display', 'none', 'important');
            mrcHeader.style.setProperty('position', 'sticky', 'important');
            mrcHeader.style.setProperty('top', '0px', 'important');
          }
        }
      }

      window.addEventListener('scroll', handleStickyMainHeader, { passive: true });
      window.addEventListener('resize', handleStickyMainHeader);
      handleStickyMainHeader();
    })();
  </script>

</body>
</html>