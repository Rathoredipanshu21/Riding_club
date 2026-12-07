<?php
require_once 'config/db.php';

$gallery_items = [];
$sql = "SELECT * FROM gallery ORDER BY id DESC";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $gallery_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ride Gallery | Milestone Riding Club</title>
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

    .gallery-page-wrapper {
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

    /* ================= 1. STYLISH GALLERY HERO SECTION ================= */
    .gallery-hero {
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
          rgba(10, 10, 10, 0.76) 55%,
          rgba(10, 10, 10, 0.42) 100%
        ),
        url('Assets/donation.png');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      border-bottom: 2px solid var(--border-gold);
    }

    .gallery-hero::after {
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

    .breadcrumb-pill {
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

    .breadcrumb-pill a {
      color: var(--pure-white);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .breadcrumb-pill a:hover {
      color: var(--re-gold);
    }

    .gallery-hero-title {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(32px, 5vw, 62px);
      font-weight: 900;
      line-height: 1.05;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 16px;
    }

    .gallery-hero-title span {
      color: var(--re-gold);
    }

    .gallery-hero-desc {
      font-size: clamp(14px, 1.15vw, 17px);
      line-height: 1.65;
      color: var(--silver-grey);
      margin-bottom: 26px;
      max-width: 590px;
    }

    .btn-hero-gold {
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

    .btn-hero-gold:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    /* ================= 2. GALLERY SHOWCASE GRID ================= */
    .gallery-showcase-section {
      padding: 85px 0 95px;
      background-color: var(--bg-jet-black);
      background-image: radial-gradient(circle at 15% 20%, rgba(207, 163, 52, 0.06), transparent 42%),
                        radial-gradient(circle at 85% 80%, rgba(211, 30, 36, 0.06), transparent 42%);
    }

    .gallery-section-header {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 50px;
    }

    .section-kicker {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 2.8px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 10px;
    }

    .section-kicker::before {
      content: "";
      width: 26px;
      height: 2px;
      background: var(--re-red);
      display: inline-block;
    }

    .section-heading {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(28px, 4vw, 46px);
      font-weight: 900;
      line-height: 1.08;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin-bottom: 12px;
    }

    .section-heading span {
      color: var(--re-gold);
    }

    .section-sub {
      font-size: 15px;
      line-height: 1.65;
      color: var(--silver-grey);
    }

    /* Responsive Photo Grid */
    .photo-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .photo-card {
      position: relative;
      height: 310px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-bottom: 3px solid var(--re-gold);
      border-radius: 2px;
      overflow: hidden;
      cursor: pointer;
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.75);
      transition: transform 0.3s ease, border-color 0.3s ease;
    }

    .photo-card:hover {
      transform: translateY(-5px);
      border-color: var(--border-gold);
    }

    .photo-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.55s ease;
    }

    .photo-card:hover img {
      transform: scale(1.07);
    }

    .photo-hover-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        180deg,
        rgba(10, 10, 10, 0.1) 0%,
        rgba(10, 10, 10, 0.88) 100%
      );
      opacity: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 20px;
      transition: opacity 0.3s ease;
    }

    .photo-card:hover .photo-hover-overlay {
      opacity: 1;
    }

    .zoom-icon-pill {
      align-self: flex-end;
      width: 40px;
      height: 40px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }

    .photo-meta-text span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 4px;
    }

    .photo-meta-text h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 18px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
    }

    .empty-gallery-box {
      grid-column: 1 / -1;
      text-align: center;
      padding: 70px 20px;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-radius: 2px;
    }

    .empty-gallery-box i {
      font-size: 42px;
      color: var(--re-gold);
      margin-bottom: 14px;
    }

    /* ================= 3. ZOOM LIGHTBOX MODAL (WITH PADDING ON ALL SIDES) ================= */
    .zoom-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.90);
      backdrop-filter: blur(6px);
      z-index: 3000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 32px; /* Uniform outer viewport padding */
    }

    .zoom-modal-backdrop.open {
      display: flex;
    }

    .zoom-modal-dialog {
      position: relative;
      max-width: 960px;
      max-height: 90vh;
      width: auto;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      border-radius: 2px;
      padding: 24px; /* Uniform inner padding around the zoomed image on all sides */
      box-shadow: 0 28px 65px rgba(0, 0, 0, 0.95);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .zoom-close-btn {
      position: absolute;
      top: -16px;
      right: -16px;
      width: 38px;
      height: 38px;
      background: var(--re-red);
      border: 1px solid var(--pure-white);
      border-radius: 2px;
      color: var(--pure-white);
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8);
      transition: background 0.2s ease;
    }

    .zoom-close-btn:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
      border-color: var(--re-gold);
    }

    .zoom-image-frame {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg-jet-black);
      padding: 16px; /* Extra padding framing the image on all four sides */
      border: 1px solid var(--border-dark);
    }

    .zoom-image-frame img {
      max-width: 100%;
      max-height: calc(90vh - 140px);
      width: auto;
      height: auto;
      object-fit: contain;
      display: block;
    }

    .zoom-modal-caption {
      width: 100%;
      padding-top: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      font-family: 'Barlow', sans-serif;
      font-size: 15px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--re-gold);
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1024px) {
      .photo-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .gallery-hero {
        height: 60vh;
        min-height: 360px;
        max-height: 60vh;
        background-image: linear-gradient(
            180deg,
            rgba(10, 10, 10, 0.78) 0%,
            rgba(10, 10, 10, 0.88) 65%,
            rgba(10, 10, 10, 0.96) 100%
          ),
          url('Assets/donation.png');
      }

      .container-wrap {
        padding: 0 18px;
      }

      .gallery-showcase-section {
        padding: 60px 0 72px;
      }

      .zoom-modal-backdrop {
        padding: 18px;
      }

      .zoom-modal-dialog {
        padding: 16px;
      }

      .zoom-image-frame {
        padding: 10px;
      }

      .zoom-close-btn {
        top: -12px;
        right: -10px;
        width: 34px;
        height: 34px;
      }
    }

    @media (max-width: 560px) {
      .photo-grid {
        grid-template-columns: 1fr;
      }

      .photo-card {
        height: 270px;
      }
    }
  </style>
</head>
<body>

  <!-- Top Sticky Navbar -->
  <?php include 'navbar.php'; ?>

  <main class="gallery-page-wrapper">

    <!-- ================= 1. HERO SECTION ================= -->
    <section class="gallery-hero" aria-label="Milestone Riding Club Gallery Hero">
      <div class="container-wrap hero-inner">
        <div class="hero-content-box" data-aos="fade-right" data-aos-duration="850">
          <div class="breadcrumb-pill">
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <span>/</span>
            <span>Ride Gallery</span>
          </div>

          <h1 class="gallery-hero-title">
            MEMORIES ON <span>TWO WHEELS</span>
          </h1>

          <p class="gallery-hero-desc">
            Explore captured moments from Milestone Riding Club expeditions, road safety rallies, moto-vlogger meetups, and humanitarian drives across Bengal.
          </p>

          <a href="#club-gallery-grid" class="btn-hero-gold">
            <i class="fa-solid fa-camera-retro"></i>
            <span>Explore Ride Photos</span>
          </a>
        </div>
      </div>
    </section>

    <!-- ================= 2. GALLERY IMAGES GRID ================= -->
    <section class="gallery-showcase-section" id="club-gallery-grid">
      <div class="container-wrap">
        <div class="gallery-section-header" data-aos="fade-up">
          <span class="section-kicker">Visual Chronicles</span>
          <h2 class="section-heading">CLUB <span>GALLERY</span> &amp; EVENTS</h2>
          <p class="section-sub">Click on any photograph to view it in full-screen zoom mode.</p>
        </div>

        <div class="photo-grid">
          <?php if (empty($gallery_items)): ?>
            <div class="empty-gallery-box">
              <i class="fa-solid fa-camera"></i>
              <h3>Gallery Updating Soon</h3>
              <p style="color: var(--silver-grey); margin-top: 6px;">New ride memories and event photographs will appear here shortly.</p>
            </div>
          <?php else: ?>
            <?php foreach ($gallery_items as $index => $item): ?>
              <?php
                $imgSrc   = htmlspecialchars($item['image_path']);
                $imgTitle = !empty($item['title']) ? htmlspecialchars($item['title']) : 'Milestone Riding Club Ride';
                $imgDate  = date('d M Y', strtotime($item['created_at']));
              ?>
              <article
                class="photo-card"
                data-aos="fade-up"
                data-aos-delay="<?php echo ($index % 3) * 100; ?>"
                onclick="openZoomModal('<?php echo $imgSrc; ?>', '<?php echo addslashes($imgTitle); ?>', '<?php echo $imgDate; ?>')"
              >
                <img src="<?php echo $imgSrc; ?>" alt="<?php echo $imgTitle; ?>" loading="lazy" />

                <div class="photo-hover-overlay">
                  <div class="zoom-icon-pill">
                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                  </div>
                  <div class="photo-meta-text">
                    <span><?php echo $imgDate; ?></span>
                    <h3><?php echo $imgTitle; ?></h3>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

  </main>

  <!-- ================= 3. ZOOM LIGHTBOX MODAL (WITH PADDING ON ALL SIDES) ================= -->
  <div class="zoom-modal-backdrop" id="zoomModalBackdrop" role="dialog" aria-modal="true" aria-label="Zoomed Gallery Image">
    <div class="zoom-modal-dialog">
      <button type="button" class="zoom-close-btn" id="closeZoomBtn" aria-label="Close Zoom Modal">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="zoom-image-frame">
        <img src="" alt="Zoomed Ride Photo" id="zoomedImgElement" />
      </div>

      <div class="zoom-modal-caption">
        <span id="zoomModalTitle"></span>
        <span id="zoomModalDate" style="font-size: 12px; color: var(--silver-grey);"></span>
      </div>
    </div>
  </div>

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

    const zoomBackdrop = document.getElementById('zoomModalBackdrop');
    const zoomedImg    = document.getElementById('zoomedImgElement');
    const zoomTitle    = document.getElementById('zoomModalTitle');
    const zoomDate     = document.getElementById('zoomModalDate');
    const closeZoomBtn = document.getElementById('closeZoomBtn');

    function openZoomModal(src, title, date) {
      zoomedImg.src = src;
      zoomTitle.textContent = title;
      zoomDate.textContent = date;
      zoomBackdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeZoomModal() {
      zoomBackdrop.classList.remove('open');
      zoomedImg.src = '';
      document.body.style.overflow = '';
    }

    closeZoomBtn.addEventListener('click', closeZoomModal);

    zoomBackdrop.addEventListener('click', (e) => {
      if (e.target === zoomBackdrop) {
        closeZoomModal();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && zoomBackdrop.classList.contains('open')) {
        closeZoomModal();
      }
    });
  </script>

</body>
</html>