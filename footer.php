<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Footer - Milestone Riding Club</title>

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    :root {
      --bg-jet-black: #0a0a0a;
      --bg-slate-charcoal: #181818;
      --bg-graphite: #222222;
      --re-red: #d31e24;
      --re-gold: #cfa334;
      --pure-white: #ffffff;
      --silver-grey: #b8b8b8;
      --border-dark: rgba(255, 255, 255, 0.09);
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

    /* ================= MILESTONE RIDING CLUB FOOTER ================= */
    .rider-footer {
      position: relative;
      width: 100%;
      max-width: 100%;
      overflow-x: hidden;
      background-color: var(--bg-jet-black);
      background-image: linear-gradient(
          180deg,
          rgba(10, 10, 10, 0.94) 0%,
          rgba(10, 10, 10, 0.90) 55%,
          rgba(10, 10, 10, 0.97) 100%
        ),
        url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      border-top: 2px solid var(--border-gold);
      color: var(--silver-grey);
    }

    .rider-footer::before {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 15% 20%, rgba(207, 163, 52, 0.08), transparent 45%),
                  radial-gradient(circle at 85% 80%, rgba(211, 30, 36, 0.08), transparent 45%);
      pointer-events: none;
    }

    .footer-container {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Top Footer Main Grid */
    .footer-main {
      padding: 72px 0 54px;
      display: grid;
      grid-template-columns: 1.3fr 0.8fr 1.05fr 1.15fr;
      gap: 40px;
    }

    /* Column 1: Brand Logo & Short About */
    .footer-brand-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      margin-bottom: 18px;
    }

    .footer-logo-box {
      width: 56px;
      height: 56px;
      flex-shrink: 0;
      background: var(--bg-slate-charcoal);
      border: 1.5px solid var(--re-gold);
      border-radius: 2px;
      padding: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .footer-logo-box img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }

    .footer-brand-title {
      font-family: 'Barlow', sans-serif;
      font-size: 25px;
      font-weight: 900;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--re-red);
      line-height: 1.05;
    }

    .footer-brand-title span {
      color: var(--pure-white);
    }

    .footer-brand-sub {
      display: flex;
      align-items: center;
      gap: 6px;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-top: 4px;
    }

    .footer-brand-sub::before {
      content: "";
      width: 14px;
      height: 2px;
      background: var(--re-red);
      display: inline-block;
    }

    .footer-about-text {
      font-size: 14px;
      line-height: 1.7;
      color: var(--silver-grey);
      margin-bottom: 16px;
    }

    .footer-reg-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      background: rgba(24, 24, 24, 0.9);
      border: 1px solid var(--border-gold);
      border-left: 3px solid var(--re-red);
      border-radius: 2px;
      font-family: 'Barlow', sans-serif;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 20px;
    }

    /* Social Media Icons */
    .footer-socials {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .footer-social-link {
      width: 38px;
      height: 38px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-dark);
      border-radius: 2px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: var(--pure-white);
      font-size: 15px;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .footer-social-link:hover {
      background: var(--re-gold);
      border-color: var(--re-gold);
      color: var(--bg-jet-black);
      transform: translateY(-2px);
    }

    /* Footer Column Headings */
    .footer-col-heading {
      position: relative;
      font-family: 'Barlow', sans-serif;
      font-size: 18px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--pure-white);
      padding-bottom: 12px;
      margin-bottom: 22px;
    }

    .footer-col-heading::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 42px;
      height: 2px;
      background: var(--re-red);
    }

    .footer-col-heading::before {
      content: "";
      position: absolute;
      left: 48px;
      bottom: 0;
      width: 14px;
      height: 2px;
      background: var(--re-gold);
    }

    /* Column 2: Quick Links */
    .footer-links-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 11px;
    }

    .footer-links-list a {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      font-size: 14px;
      font-weight: 500;
      color: var(--silver-grey);
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .footer-links-list a i {
      font-size: 11px;
      color: var(--re-gold);
      transition: transform 0.2s ease;
    }

    .footer-links-list a:hover {
      color: var(--re-gold);
      transform: translateX(4px);
    }

    /* Column 3: Contact Information */
    .footer-contact-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .footer-contact-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .contact-icon-box {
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
      font-size: 13.5px;
      margin-top: 2px;
    }

    .contact-detail span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1.4px;
      text-transform: uppercase;
      color: #8f8f8f;
      margin-bottom: 2px;
    }

    .contact-detail a,
    .contact-detail p {
      font-size: 13.5px;
      line-height: 1.5;
      color: var(--pure-white);
      text-decoration: none;
      transition: color 0.2s ease;
      word-break: break-word;
    }

    .contact-detail a:hover {
      color: var(--re-gold);
    }

    /* Column 4: Email Subscribe Box */
    .subscribe-desc {
      font-size: 13.5px;
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 18px;
    }

    .subscribe-form {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .subscribe-input-group {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
    }

    .subscribe-input-group i {
      position: absolute;
      left: 14px;
      color: var(--re-gold);
      font-size: 14px;
      pointer-events: none;
    }

    .subscribe-input {
      width: 100%;
      height: 46px;
      padding: 0 14px 0 40px;
      background: rgba(24, 24, 24, 0.95);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
      font-size: 13.5px;
      outline: none;
      transition: border-color 0.25s ease;
    }

    .subscribe-input::placeholder {
      color: #8a8a8a;
    }

    .subscribe-input:focus {
      border-color: var(--re-red);
    }

    .btn-subscribe {
      width: 100%;
      height: 44px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      border: 1px solid var(--re-gold);
      border-radius: 2px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.25s ease;
    }

    .btn-subscribe:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .subscribe-feedback {
      display: none;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--re-gold);
      padding-top: 4px;
    }

    /* ================= BOTTOM COPYRIGHT STRIP ================= */
    .footer-bottom {
      position: relative;
      z-index: 2;
      background: rgba(10, 10, 10, 0.95);
      border-top: 1px solid var(--border-dark);
      padding: 18px 0;
    }

    .footer-bottom-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      font-size: 13px;
      color: #9a9a9a;
    }

    .footer-bottom-inner strong {
      color: var(--re-gold);
      font-weight: 700;
    }

    .footer-bottom-links {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 18px;
    }

    .footer-bottom-links a {
      color: var(--silver-grey);
      text-decoration: none;
      font-size: 12.5px;
      transition: color 0.2s ease;
    }

    .footer-bottom-links a:hover {
      color: var(--re-gold);
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1120px) {
      .footer-main {
        grid-template-columns: repeat(2, 1fr);
        gap: 36px;
      }
    }

    @media (max-width: 640px) {
      .footer-container {
        padding: 0 18px;
      }

      .footer-main {
        padding: 54px 0 40px;
        grid-template-columns: 1fr;
        gap: 34px;
      }

      .footer-bottom-inner {
        flex-direction: column;
        text-align: center;
      }
    }
  </style>
</head>
<body>

  <!-- ================= MILESTONE RIDING CLUB FOOTER ================= -->
  <footer class="rider-footer" aria-label="Milestone Riding Club Footer">
    <div class="footer-container">
      <div class="footer-main">

        <!-- Column 1: Logo, Short About & Social Media -->
        <div>
          <a href="#home" class="footer-brand-wrap">
            <div class="footer-logo-box">
              <img src="Assets/icon.png" alt="Milestone Riding Club Logo" />
            </div>
            <div>
              <div class="footer-brand-title">MILE<span>STONE</span></div>
              <div class="footer-brand-sub">Riding Club</div>
            </div>
          </a>

          <p class="footer-about-text">
            A Government of West Bengal registered riding community and moto-vlogger brotherhood dedicated to road safety awareness, disciplined group touring, humanitarian welfare drives, and authentic brand collaborations across Bengal.
          </p>

          <div class="footer-reg-badge">
            <i class="fa-solid fa-certificate"></i>
            <span>WB Societies Act Reg. No. S0054250</span>
          </div>

          <div class="footer-socials">
            <a href="https://www.facebook.com/share/1fC1dXSkVL/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook Page" title="Facebook Page">
              <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="https://www.facebook.com/share/g/1FXEdnTDYR/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook Group" title="Facebook Group">
              <i class="fa-solid fa-users"></i>
            </a>
            <a href="https://www.instagram.com/bengal_riders_meet?evlk=bTNvMDhvdXd6bGVi" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram" title="Instagram">
              <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://maps.app.goo.gl/kWUnatqYZ3eopQTc8?g_st=ac" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Google Maps Location" title="Google Maps Location">
              <i class="fa-solid fa-map-location-dot"></i>
            </a>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div>
          <h3 class="footer-col-heading">Quick Links</h3>
          <ul class="footer-links-list">
            <li><a href="#home"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
            <li><a href="#about"><i class="fa-solid fa-chevron-right"></i> About The Club</a></li>
            <li><a href="#road-safety"><i class="fa-solid fa-chevron-right"></i> Road Safety Rules</a></li>
            <li><a href="#social-service"><i class="fa-solid fa-chevron-right"></i> Social Welfare</a></li>
            <li><a href="#our-team"><i class="fa-solid fa-chevron-right"></i> Our Team</a></li>
            <li><a href="#gallery"><i class="fa-solid fa-chevron-right"></i> Ride Gallery</a></li>
            <li><a href="#register"><i class="fa-solid fa-chevron-right"></i> Register Now</a></li>
          </ul>
        </div>

        <!-- Column 3: Contact Information -->
        <div>
          <h3 class="footer-col-heading">Contact Info</h3>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <div class="contact-icon-box"><i class="fa-solid fa-location-dot"></i></div>
              <div class="contact-detail">
                <span>Registered Office &amp; Hubs</span>
                <p>Arambagh Ward No. 10, Dist. Hooghly, Pin – 712601 (Chapters: Arambagh, Bankura, Durgapur)</p>
              </div>
            </li>

            <li class="footer-contact-item">
              <div class="contact-icon-box"><i class="fa-solid fa-phone"></i></div>
              <div class="contact-detail">
                <span>Call / WhatsApp</span>
                <a href="tel:+917890961761">+91 7890961761</a>
              </div>
            </li>

            <li class="footer-contact-item">
              <div class="contact-icon-box"><i class="fa-solid fa-envelope"></i></div>
              <div class="contact-detail">
                <span>Official Email</span>
                <a href="mailto:Milestoneclub296@gmail.com">Milestoneclub296@gmail.com</a>
              </div>
            </li>
          </ul>
        </div>

        <!-- Column 4: Subscribe Newsletter -->
        <div>
          <h3 class="footer-col-heading">Stay Updated</h3>
          <p class="subscribe-desc">
            Subscribe with your email to get upcoming Sunday ride alerts, road safety drive schedules, and moto-vlog event updates.
          </p>

          <form class="subscribe-form" id="footerSubscribeForm">
            <div class="subscribe-input-group">
              <i class="fa-solid fa-envelope-open-text"></i>
              <input
                type="email"
                id="subscribeEmail"
                class="subscribe-input"
                placeholder="Enter your email address"
                required
              />
            </div>

            <button type="submit" class="btn-subscribe">
              <i class="fa-solid fa-paper-plane"></i>
              <span>Subscribe Now</span>
            </button>

            <div class="subscribe-feedback" id="subscribeFeedback">
              <i class="fa-solid fa-circle-check"></i> Thank you for subscribing to Milestone Riding Club!
            </div>
          </form>
        </div>

      </div>
    </div>

    <!-- Bottom Copyright Strip -->
    <div class="footer-bottom">
      <div class="footer-container">
        <div class="footer-bottom-inner">
          <p>&copy; <?php echo date('Y'); ?> <strong>Milestone Riding Club</strong>. All Rights Reserved.</p>
          <div class="footer-bottom-links">
            <a href="#road-safety">Safety Code</a>
            <a href="#about">Registration Details</a>
            <a href="#contact">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      const form = document.getElementById('footerSubscribeForm');
      const emailInput = document.getElementById('subscribeEmail');
      const feedback = document.getElementById('subscribeFeedback');

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (emailInput.value.trim() !== '') {
          feedback.style.display = 'block';
          emailInput.value = '';
          setTimeout(() => {
            feedback.style.display = 'none';
          }, 4500);
        }
      });
    })();
  </script>

</body>
</html>