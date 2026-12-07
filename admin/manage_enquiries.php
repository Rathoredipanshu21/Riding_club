<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

require_once '../config/db.php';

$admin_msg = "";
$admin_err = "";

// Handle Status Update & Delete Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $enquiry_id = intval($_POST['enquiry_id'] ?? 0);

    if ($_POST['action'] === 'update_status' && $enquiry_id > 0) {
        $new_status = $_POST['status'] ?? 'READ';
        $allowed_statuses = ['NEW', 'READ', 'REPLIED'];

        if (in_array($new_status, $allowed_statuses)) {
            $stmt = $conn->prepare("UPDATE contact_enquiries SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $new_status, $enquiry_id);
            if ($stmt->execute()) {
                $admin_msg = "Enquiry status updated to " . htmlspecialchars($new_status) . ".";
            } else {
                $admin_err = "Failed to update enquiry status.";
            }
            $stmt->close();
        }
    } elseif ($_POST['action'] === 'delete_enquiry' && $enquiry_id > 0) {
        $stmt = $conn->prepare("DELETE FROM contact_enquiries WHERE id = ?");
        $stmt->bind_param("i", $enquiry_id);
        if ($stmt->execute()) {
            $admin_msg = "Contact enquiry deleted successfully.";
        } else {
            $admin_err = "Failed to delete enquiry.";
        }
        $stmt->close();
    }
}

// Fetch All Contact Enquiries
$enquiries = [];
$query = "SELECT * FROM contact_enquiries ORDER BY id DESC";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $enquiries[] = $row;
    }
}

$newCount = count(array_filter($enquiries, fn($e) => $e['status'] === 'NEW'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Contact Enquiries | Milestone Riding Club Admin</title>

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

    .admin-wrapper {
      width: 100%;
      max-width: 1400px;
      margin: 0 auto;
      padding: 36px 24px 70px;
    }

    /* Top Header & Stats */
    .admin-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      padding-bottom: 22px;
      margin-bottom: 28px;
      border-bottom: 2px solid var(--border-gold);
    }

    .admin-title-group span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--re-gold);
      margin-bottom: 4px;
    }

    .admin-title-group h1 {
      font-family: 'Barlow', sans-serif;
      font-size: clamp(24px, 3.2vw, 36px);
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .admin-title-group h1 em {
      color: var(--re-red);
    }

    .stats-strip {
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    .stat-pill {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      padding: 10px 18px;
      border-radius: 2px;
      font-family: 'Barlow', sans-serif;
    }

    .stat-pill strong {
      font-size: 20px;
      font-weight: 900;
      color: var(--re-gold);
      margin-right: 6px;
    }

    .stat-pill span {
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--silver-grey);
    }

    /* Alerts */
    .admin-alert {
      padding: 14px 18px;
      border-radius: 2px;
      margin-bottom: 22px;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .admin-alert.success {
      background: rgba(34, 197, 94, 0.15);
      border: 1px solid var(--green);
      color: #86efac;
    }

    .admin-alert.error {
      background: rgba(211, 30, 36, 0.15);
      border: 1px solid var(--re-red);
      color: #fca5a5;
    }

    /* Tabular Data Card */
    .table-card {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-top: 3px solid var(--re-red);
      border-radius: 2px;
      overflow-x: auto;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.8);
    }

    table.enquiry-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 980px;
    }

    table.enquiry-table thead {
      background: var(--bg-graphite);
      border-bottom: 1px solid var(--border-gold);
    }

    table.enquiry-table th {
      padding: 15px 16px;
      text-align: left;
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    table.enquiry-table td {
      padding: 14px 16px;
      font-size: 13.5px;
      color: var(--pure-white);
      border-bottom: 1px solid var(--border-dark);
      vertical-align: middle;
    }

    table.enquiry-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.03);
    }

    .contact-link {
      color: var(--re-gold);
      text-decoration: none;
      font-weight: 600;
    }

    .contact-link:hover {
      text-decoration: underline;
    }

    .msg-preview {
      max-width: 240px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      color: var(--silver-grey);
    }

    /* Status Badges */
    .badge-status {
      display: inline-block;
      padding: 4px 10px;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      border-radius: 2px;
    }

    .badge-new {
      background: rgba(211, 30, 36, 0.18);
      border: 1px solid var(--re-red);
      color: #ff7b80;
    }

    .badge-read {
      background: rgba(207, 163, 52, 0.16);
      border: 1px solid var(--re-gold);
      color: var(--re-gold);
    }

    .badge-replied {
      background: rgba(34, 197, 94, 0.16);
      border: 1px solid var(--green);
      color: #4ade80;
    }

    /* Action Buttons */
    .action-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-view {
      padding: 7px 13px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      border-radius: 2px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.2s ease;
    }

    .btn-view:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
    }

    .btn-delete {
      padding: 7px 11px;
      background: rgba(211, 30, 36, 0.14);
      border: 1px solid var(--re-red);
      color: #ff6b70;
      font-family: 'Barlow', sans-serif;
      font-size: 12px;
      font-weight: 800;
      text-transform: uppercase;
      border-radius: 2px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.2s ease;
    }

    .btn-delete:hover {
      background: var(--re-red);
      color: var(--pure-white);
    }

    /* ================= CENTERED VIEW ENQUIRY MODAL ================= */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(4px);
      z-index: 2500;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-backdrop.open {
      display: flex;
    }

    .modal-dialog {
      width: 100%;
      max-width: 640px;
      max-height: 90vh;
      overflow-y: auto;
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-gold);
      border-top: 4px solid var(--re-red);
      border-radius: 2px;
      padding: 28px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95);
    }

    .modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 14px;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--border-dark);
    }

    .modal-header h2 {
      font-family: 'Barlow', sans-serif;
      font-size: 21px;
      font-weight: 900;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    .modal-close {
      width: 34px;
      height: 34px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-dark);
      color: var(--pure-white);
      cursor: pointer;
      font-size: 16px;
    }

    .modal-close:hover {
      background: var(--re-red);
      border-color: var(--re-red);
    }

    .detail-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 14px;
    }

    .detail-box {
      background: var(--bg-jet-black);
      padding: 12px 14px;
      border-left: 2px solid var(--re-gold);
    }

    .detail-box span {
      display: block;
      font-family: 'Barlow', sans-serif;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #8f8f8f;
      margin-bottom: 4px;
    }

    .detail-box strong,
    .detail-box p {
      font-size: 14px;
      color: var(--pure-white);
      line-height: 1.6;
      word-break: break-word;
    }

    .modal-footer-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 22px;
      padding-top: 16px;
      border-top: 1px solid var(--border-dark);
    }

    .status-select {
      padding: 9px 12px;
      background: var(--bg-jet-black);
      border: 1px solid var(--border-gold);
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      outline: none;
    }

    .btn-save-status {
      padding: 9px 18px;
      background: var(--re-gold);
      border: 1px solid var(--re-gold);
      color: var(--bg-jet-black);
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      cursor: pointer;
    }

    .btn-save-status:hover {
      background: var(--re-red);
      border-color: var(--re-red);
      color: var(--pure-white);
    }

    .btn-reply-mail {
      padding: 9px 16px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      color: var(--re-gold);
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-reply-mail:hover {
      background: var(--re-gold);
      color: var(--bg-jet-black);
    }

    @media (max-width: 600px) {
      .detail-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="admin-wrapper">

    <!-- Top Header -->
    <div class="admin-topbar">
      <div class="admin-title-group">
        <span>Milestone Riding Club CRM</span>
        <h1>CONTACT <em>ENQUIRIES</em></h1>
      </div>

      <div class="stats-strip">
        <div class="stat-pill">
          <strong><?php echo count($enquiries); ?></strong>
          <span>Total Enquiries</span>
        </div>
        <div class="stat-pill">
          <strong><?php echo $newCount; ?></strong>
          <span>New Unread</span>
        </div>
      </div>
    </div>

    <?php if ($admin_msg !== ''): ?>
      <div class="admin-alert success">
        <i class="fa-solid fa-circle-check"></i>
        <span><?php echo htmlspecialchars($admin_msg); ?></span>
      </div>
    <?php endif; ?>

    <?php if ($admin_err !== ''): ?>
      <div class="admin-alert error">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><?php echo htmlspecialchars($admin_err); ?></span>
      </div>
    <?php endif; ?>

    <!-- Tabular Data -->
    <div class="table-card">
      <table class="enquiry-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Sender Name</th>
            <th>Contact / Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($enquiries)): ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 38px; color: var(--silver-grey);">
                No contact enquiries submitted yet.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($enquiries as $index => $row): ?>
              <tr>
                <td><?php echo $index + 1; ?></td>
                <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                <td>
                  <a href="tel:<?php echo htmlspecialchars($row['contact_no']); ?>" class="contact-link">
                    <?php echo htmlspecialchars($row['contact_no']); ?>
                  </a><br />
                  <small style="color: var(--silver-grey);"><?php echo htmlspecialchars($row['email']); ?></small>
                </td>
                <td><strong style="color: var(--re-gold);"><?php echo htmlspecialchars($row['subject']); ?></strong></td>
                <td>
                  <div class="msg-preview" title="<?php echo htmlspecialchars($row['message']); ?>">
                    <?php echo htmlspecialchars($row['message']); ?>
                  </div>
                </td>
                <td style="white-space: nowrap; color: var(--silver-grey);">
                  <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                </td>
                <td>
                  <?php if ($row['status'] === 'REPLIED'): ?>
                    <span class="badge-status badge-replied">Replied</span>
                  <?php elseif ($row['status'] === 'READ'): ?>
                    <span class="badge-status badge-read">Read</span>
                  <?php else: ?>
                    <span class="badge-status badge-new">New</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="action-group">
                    <button
                      type="button"
                      class="btn-view"
                      onclick='openEnquiryModal(<?php echo json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                    >
                      <i class="fa-solid fa-eye"></i> View
                    </button>

                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this contact enquiry permanently?');">
                      <input type="hidden" name="action" value="delete_enquiry" />
                      <input type="hidden" name="enquiry_id" value="<?php echo intval($row['id']); ?>" />
                      <button type="submit" class="btn-delete" title="Delete Enquiry">
                        <i class="fa-solid fa-trash-can"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <!-- ================= VIEW FULL ENQUIRY MODAL ================= -->
  <div class="modal-backdrop" id="enquiryModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h2><i class="fa-solid fa-envelope-open-text"></i> Enquiry Details</h2>
        <button type="button" class="modal-close" onclick="closeEnquiryModal()"><i class="fa-solid fa-xmark"></i></button>
      </div>

      <div class="detail-grid">
        <div class="detail-box">
          <span>Sender Full Name</span>
          <strong id="mFullName"></strong>
        </div>
        <div class="detail-box">
          <span>Submitted On</span>
          <strong id="mCreatedAt"></strong>
        </div>
        <div class="detail-box">
          <span>Contact Number</span>
          <strong id="mContactNo" style="color: var(--re-gold);"></strong>
        </div>
        <div class="detail-box">
          <span>Email Address</span>
          <strong id="mEmail"></strong>
        </div>
      </div>

      <div class="detail-box" style="margin-bottom: 12px;">
        <span>Enquiry Subject</span>
        <strong id="mSubject" style="color: var(--re-gold);"></strong>
      </div>

      <div class="detail-box">
        <span>Full Message</span>
        <p id="mMessage" style="white-space: pre-line; margin-top: 4px;"></p>
      </div>

      <div class="modal-footer-bar">
        <a href="#" id="mMailtoBtn" class="btn-reply-mail">
          <i class="fa-solid fa-reply"></i> Reply via Email
        </a>

        <form method="POST" action="" style="display: flex; align-items: center; gap: 8px;">
          <input type="hidden" name="action" value="update_status" />
          <input type="hidden" name="enquiry_id" id="mEnquiryId" value="" />
          <select name="status" id="mStatusSelect" class="status-select">
            <option value="NEW">NEW</option>
            <option value="READ">READ</option>
            <option value="REPLIED">REPLIED</option>
          </select>
          <button type="submit" class="btn-save-status">Update Status</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    const enquiryModal = document.getElementById('enquiryModal');

    function openEnquiryModal(data) {
      document.getElementById('mFullName').textContent  = data.full_name;
      document.getElementById('mCreatedAt').textContent = data.created_at;
      document.getElementById('mContactNo').textContent = data.contact_no;
      document.getElementById('mEmail').textContent     = data.email;
      document.getElementById('mSubject').textContent   = data.subject;
      document.getElementById('mMessage').textContent   = data.message;
      document.getElementById('mEnquiryId').value       = data.id;
      document.getElementById('mStatusSelect').value    = data.status;

      const mailtoLink = 'mailto:' + encodeURIComponent(data.email) + '?subject=' + encodeURIComponent('Re: ' + data.subject + ' - Milestone Riding Club');
      document.getElementById('mMailtoBtn').href = mailtoLink;

      enquiryModal.classList.add('open');
    }

    function closeEnquiryModal() {
      enquiryModal.classList.remove('open');
    }

    enquiryModal.addEventListener('click', function (e) {
      if (e.target === enquiryModal) {
        closeEnquiryModal();
      }
    });
  </script>

</body>
</html>