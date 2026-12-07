<?php
session_start();
require_once '../config/db.php';

$admin_msg = "";
$admin_err = "";

// Helper: Generate Unique MIL-RC-XXXXXX (6-digit random number)
function generateMilestoneBookingId($conn) {
    do {
        $random_6_digits = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $candidate = "MIL-RC-" . $random_6_digits;

        $check = $conn->prepare("SELECT id FROM meetup_registrations WHERE booking_no = ?");
        $check->bind_param("s", $candidate);
        $check->execute();
        $check->store_result();
        $exists = $check->num_rows > 0;
        $check->close();
    } while ($exists);

    return $candidate;
}

// Handle Approve / Reject Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    $reg_id = intval($_POST['reg_id'] ?? 0);

    if ($_POST['admin_action'] === 'approve_payment' && $reg_id > 0) {
        // Check if already approved so we don't overwrite an existing MIL-RC ID
        $stmt = $conn->prepare("SELECT booking_no, status FROM meetup_registrations WHERE id = ?");
        $stmt->bind_param("i", $reg_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $final_booking_no = (strpos($row['booking_no'], 'MIL-RC-') === 0)
                ? $row['booking_no']
                : generateMilestoneBookingId($conn);

            $upd = $conn->prepare("UPDATE meetup_registrations SET booking_no = ?, status = 'APPROVED' WHERE id = ?");
            $upd->bind_param("si", $final_booking_no, $reg_id);
            if ($upd->execute()) {
                $admin_msg = "Payment Approved! Official Booking ID generated: " . $final_booking_no;
            } else {
                $admin_err = "Failed to approve registration.";
            }
            $upd->close();
        }
        $stmt->close();
    } elseif ($_POST['admin_action'] === 'reject_payment' && $reg_id > 0) {
        $upd = $conn->prepare("UPDATE meetup_registrations SET status = 'REJECTED' WHERE id = ?");
        $upd->bind_param("i", $reg_id);
        if ($upd->execute()) {
            $admin_msg = "Registration marked as REJECTED.";
        }
        $upd->close();
    }
}

// Fetch All Registrations
$registrations = [];
$query = "SELECT * FROM meetup_registrations ORDER BY id DESC";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel - Meetup Registrations | Milestone Riding Club</title>

  <!-- Google Fonts: Barlow & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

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
      padding: 40px 24px 70px;
    }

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
      font-size: clamp(26px, 3.5vw, 38px);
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

    /* Alert Messages */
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

    /* Stylish Table Container */
    .table-card {
      background: var(--bg-slate-charcoal);
      border: 1px solid var(--border-dark);
      border-top: 3px solid var(--re-red);
      border-radius: 2px;
      overflow-x: auto;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.8);
    }

    table.reg-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 960px;
    }

    table.reg-table thead {
      background: var(--bg-graphite);
      border-bottom: 1px solid var(--border-gold);
    }

    table.reg-table th {
      padding: 15px 16px;
      text-align: left;
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
      font-weight: 800;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      color: var(--re-gold);
    }

    table.reg-table td {
      padding: 14px 16px;
      font-size: 13.5px;
      color: var(--pure-white);
      border-bottom: 1px solid var(--border-dark);
      vertical-align: middle;
    }

    table.reg-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.03);
    }

    .booking-code {
      font-family: 'Barlow', sans-serif;
      font-weight: 800;
      font-size: 14px;
      letter-spacing: 0.8px;
      color: var(--re-gold);
    }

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

    .badge-approved {
      background: rgba(34, 197, 94, 0.16);
      border: 1px solid var(--green);
      color: #4ade80;
    }

    .badge-submitted {
      background: rgba(207, 163, 52, 0.16);
      border: 1px solid var(--re-gold);
      color: var(--re-gold);
    }

    .badge-pending {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: var(--silver-grey);
    }

    .badge-rejected {
      background: rgba(211, 30, 36, 0.18);
      border: 1px solid var(--re-red);
      color: #f87171;
    }

    /* Action Buttons */
    .action-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-view {
      padding: 7px 14px;
      background: var(--bg-graphite);
      border: 1px solid var(--border-gold);
      color: var(--pure-white);
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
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

    .btn-approve {
      padding: 7px 14px;
      background: var(--green);
      border: 1px solid var(--green);
      color: #052e16;
      font-family: 'Barlow', sans-serif;
      font-size: 12.5px;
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

    .btn-approve:hover {
      filter: brightness(1.1);
    }

    /* ================= VIEW DETAILS MODAL ================= */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(4px);
      z-index: 2000;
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
      max-width: 780px;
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
      font-size: 22px;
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

    .modal-body-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 24px;
    }

    .detail-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .detail-item {
      background: var(--bg-jet-black);
      padding: 10px 14px;
      border-left: 2px solid var(--re-gold);
    }

    .detail-item span {
      display: block;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #8f8f8f;
      margin-bottom: 2px;
    }

    .detail-item strong {
      font-size: 14px;
      color: var(--pure-white);
      word-break: break-word;
    }

    .screenshot-box {
      background: var(--bg-jet-black);
      border: 1px solid var(--border-gold);
      padding: 14px;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .screenshot-box img {
      width: 100%;
      max-height: 340px;
      object-fit: contain;
      border: 1px solid var(--border-dark);
      margin-bottom: 10px;
    }

    .modal-footer-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
      padding-top: 16px;
      border-top: 1px solid var(--border-dark);
    }

    .btn-reject {
      padding: 10px 18px;
      background: transparent;
      border: 1px solid var(--re-red);
      color: var(--re-red);
      font-family: 'Barlow', sans-serif;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      cursor: pointer;
    }

    .btn-reject:hover {
      background: var(--re-red);
      color: var(--pure-white);
    }

    @media (max-width: 720px) {
      .modal-body-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="admin-wrapper">

    <div class="admin-topbar">
      <div class="admin-title-group">
        <span>Milestone Riding Club Admin</span>
        <h1>MEETUP <em>REGISTRATIONS</em></h1>
      </div>

      <div class="stats-strip">
        <div class="stat-pill">
          <strong><?php echo count($registrations); ?></strong>
          <span>Total Entries</span>
        </div>
        <div class="stat-pill">
          <strong>
            <?php
              $approvedCount = count(array_filter($registrations, fn($r) => $r['status'] === 'APPROVED'));
              echo $approvedCount;
            ?>
          </strong>
          <span>Approved Passes</span>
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

    <div class="table-card">
      <table class="reg-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Booking ID</th>
            <th>Rider Name</th>
            <th>Bike Model</th>
            <th>Age / Contact</th>
            <th>UTR / Payment Ref</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($registrations)): ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 36px; color: var(--silver-grey);">
                No meetup registrations found yet.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($registrations as $index => $row): ?>
              <tr>
                <td><?php echo $index + 1; ?></td>
                <td>
                  <span class="booking-code"><?php echo htmlspecialchars($row['booking_no']); ?></span>
                </td>
                <td>
                  <strong><?php echo htmlspecialchars($row['rider_name']); ?></strong><br />
                  <small style="color: var(--silver-grey);"><?php echo htmlspecialchars($row['email']); ?></small>
                </td>
                <td><?php echo !empty($row['bike_name']) ? htmlspecialchars($row['bike_name']) : '<span style="color:#777;">Not Provided</span>'; ?></td>
                <td>
                  <?php echo intval($row['age']); ?> Yrs &bull; <?php echo htmlspecialchars($row['contact']); ?>
                </td>
                <td>
                  <?php echo !empty($row['payment_utr']) ? htmlspecialchars($row['payment_utr']) : '<span style="color:#777;">—</span>'; ?>
                </td>
                <td>
                  <?php if ($row['status'] === 'APPROVED'): ?>
                    <span class="badge-status badge-approved">Approved</span>
                  <?php elseif ($row['status'] === 'PAYMENT_SUBMITTED'): ?>
                    <span class="badge-status badge-submitted">Payment Submitted</span>
                  <?php elseif ($row['status'] === 'REJECTED'): ?>
                    <span class="badge-status badge-rejected">Rejected</span>
                  <?php else: ?>
                    <span class="badge-status badge-pending">Pending Payment</span>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="action-group">
                    <button
                      type="button"
                      class="btn-view"
                      onclick='openDetailsModal(<?php echo json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                    >
                      <i class="fa-solid fa-eye"></i> View
                    </button>

                    <?php if ($row['status'] !== 'APPROVED'): ?>
                      <form method="POST" action="" style="display:inline;">
                        <input type="hidden" name="admin_action" value="approve_payment" />
                        <input type="hidden" name="reg_id" value="<?php echo intval($row['id']); ?>" />
                        <button type="submit" class="btn-approve" onclick="return confirm('Approve payment and generate MIL-RC booking ID?');">
                          <i class="fa-solid fa-check"></i> Approve
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

  <!-- ================= VIEW DETAILS & SCREENSHOT MODAL ================= -->
  <div class="modal-backdrop" id="detailsModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h2 id="modalBookingTitle">Registration Details</h2>
        <button type="button" class="modal-close" onclick="closeDetailsModal()"><i class="fa-solid fa-xmark"></i></button>
      </div>

      <div class="modal-body-grid">
        <div class="detail-list">
          <div class="detail-item">
            <span>Event Name</span>
            <strong id="mEventName"></strong>
          </div>
          <div class="detail-item">
            <span>Rider Name &amp; Age</span>
            <strong id="mRiderAge"></strong>
          </div>
          <div class="detail-item">
            <span>Bike Model</span>
            <strong id="mBikeName"></strong>
          </div>
          <div class="detail-item">
            <span>Contact &amp; Email</span>
            <strong id="mContactEmail"></strong>
          </div>
          <div class="detail-item">
            <span>Address</span>
            <strong id="mAddress"></strong>
          </div>
          <div class="detail-item">
            <span>Payment UTR / Transaction ID</span>
            <strong id="mPaymentUtr" style="color: var(--re-gold);"></strong>
          </div>
          <div class="detail-item">
            <span>Rider Remarks</span>
            <strong id="mRemarks"></strong>
          </div>
        </div>

        <div class="screenshot-box">
          <span style="font-family:'Barlow',sans-serif; font-size:12px; font-weight:800; letter-spacing:1.2px; text-transform:uppercase; color:var(--re-gold); margin-bottom:10px; display:block;">
            Payment Screenshot Proof
          </span>
          <div id="mScreenshotContainer"></div>
        </div>
      </div>

      <div class="modal-footer-actions">
        <form method="POST" action="" id="modalRejectForm">
          <input type="hidden" name="admin_action" value="reject_payment" />
          <input type="hidden" name="reg_id" id="mRejectRegId" value="" />
          <button type="submit" class="btn-reject" onclick="return confirm('Reject this registration?');">
            <i class="fa-solid fa-ban"></i> Reject
          </button>
        </form>

        <form method="POST" action="" id="modalApproveForm">
          <input type="hidden" name="admin_action" value="approve_payment" />
          <input type="hidden" name="reg_id" id="mApproveRegId" value="" />
          <button type="submit" class="btn-approve" style="padding: 10px 22px; font-size: 13.5px;">
            <i class="fa-solid fa-circle-check"></i> Approve &amp; Generate MIL-RC ID
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    const modal = document.getElementById('detailsModal');

    function openDetailsModal(data) {
      document.getElementById('modalBookingTitle').textContent = 'Pass: ' + data.booking_no + ' (' + data.status + ')';
      document.getElementById('mEventName').textContent = data.event_name;
      document.getElementById('mRiderAge').textContent = data.rider_name + ' (' + data.age + ' Years)';
      document.getElementById('mBikeName').textContent = data.bike_name ? data.bike_name : 'Not Specified';
      document.getElementById('mContactEmail').textContent = data.contact + ' | ' + data.email;
      document.getElementById('mAddress').textContent = data.address;
      document.getElementById('mPaymentUtr').textContent = data.payment_utr ? data.payment_utr : 'Not Submitted';
      document.getElementById('mRemarks').textContent = data.remarks ? data.remarks : 'No Remarks';

      document.getElementById('mApproveRegId').value = data.id;
      document.getElementById('mRejectRegId').value = data.id;

      const approveForm = document.getElementById('modalApproveForm');
      approveForm.style.display = (data.status === 'APPROVED') ? 'none' : 'inline-block';

      const screenshotContainer = document.getElementById('mScreenshotContainer');
      if (data.payment_screenshot && data.payment_screenshot.trim() !== '') {
        // Adjust relative path from admin/ folder to root uploads/payments/
        const imgPath = '../' + data.payment_screenshot;
        screenshotContainer.innerHTML = `
          <a href="${imgPath}" target="_blank" title="Open Full Image">
            <img src="${imgPath}" alt="Payment Screenshot" />
          </a>
          <small style="color: var(--silver-grey);">Click image to open full size</small>
        `;
      } else {
        screenshotContainer.innerHTML = `
          <div style="padding: 50px 15px; color: #777; font-size: 13px;">
            <i class="fa-solid fa-image-slash" style="font-size: 28px; display:block; margin-bottom:8px;"></i>
            No payment screenshot uploaded yet.
          </div>
        `;
      }

      modal.classList.add('open');
    }

    function closeDetailsModal() {
      modal.classList.remove('open');
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeDetailsModal();
      }
    });
  </script>

</body>
</html>