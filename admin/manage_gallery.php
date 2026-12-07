<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

require_once '../config/db.php';

$msg = "";
$err = "";

// Ensure upload directory exists inside root uploads/gallery/
$upload_dir_fs  = "../uploads/gallery/";
$upload_dir_db  = "uploads/gallery/";

if (!is_dir($upload_dir_fs)) {
    mkdir($upload_dir_fs, 0777, true);
}

// Handle Single / Multiple Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_images') {
    $title = trim($_POST['title'] ?? '');

    if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['name'][0])) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $uploaded_count = 0;
        $total_files = count($_FILES['gallery_images']['name']);

        $stmt = $conn->prepare("INSERT INTO gallery (image_path, title) VALUES (?, ?)");

        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp_name  = $_FILES['gallery_images']['tmp_name'][$i];
                $orig_name = basename($_FILES['gallery_images']['name'][$i]);
                $ext       = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed_ext)) {
                    $new_filename = "GAL_" . time() . "_" . $i . "_" . mt_rand(1000, 9999) . "." . $ext;
                    $target_fs    = $upload_dir_fs . $new_filename;
                    $target_db    = $upload_dir_db . $new_filename;

                    if (move_uploaded_file($tmp_name, $target_fs)) {
                        $img_title = ($title !== '') ? $title : pathinfo($orig_name, PATHINFO_FILENAME);
                        $stmt->bind_param("ss", $target_db, $img_title);
                        if ($stmt->execute()) {
                            $uploaded_count++;
                        }
                    }
                }
            }
        }
        $stmt->close();

        if ($uploaded_count > 0) {
            $msg = $uploaded_count . " image(s) uploaded successfully to the gallery!";
        } else {
            $err = "No valid images were uploaded. Allowed formats: JPG, JPEG, PNG, WEBP.";
        }
    } else {
        $err = "Please select at least one image to upload.";
    }
}

// Handle Image Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_image') {
    $img_id = intval($_POST['image_id'] ?? 0);

    if ($img_id > 0) {
        $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
        $stmt->bind_param("i", $img_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            $file_to_delete = "../" . $row['image_path'];
            if (file_exists($file_to_delete)) {
                unlink($file_to_delete);
            }

            $del = $conn->prepare("DELETE FROM gallery WHERE id = ?");
            $del->bind_param("i", $img_id);
            if ($del->execute()) {
                $msg = "Gallery image deleted successfully.";
            } else {
                $err = "Failed to delete record from database.";
            }
            $del->close();
        }
        $stmt->close();
    }
}

// Fetch All Gallery Images
$images = [];
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $images[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Gallery | Milestone Riding Club Admin</title>

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    :root {
      --bg-jet-black: #0a0a0a;
      --bg-slate-charcoal: #161616;
      --bg-graphite: #222222;
      --re-red: #d31e24;
      --re-gold: #cfa334;
      --pure-white: #ffffff;
      --silver-grey: #b8b8b8;
      --green: #22c55e;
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

    .admin-gallery-wrap {
      width: 100%;
      max-width: 1400px;
      margin: 0 auto;
      padding: 36px 24px 70px;
    }

    /* Top Header Bar with Right Upload Button */
    .top-bar-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      padding-bottom: 22px;
      margin-bottom: 28px;
      border-bottom: 2px solid var(--border-gold);
    }

    .header-left span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 4px;
    }

    .header-left h1 {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(24px, 3.2vw, 36px);
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .header-left h1 em {
      color: var(--re-red);
    }

    .btn-open-upload {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 12px 24px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 1.1px;
      text-transform: uppercase;
      border: 1px solid var(--re-gold);
      border-radius: 2px;
      cursor: pointer;
      transition: all 0.25s ease;
    }

    .btn-open-upload:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    /* Alert Messages */
    .alert-banner {
      padding: 13px 18px;
      border-radius: 2px;
      margin-bottom: 22px;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .alert-banner.success {
      background: rgba(34, 197, 94, 0.15);
      border: 1px solid var(--green);
      color: #86efac;
    }

    .alert-banner.error {
      background: rgba(211, 30, 36, 0.15);
      border: 1px solid var(--re-red);
      color: #fca5a5;
    }

    /* Gallery Grid */
    .gallery-admin-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
    }

    .gallery-card {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-bottom: 3px solid var(--re-gold);
      border-radius: 2px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .gallery-card:hover {
      transform: translateY(-4px);
      border-color: var(--border-gold);
    }

    .gallery-thumb {
      position: relative;
      width: 100%;
      height: 220px;
      background: var(--bg-jet-black);
      overflow: hidden;
    }

    .gallery-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform 0.45s ease;
    }

    .gallery-card:hover .gallery-thumb img {
      transform: scale(1.05);
    }

    .gallery-card-footer {
      padding: 14px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      background: var(--bg-slate-charcoal);
    }

    .gallery-caption {
      min-width: 0;
    }

    .gallery-caption strong {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 14px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .gallery-caption span {
      display: block;
      font-size: 11.5px;
      color: var(--silver-grey);
      margin-top: 2px;
    }

    .btn-delete-img {
      padding: 7px 12px;
      background: rgba(211, 30, 36, 0.14);
      border: 1px solid var(--re-red);
      border-radius: 2px;
      color: #ff6b70;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      flex-shrink: 0;
      transition: all 0.2s ease;
    }

    .btn-delete-img:hover {
      background: var(--re-red);
      color: var(--pure-white);
    }

    .empty-state {
      grid-column: 1 / -1;
      text-align: center;
      padding: 70px 20px;
      background: var(--bg-slate-charcoal);
      border: 1px dashed var(--border-gold);
      border-radius: 2px;
    }

    .empty-state i {
      font-size: 40px;
      color: var(--re-gold);
      margin-bottom: 14px;
    }

    .empty-state h3 {
      font-family: 'Barlow', sans-serif;
      font-size: 22px;
      font-weight: 800;
      text-transform: uppercase;
      margin-bottom: 6px;
    }

    .empty-state p {
      font-size: 14px;
      color: var(--silver-grey);
    }

    /* ================= CENTERED UPLOAD MODAL ================= */
    .upload-modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(5px);
      z-index: 2500;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .upload-modal-overlay.open {
      display: flex;
    }

    .upload-modal-box {
      width: 100%;
      max-width: 520px;
      max-height: 90vh;
      overflow-y: auto;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      border-radius: 2px;
      padding: 28px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95);
    }

    .modal-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 14px;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--border-dark);
    }

    .modal-top h2 {
      font-family: 'Barlow', sans-serif;
      font-size: 21px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--re-gold);
    }

    .btn-close-modal {
      width: 34px;
      height: 34px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-dark);
      border-radius: 2px;
      color: var(--pure-white);
      cursor: pointer;
      font-size: 16px;
      transition: all 0.2s ease;
    }

    .btn-close-modal:hover {
      background: var(--re-red);
      border-color: var(--re-red);
    }

    .form-field {
      margin-bottom: 18px;
    }

    .form-field label {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--silver-grey);
      margin-bottom: 8px;
    }

    .form-input {
      width: 100%;
      padding: 12px 14px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-dark);
      border-radius: 2px;
      color: var(--pure-white);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      outline: none;
    }

    .form-input:focus {
      border-color: var(--re-gold);
    }

    .dropzone-area {
      position: relative;
      border: 2px dashed var(--border-gold);
      background: var(--bg-jet-black);
      border-radius: 2px;
      padding: 28px 18px;
      text-align: center;
      cursor: pointer;
      transition: border-color 0.25s ease, background 0.25s ease;
    }

    .dropzone-area:hover {
      border-color: var(--re-red);
      background: rgba(255, 255, 255, 0.02);
    }

    .dropzone-area i {
      font-size: 32px;
      color: var(--re-gold);
      margin-bottom: 10px;
    }

    .dropzone-area p {
      font-family: 'Barlow', sans-serif;
      font-size: 15px;
      font-weight: 800;
      text-transform: uppercase;
      color: var(--pure-white);
      margin-bottom: 4px;
    }

    .dropzone-area small {
      display: block;
      font-size: 12px;
      color: var(--silver-grey);
    }

    .dropzone-area input[type="file"] {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: pointer;
    }

    .selected-files-info {
      margin-top: 10px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--re-gold);
    }

    .btn-submit-upload {
      width: 100%;
      padding: 13px 22px;
      background: var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 14.5px;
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

    .btn-submit-upload:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    /* ================= RESPONSIVE BREAKPOINTS ================= */
    @media (max-width: 1150px) {
      .gallery-admin-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media (max-width: 820px) {
      .gallery-admin-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 520px) {
      .gallery-admin-grid {
        grid-template-columns: 1fr;
      }

      .btn-open-upload {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <div class="admin-gallery-wrap">

    <!-- Top Header & Right Upload Button -->
    <div class="top-bar-header">
      <div class="header-left">
        <span>Milestone Riding Club Media</span>
        <h1>RIDE <em>GALLERY</em> (<?php echo count($images); ?>)</h1>
      </div>

      <button type="button" class="btn-open-upload" id="openUploadModalBtn">
        <i class="fa-solid fa-cloud-arrow-up"></i>
        <span>Upload Images</span>
      </button>
    </div>

    <?php if ($msg !== ''): ?>
      <div class="alert-banner success">
        <i class="fa-solid fa-circle-check"></i>
        <span><?php echo htmlspecialchars($msg); ?></span>
      </div>
    <?php endif; ?>

    <?php if ($err !== ''): ?>
      <div class="alert-banner error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?php echo htmlspecialchars($err); ?></span>
      </div>
    <?php endif; ?>

    <!-- All Added Gallery Images Grid -->
    <div class="gallery-admin-grid">
      <?php if (empty($images)): ?>
        <div class="empty-state">
          <i class="fa-solid fa-images"></i>
          <h3>No Gallery Images Yet</h3>
          <p>Click the "Upload Images" button on the top right to add single or multiple ride photos.</p>
        </div>
      <?php else: ?>
        <?php foreach ($images as $img): ?>
          <div class="gallery-card">
            <div class="gallery-thumb">
              <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['title'] ?? 'Ride Photo'); ?>" />
            </div>

            <div class="gallery-card-footer">
              <div class="gallery-caption">
                <strong><?php echo !empty($img['title']) ? htmlspecialchars($img['title']) : 'Ride Memory'; ?></strong>
                <span><?php echo date('d M Y', strtotime($img['created_at'])); ?></span>
              </div>

              <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this image?');">
                <input type="hidden" name="action" value="delete_image" />
                <input type="hidden" name="image_id" value="<?php echo intval($img['id']); ?>" />
                <button type="submit" class="btn-delete-img">
                  <i class="fa-solid fa-trash-can"></i> Delete
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>

  <!-- ================= CENTERED MODAL FOR SINGLE / MULTIPLE UPLOAD ================= -->
  <div class="upload-modal-overlay" id="uploadModalOverlay">
    <div class="upload-modal-box">
      <div class="modal-top">
        <h2><i class="fa-solid fa-images"></i> Upload Gallery Photos</h2>
        <button type="button" class="btn-close-modal" id="closeUploadModalBtn">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="action" value="upload_images" />

        <div class="form-field">
          <label>Caption / Ride Title (Optional)</label>
          <input type="text" name="title" class="form-input" placeholder="e.g. Sunday Breakfast Ride - Arambagh" />
        </div>

        <div class="form-field">
          <label>Select One or Multiple Images</label>
          <div class="dropzone-area">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <p>Click or Drag Images Here</p>
            <small>Supports Single &amp; Multiple Selection (JPG, PNG, WEBP)</small>
            <input type="file" name="gallery_images[]" id="galleryFileInput" accept="image/*" multiple required />
          </div>
          <div class="selected-files-info" id="selectedFilesText"></div>
        </div>

        <button type="submit" class="btn-submit-upload">
          <i class="fa-solid fa-upload"></i>
          <span>Upload Selected Image(s)</span>
        </button>
      </form>
    </div>
  </div>

  <script>
    const uploadOverlay = document.getElementById('uploadModalOverlay');
    const openBtn = document.getElementById('openUploadModalBtn');
    const closeBtn = document.getElementById('closeUploadModalBtn');
    const fileInput = document.getElementById('galleryFileInput');
    const filesText = document.getElementById('selectedFilesText');

    openBtn.addEventListener('click', () => {
      uploadOverlay.classList.add('open');
    });

    closeBtn.addEventListener('click', () => {
      uploadOverlay.classList.remove('open');
    });

    uploadOverlay.addEventListener('click', (e) => {
      if (e.target === uploadOverlay) {
        uploadOverlay.classList.remove('open');
      }
    });

    fileInput.addEventListener('change', () => {
      if (fileInput.files.length === 1) {
        filesText.textContent = '1 file selected: ' + fileInput.files[0].name;
      } else if (fileInput.files.length > 1) {
        filesText.textContent = fileInput.files.length + ' files selected for upload.';
      } else {
        filesText.textContent = '';
      }
    });
  </script>

</body>
</html>