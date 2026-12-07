<?php
session_start();
require_once 'config/db.php';

// Event Configuration - Bengal Riders Meet 4.0 (BRM)
$event_name      = "BENGAL RIDERS MEET 4.O (BRM)";
$event_organizer = "Milestone Riding Club";
$event_date      = "31st January, 2027 (31/01/2027)";
$start_time      = "09:00 AM";
$event_venue     = "Arambagh";
$venue_map_url   = "https://maps.app.goo.gl/izBpYdKWmPa2oNdv9";
$entry_fee       = "₹249/- per person";

// Ensure upload directory exists
$upload_dir = "uploads/payments/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$error_msg = "";
$success_msg = "";
$current_booking = null;
$step = 1; // 1 = Form, 2 = QR & Payment Proof, 3 = Confirmation / Digital Gate Pass

// STEP 1: Save Initial Rider Details BEFORE Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_step1') {
    $rider_name = trim($_POST['rider_name'] ?? '');
    $bike_name  = trim($_POST['bike_name'] ?? '');
    $age        = intval($_POST['age'] ?? 0);
    $contact    = trim($_POST['contact'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $address    = trim($_POST['address'] ?? '');

    if ($rider_name === '' || $age < 16 || $contact === '' || $email === '' || $address === '') {
        $error_msg = "Please fill in all required rider details properly (Minimum age 16+).";
    } else {
        // Generate temporary tracking booking no until admin approves & issues MIL-RC-XXXXXX
        $temp_booking_no = "TMP-" . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));

        $stmt = $conn->prepare("INSERT INTO meetup_registrations (booking_no, event_name, event_date, start_time, rider_name, bike_name, age, contact, email, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING_PAYMENT')");
        $stmt->bind_param("ssssssisss", $temp_booking_no, $event_name, $event_date, $start_time, $rider_name, $bike_name, $age, $contact, $email, $address);

        if ($stmt->execute()) {
            $inserted_id = $stmt->insert_id;
            $_SESSION['active_reg_id'] = $inserted_id;
            header("Location: register.php?reg_id=" . $inserted_id . "#registration-section");
            exit();
        } else {
            $error_msg = "Database error while saving registration: " . $conn->error;
        }
        $stmt->close();
    }
}

// STEP 2: Save Payment Screenshot (Required if no UTR) & Optional Payment ID / UPI UTR Number
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_payment') {
    $reg_id      = intval($_POST['reg_id'] ?? 0);
    $payment_utr = trim($_POST['payment_utr'] ?? '');
    $remarks     = trim($_POST['remarks'] ?? '');
    $screenshot_path = null;

    if ($reg_id <= 0) {
        $error_msg = "Invalid registration session.";
    } else {
        if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] === UPLOAD_ERR_OK) {
            $file_tmp  = $_FILES['payment_screenshot']['tmp_name'];
            $file_name = basename($_FILES['payment_screenshot']['name']);
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed)) {
                $new_file_name = "PAY_" . $reg_id . "_" . time() . "." . $file_ext;
                $target_file   = $upload_dir . $new_file_name;
                if (move_uploaded_file($file_tmp, $target_file)) {
                    $screenshot_path = $target_file;
                } else {
                    $error_msg = "Failed to upload screenshot file.";
                }
            } else {
                $error_msg = "Only JPG, JPEG, PNG, or WEBP images are allowed for payment screenshot.";
            }
        }

        // Screenshot is required since UTR is optional
        if ($error_msg === '' && $screenshot_path === null) {
            $error_msg = "Please upload your Payment Screenshot to verify your ₹249/- payment.";
        }

        if ($error_msg === '') {
            $stmt = $conn->prepare("UPDATE meetup_registrations SET payment_utr = ?, payment_screenshot = ?, remarks = ?, status = 'PAYMENT_SUBMITTED' WHERE id = ?");
            $stmt->bind_param("sssi", $payment_utr, $screenshot_path, $remarks, $reg_id);

            if ($stmt->execute()) {
                header("Location: register.php?reg_id=" . $reg_id . "&confirmed=1#registration-section");
                exit();
            } else {
                $error_msg = "Error updating payment details: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Lookup existing booking by ID or Contact/Booking No
if (isset($_GET['reg_id']) && intval($_GET['reg_id']) > 0) {
    $reg_id = intval($_GET['reg_id']);
    $stmt = $conn->prepare("SELECT * FROM meetup_registrations WHERE id = ?");
    $stmt->bind_param("i", $reg_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $current_booking = $row;
        if ($row['status'] === 'PENDING_PAYMENT') {
            $step = 2;
        } else {
            $step = 3;
        }
    }
    $stmt->close();
} elseif (isset($_GET['track']) && trim($_GET['track']) !== '') {
    $track_val = trim($_GET['track']);
    $stmt = $conn->prepare("SELECT * FROM meetup_registrations WHERE booking_no = ? OR contact = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("ss", $track_val, $track_val);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $current_booking = $row;
        $step = ($row['status'] === 'PENDING_PAYMENT') ? 2 : 3;
    } else {
        $error_msg = "No registration found with that Booking ID or Contact Number.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bengal Riders Meet 4.O (BRM) | Official Registration - Milestone Riding Club</title>

  <!-- Google Fonts: Teko, Rajdhani & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Rajdhani:wght@600;700&family=Teko:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="icon" href="Assets/icon.png" type="image/x-icon" />

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <style>
    :root {
      --brm-void: #070709;
      --brm-carbon: #101115;
      --brm-asphalt: #171920;
      --brm-steel: #22252e;
      --brm-red: #e11d24;
      --brm-red-glow: rgba(225, 29, 36, 0.35);
      --brm-gold: #f5b935;
      --brm-gold-bright: #ffd466;
      --brm-gold-glow: rgba(245, 185, 53, 0.28);
      --brm-white: #ffffff;
      --brm-silver: #a7aebd;
      --brm-green: #10b981;
      --brm-border: rgba(255, 255, 255, 0.09);
      --brm-border-gold: rgba(245, 185, 53, 0.42);
      --font-display: 'Teko', sans-serif;
      --font-tech: 'Rajdhani', sans-serif;
      --font-body: 'Plus Jakarta Sans', sans-serif;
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
      background-color: var(--brm-void);
      color: var(--brm-white);
      font-family: var(--font-body);
      scroll-behavior: smooth;
    }

    .brm-wrap {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 1220px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* ================= 1. HERO EVENT BANNER ================= */
    .brm-hero-banner {
      position: relative;
      width: 100%;
      padding: 68px 0 56px;
      background:
        linear-gradient(180deg, rgba(7, 7, 9, 0.72) 0%, rgba(7, 7, 9, 0.92) 70%, var(--brm-void) 100%),
        url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1800&q=85') center/cover no-repeat;
      border-bottom: 1px solid var(--brm-border-gold);
    }

    .brm-grid-overlay {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
      background-size: 40px 40px;
      pointer-events: none;
    }

    .brm-hero-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 24px;
      margin-bottom: 34px;
    }

    .brm-org-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 6px 14px;
      background: rgba(225, 29, 36, 0.16);
      border: 1px solid rgba(225, 29, 36, 0.55);
      border-left: 4px solid var(--brm-red);
      border-radius: 2px;
      font-family: var(--font-tech);
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--brm-white);
      margin-bottom: 14px;
    }

    .brm-org-pill span {
      color: var(--brm-gold);
    }

    .brm-hero-title {
      font-family: var(--font-display);
      font-size: clamp(46px, 7vw, 84px);
      font-weight: 700;
      line-height: 0.92;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brm-white);
      margin-bottom: 10px;
    }

    .brm-hero-title .edition-num {
      color: var(--brm-gold);
      text-shadow: 0 0 28px var(--brm-gold-glow);
    }

    .brm-hero-sub {
      font-family: var(--font-tech);
      font-size: clamp(16px, 2vw, 21px);
      font-weight: 700;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--brm-silver);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px;
    }

    .brm-hero-sub .tag-chip {
      color: var(--brm-gold-bright);
      background: rgba(245, 185, 53, 0.10);
      border: 1px solid rgba(245, 185, 53, 0.28);
      padding: 3px 10px;
      border-radius: 2px;
      font-size: 13px;
      letter-spacing: 1px;
    }

    /* Quick Pass Tracker Box in Hero */
    .brm-tracker-card {
      background: rgba(16, 17, 21, 0.92);
      border: 1px solid var(--brm-border-gold);
      border-top: 3px solid var(--brm-gold);
      padding: 16px 18px;
      border-radius: 2px;
      min-width: 320px;
      max-width: 100%;
    }

    .brm-tracker-label {
      font-family: var(--font-tech);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brm-gold);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .brm-track-form {
      display: flex;
      gap: 8px;
    }

    .brm-track-input {
      flex: 1;
      height: 42px;
      padding: 0 12px;
      background: var(--brm-void);
      border: 1px solid var(--brm-border);
      border-radius: 2px;
      color: var(--brm-white);
      font-family: var(--font-body);
      font-size: 13px;
      outline: none;
    }

    .brm-track-input:focus {
      border-color: var(--brm-gold);
    }

    .brm-track-btn {
      height: 42px;
      padding: 0 16px;
      background: var(--brm-gold);
      border: 1px solid var(--brm-gold);
      border-radius: 2px;
      color: var(--brm-void);
      font-family: var(--font-tech);
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .brm-track-btn:hover {
      background: var(--brm-red);
      border-color: var(--brm-red);
      color: var(--brm-white);
    }

    /* Key Event Telemetry Strip (4 Big Cards) */
    .brm-telemetry-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
    }

    .brm-tele-card {
      background: linear-gradient(145deg, rgba(23, 25, 32, 0.95), rgba(12, 13, 16, 0.98));
      border: 1px solid var(--brm-border);
      border-bottom: 3px solid var(--brm-gold);
      padding: 18px 20px;
      border-radius: 2px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .brm-tele-card.highlight-fee {
      border-color: var(--brm-border-gold);
      border-bottom: 3px solid var(--brm-red);
      background: linear-gradient(145deg, rgba(225, 29, 36, 0.16), rgba(16, 17, 21, 0.98));
    }

    .brm-tele-icon {
      width: 46px;
      height: 46px;
      background: rgba(245, 185, 53, 0.12);
      border: 1px solid var(--brm-border-gold);
      border-radius: 2px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--brm-gold);
      font-size: 20px;
      flex-shrink: 0;
    }

    .brm-tele-card.highlight-fee .brm-tele-icon {
      background: var(--brm-red);
      border-color: var(--brm-red);
      color: var(--brm-white);
    }

    .brm-tele-meta small {
      display: block;
      font-family: var(--font-tech);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brm-silver);
      margin-bottom: 2px;
    }

    .brm-tele-meta strong {
      display: block;
      font-family: var(--font-display);
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 0.6px;
      line-height: 1.05;
      color: var(--brm-white);
      text-transform: uppercase;
    }

    .brm-tele-meta a.map-btn-mini {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-top: 4px;
      font-family: var(--font-tech);
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--brm-gold);
      text-decoration: none;
    }

    .brm-tele-meta a.map-btn-mini:hover {
      color: var(--brm-white);
      text-decoration: underline;
    }

    /* ================= 2. ONLINE REGISTRATION FORM SECTION (DIRECTLY AFTER HERO) ================= */
    .brm-form-section {
      padding: 58px 0;
      background: radial-gradient(circle at 50% 0%, rgba(225, 29, 36, 0.08), transparent 65%);
      border-bottom: 1px solid var(--brm-border);
    }

    .brm-form-container {
      max-width: 880px;
      margin: 0 auto;
    }

    .alert-box {
      padding: 15px 18px;
      border-radius: 2px;
      margin-bottom: 24px;
      font-size: 14.5px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .alert-error {
      background: rgba(225, 29, 36, 0.16);
      border: 1px solid var(--brm-red);
      color: #fca5a5;
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.15);
      border: 1px solid var(--brm-green);
      color: #6ee7b7;
    }

    .brm-form-card {
      background: var(--brm-carbon);
      border: 1px solid var(--brm-border-gold);
      border-top: 4px solid var(--brm-red);
      border-radius: 3px;
      padding: 36px;
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.85);
    }

    .brm-urgency-strip {
      background: linear-gradient(90deg, rgba(225, 29, 36, 0.22), rgba(245, 185, 53, 0.14));
      border: 1px solid rgba(225, 29, 36, 0.5);
      padding: 12px 18px;
      border-radius: 2px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .brm-urgency-strip span {
      font-family: var(--font-tech);
      font-size: 16px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-white);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .brm-urgency-strip span i {
      color: var(--brm-gold);
    }

    .brm-urgency-strip strong {
      font-family: var(--font-display);
      font-size: 24px;
      letter-spacing: 0.8px;
      color: var(--brm-gold-bright);
    }

    /* Stepper Bar */
    .brm-stepper {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 28px;
      padding-bottom: 20px;
      border-bottom: 1px solid var(--brm-border);
    }

    .brm-step-item {
      padding: 11px 14px;
      background: var(--brm-asphalt);
      border: 1px solid var(--brm-border);
      border-radius: 2px;
      text-align: center;
      font-family: var(--font-tech);
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-silver);
    }

    .brm-step-item.active {
      background: var(--brm-gold);
      border-color: var(--brm-gold);
      color: var(--brm-void);
      box-shadow: 0 0 18px var(--brm-gold-glow);
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      font-family: var(--font-tech);
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-silver);
      margin-bottom: 7px;
    }

    .form-group label span.req {
      color: var(--brm-red);
    }

    .form-group label span.opt {
      color: var(--brm-gold);
      font-size: 12px;
      font-weight: 600;
    }

    .form-control {
      width: 100%;
      padding: 13px 15px;
      background: var(--brm-void);
      border: 1px solid var(--brm-border);
      border-radius: 2px;
      color: var(--brm-white);
      font-family: var(--font-body);
      font-size: 14.5px;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control:focus {
      border-color: var(--brm-gold);
      box-shadow: 0 0 0 2px rgba(245, 185, 53, 0.15);
    }

    textarea.form-control {
      resize: vertical;
      min-height: 86px;
    }

    .btn-brm-primary {
      width: 100%;
      padding: 15px 24px;
      background: linear-gradient(90deg, var(--brm-gold) 0%, #e09f1f 100%);
      color: var(--brm-void);
      font-family: var(--font-display);
      font-size: 25px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: 1px solid var(--brm-gold);
      border-radius: 2px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s ease;
    }

    .btn-brm-primary:hover {
      background: var(--brm-red);
      border-color: var(--brm-red);
      color: var(--brm-white);
      box-shadow: 0 8px 25px var(--brm-red-glow);
    }

    /* STEP 2: QR CODE & PAYMENT PROOF */
    .qr-payment-box {
      text-align: center;
      padding: 28px 24px;
      background: var(--brm-void);
      border: 1px solid var(--brm-border-gold);
      border-radius: 3px;
    }

    .qr-frame {
      width: 220px;
      height: 220px;
      margin: 0 auto 16px;
      background: #ffffff;
      padding: 10px;
      border-radius: 3px;
      border: 3px solid var(--brm-gold);
      box-shadow: 0 0 25px var(--brm-gold-glow);
    }

    .qr-frame img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }

    .qr-scan-label {
      font-family: var(--font-display);
      font-size: 30px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-gold);
      margin-bottom: 6px;
    }

    .payment-proof-panel {
      display: none;
      margin-top: 24px;
      padding-top: 24px;
      border-top: 1px solid var(--brm-border);
      text-align: left;
    }

    .payment-proof-panel.open {
      display: block;
    }

    /* STEP 3: DIGITAL GATE PASS TICKET */
    .gate-pass-ticket {
      background: #060608;
      border: 1px solid var(--brm-border-gold);
      border-top: 4px solid var(--brm-gold);
      padding: 28px 26px;
      border-radius: 3px;
    }

    .ticket-header-banner {
      border: 1px solid rgba(255, 255, 255, 0.16);
      padding: 14px 18px;
      text-align: center;
      font-family: var(--font-display);
      font-size: clamp(24px, 3vw, 32px);
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brm-white);
      margin-bottom: 22px;
      background: var(--brm-carbon);
    }

    .ticket-header-banner span {
      color: var(--brm-gold);
    }

    .ticket-rows {
      display: flex;
      flex-direction: column;
      margin-bottom: 26px;
    }

    .ticket-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 6px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.09);
      font-size: 14px;
      gap: 12px;
    }

    .ticket-row span.label {
      color: var(--brm-silver);
      font-family: var(--font-tech);
      font-size: 15px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .ticket-row strong.val {
      color: var(--brm-white);
      font-weight: 700;
      text-align: right;
    }

    .status-active {
      color: var(--brm-green) !important;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .status-pending {
      color: var(--brm-gold) !important;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .status-rejected {
      color: var(--brm-red) !important;
      font-weight: 700;
    }

    .ticket-qr-center {
      text-align: center;
      margin: 22px 0 18px;
    }

    .ticket-qr-whitebox {
      width: 190px;
      height: 190px;
      background: #ffffff;
      padding: 10px;
      margin: 0 auto 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid var(--brm-gold);
    }

    .ticket-qr-whitebox img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .ticket-scan-caption {
      font-family: var(--font-tech);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brm-silver);
    }

    .ticket-warning-footer {
      text-align: center;
      font-family: var(--font-tech);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.8px;
      line-height: 1.65;
      text-transform: uppercase;
      color: var(--brm-gold);
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px dashed rgba(245, 185, 53, 0.35);
    }

    /* ================= 3. GRAND LUCKY DRAW SHOWCASE (BIG PRIZE BOXES) ================= */
    .brm-prizes-section {
      padding: 62px 0 54px;
      background: radial-gradient(circle at 50% 0%, rgba(245, 185, 53, 0.09), transparent 65%);
      border-bottom: 1px solid var(--brm-border);
    }

    .brm-section-head {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
      margin-bottom: 30px;
    }

    .brm-kicker {
      font-family: var(--font-tech);
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: var(--brm-red);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 4px;
    }

    .brm-kicker::before {
      content: "";
      width: 26px;
      height: 2px;
      background: var(--brm-gold);
    }

    .brm-heading-xl {
      font-family: var(--font-display);
      font-size: clamp(34px, 4.5vw, 54px);
      font-weight: 700;
      line-height: 0.98;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-white);
    }

    .brm-heading-xl span {
      color: var(--brm-gold);
    }

    .brm-lucky-rule-pill {
      background: rgba(225, 29, 36, 0.14);
      border: 1px solid rgba(225, 29, 36, 0.5);
      padding: 10px 16px;
      border-radius: 2px;
      font-family: var(--font-tech);
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: #fca5a5;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .brm-lucky-rule-pill i {
      color: var(--brm-gold);
    }

    .brm-prize-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .brm-prize-box {
      position: relative;
      background: linear-gradient(160deg, #181a22 0%, #0d0e12 100%);
      border: 1px solid var(--brm-border);
      border-top: 3px solid var(--brm-gold);
      border-radius: 3px;
      padding: 28px 24px;
      display: flex;
      align-items: center;
      gap: 20px;
      overflow: hidden;
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .brm-prize-box:hover {
      transform: translateY(-4px);
      border-color: var(--brm-gold);
      box-shadow: 0 14px 32px rgba(0, 0, 0, 0.75);
    }

    .brm-prize-box.rank-1 {
      border-top: 4px solid var(--brm-gold);
      border-color: var(--brm-border-gold);
      background: linear-gradient(145deg, rgba(245, 185, 53, 0.16) 0%, #111217 75%);
    }

    .brm-prize-box.rank-2 {
      border-top: 4px solid #e2e8f0;
      background: linear-gradient(145deg, rgba(226, 232, 240, 0.10) 0%, #111217 75%);
    }

    .brm-prize-box.rank-3 {
      border-top: 4px solid #d97706;
      background: linear-gradient(145deg, rgba(217, 119, 6, 0.12) 0%, #111217 75%);
    }

    .brm-prize-box.mega-bonus {
      grid-column: 1 / -1;
      border: 1px solid rgba(225, 29, 36, 0.55);
      border-left: 6px solid var(--brm-red);
      border-top: 1px solid rgba(225, 29, 36, 0.55);
      background: linear-gradient(90deg, rgba(225, 29, 36, 0.18) 0%, rgba(245, 185, 53, 0.10) 50%, #101116 100%);
      justify-content: space-between;
      flex-wrap: wrap;
      padding: 28px 30px;
    }

    .prize-watermark {
      position: absolute;
      right: 12px;
      bottom: -14px;
      font-family: var(--font-display);
      font-size: 86px;
      font-weight: 700;
      line-height: 1;
      color: rgba(255, 255, 255, 0.04);
      pointer-events: none;
      user-select: none;
    }

    .prize-icon-badge {
      width: 68px;
      height: 68px;
      border-radius: 3px;
      background: rgba(245, 185, 53, 0.12);
      border: 1px solid var(--brm-border-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 30px;
      color: var(--brm-gold);
      flex-shrink: 0;
    }

    .brm-prize-box.rank-1 .prize-icon-badge {
      background: var(--brm-gold);
      color: var(--brm-void);
      box-shadow: 0 0 22px var(--brm-gold-glow);
    }

    .brm-prize-box.mega-bonus .prize-icon-badge {
      background: var(--brm-red);
      border-color: var(--brm-red);
      color: var(--brm-white);
      width: 74px;
      height: 74px;
      font-size: 34px;
    }

    .prize-details {
      position: relative;
      z-index: 2;
    }

    .prize-rank-tag {
      display: inline-block;
      font-family: var(--font-tech);
      font-size: 13.5px;
      font-weight: 700;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: var(--brm-gold);
      margin-bottom: 3px;
    }

    .brm-prize-box.mega-bonus .prize-rank-tag {
      color: #fca5a5;
    }

    .prize-item-name {
      font-family: var(--font-display);
      font-size: clamp(30px, 3.2vw, 38px);
      font-weight: 700;
      line-height: 1;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--brm-white);
    }

    .mega-bonus-cta {
      position: relative;
      z-index: 2;
      background: rgba(7, 7, 9, 0.75);
      border: 1px solid var(--brm-border-gold);
      padding: 11px 20px;
      border-radius: 2px;
      font-family: var(--font-tech);
      font-size: 14.5px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-gold-bright);
    }

    /* ================= 4. EVENT ATTRACTIONS & CONTACT DETAILS SECTION ================= */
    .brm-details-bottom {
      padding: 62px 0 84px;
    }

    .brm-bottom-grid {
      display: grid;
      grid-template-columns: 1.25fr 0.75fr;
      gap: 32px;
      align-items: start;
    }

    .brm-panel-card {
      background: var(--brm-carbon);
      border: 1px solid var(--brm-border);
      border-top: 3px solid var(--brm-gold);
      border-radius: 3px;
      padding: 30px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.7);
    }

    .brm-panel-title {
      font-family: var(--font-display);
      font-size: 34px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--brm-white);
      line-height: 1;
      margin-bottom: 6px;
    }

    .brm-panel-title span {
      color: var(--brm-gold);
    }

    .brm-panel-desc {
      font-size: 14px;
      color: var(--brm-silver);
      margin-bottom: 22px;
    }

    .brm-attractions-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
    }

    .attraction-chip {
      background: var(--brm-asphalt);
      border: 1px solid var(--brm-border);
      border-left: 3px solid var(--brm-gold);
      padding: 13px 14px;
      border-radius: 2px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--brm-white);
      line-height: 1.35;
      transition: background 0.2s ease, border-color 0.2s ease;
    }

    .attraction-chip:hover {
      background: var(--brm-steel);
      border-left-color: var(--brm-red);
    }

    .attraction-chip i {
      color: var(--brm-gold);
      font-size: 16px;
      width: 20px;
      text-align: center;
      flex-shrink: 0;
    }

    /* Contact & Helpline Card */
    .brm-contact-card {
      background: linear-gradient(155deg, #161820, #0d0e12);
      border: 1px solid var(--brm-border-gold);
      border-top: 4px solid var(--brm-red);
      border-radius: 3px;
      padding: 30px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.7);
    }

    .contact-person-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 22px;
    }

    .contact-person-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 16px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--brm-border);
      border-radius: 2px;
      transition: border-color 0.2s ease;
    }

    .contact-person-row:hover {
      border-color: var(--brm-gold);
    }

    .contact-person-row .c-name {
      font-family: var(--font-tech);
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--brm-white);
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .contact-person-row .c-name i {
      color: var(--brm-red);
      font-size: 14px;
    }

    .contact-person-row a.c-phone {
      font-family: var(--font-tech);
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--brm-gold);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }

    .contact-person-row a.c-phone:hover {
      color: var(--brm-white);
    }

    .brm-social-footer-box {
      padding-top: 18px;
      border-top: 1px solid var(--brm-border);
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .brm-social-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .brm-social-tags span {
      background: rgba(245, 185, 53, 0.10);
      border: 1px solid rgba(245, 185, 53, 0.3);
      color: var(--brm-gold-bright);
      font-family: var(--font-tech);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.8px;
      padding: 4px 10px;
      border-radius: 2px;
    }

    .btn-map-full {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px 16px;
      background: var(--brm-asphalt);
      border: 1px solid var(--brm-border-gold);
      border-radius: 2px;
      color: var(--brm-gold);
      font-family: var(--font-tech);
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-map-full:hover {
      background: var(--brm-gold);
      color: var(--brm-void);
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1024px) {
      .brm-telemetry-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .brm-prize-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .brm-bottom-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 640px) {
      .brm-hero-banner {
        padding: 46px 0 38px;
      }

      .brm-telemetry-grid,
      .brm-prize-grid,
      .brm-attractions-grid,
      .form-grid-2,
      .brm-stepper {
        grid-template-columns: 1fr;
      }

      .brm-form-card,
      .brm-panel-card,
      .brm-contact-card {
        padding: 22px 18px;
      }

      .brm-tracker-card {
        width: 100%;
        min-width: auto;
      }
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

  <!-- ================= 1. HERO SECTION: BENGAL RIDERS MEET 4.O ================= -->
  <header class="brm-hero-banner">
    <div class="brm-grid-overlay"></div>
    <div class="brm-wrap">

      <div class="brm-hero-top">
        <div>
          <div class="brm-org-pill">
            <i class="fa-solid fa-flag-checkered"></i> Organised by: <span>Milestone Riding Club</span>
          </div>
          <h1 class="brm-hero-title">
            BENGAL RIDERS MEET <span class="edition-num">4.O</span>
          </h1>
          <div class="brm-hero-sub">
            <span>BENGAL RIDERS MEET (BRM)</span>
            <span class="tag-chip">@milestone_riding_club</span>
            <span class="tag-chip">#bengal_riders_meet</span>
            <span class="tag-chip">#BRM</span>
          </div>
        </div>

        <!-- Track Existing Pass -->
        <div class="brm-tracker-card">
          <div class="brm-tracker-label">
            <i class="fa-solid fa-ticket"></i> Already Registered? Track Pass
          </div>
          <form method="GET" action="register.php#registration-section" class="brm-track-form">
            <input type="text" name="track" class="brm-track-input" placeholder="Booking ID or Mobile No." required />
            <button type="submit" class="brm-track-btn">Track</button>
          </form>
        </div>
      </div>

      <!-- 4 Telemetry Event Cards -->
      <div class="brm-telemetry-grid">
        <div class="brm-tele-card">
          <div class="brm-tele-icon"><i class="fa-solid fa-calendar-check"></i></div>
          <div class="brm-tele-meta">
            <small>Save The Date</small>
            <strong>31st Jan, 2027</strong>
            <span style="font-size: 12px; color: var(--brm-silver);">31/01/2027</span>
          </div>
        </div>

        <div class="brm-tele-card">
          <div class="brm-tele-icon"><i class="fa-solid fa-clock"></i></div>
          <div class="brm-tele-meta">
            <small>Reporting &amp; Start Time</small>
            <strong>09:00 AM</strong>
            <span style="font-size: 12px; color: var(--brm-silver);">Sharp Flag-Off</span>
          </div>
        </div>

        <div class="brm-tele-card">
          <div class="brm-tele-icon"><i class="fa-solid fa-location-dot"></i></div>
          <div class="brm-tele-meta">
            <small>Official Venue</small>
            <strong>Arambagh</strong>
            <a href="<?php echo htmlspecialchars($venue_map_url); ?>" target="_blank" rel="noopener" class="map-btn-mini">
              <i class="fa-solid fa-diamond-turn-right"></i> Open Google Map
            </a>
          </div>
        </div>

        <div class="brm-tele-card highlight-fee">
          <div class="brm-tele-icon"><i class="fa-solid fa-indian-rupee-sign"></i></div>
          <div class="brm-tele-meta">
            <small>Registration Fees</small>
            <strong>249/- Per Person</strong>
            <span style="font-size: 12px; color: var(--brm-gold-bright);">Includes Food, Goodies &amp; Lucky Draw</span>
          </div>
        </div>
      </div>

    </div>
  </header>

  <!-- ================= 2. ONLINE REGISTRATION FORM SECTION ================= -->
  <section class="brm-form-section" id="registration-section">
    <div class="brm-wrap">
      <div class="brm-form-container">

        <?php if ($error_msg !== ''): ?>
          <div class="alert-box alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?php echo htmlspecialchars($error_msg); ?></span>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['confirmed']) && $_GET['confirmed'] == '1'): ?>
          <div class="alert-box alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>Payment screenshot submitted successfully! Only sold passes make it to the Lucky Draw bucket. Our team will verify your payment and activate your official <strong>MIL-RC-XXXXXX</strong> BRM 4.O Pass shortly.</span>
          </div>
        <?php endif; ?>

        <div class="brm-form-card">

          <div class="brm-urgency-strip">
            <span><i class="fa-solid fa-biohazard"></i> Register yourself as soon as you can — Online Registration Form</span>
            <strong>Fee: ₹249/-</strong>
          </div>

          <div class="brm-stepper">
            <div class="brm-step-item <?php echo ($step === 1) ? 'active' : ''; ?>">1. Online Registration</div>
            <div class="brm-step-item <?php echo ($step === 2) ? 'active' : ''; ?>">2. QR Payment (₹249)</div>
            <div class="brm-step-item <?php echo ($step === 3) ? 'active' : ''; ?>">3. BRM Gate Pass</div>
          </div>

          <?php if ($step === 1): ?>
            <!-- ================= STEP 1: RIDER REGISTRATION FORM ================= -->
            <form method="POST" action="register.php#registration-section">
              <input type="hidden" name="action" value="save_step1" />

              <div class="form-group">
                <label>Event Name &amp; Venue</label>
                <input type="text" class="form-control" value="BENGAL RIDERS MEET 4.O (BRM) — ARAMBAGH (31/01/2027)" readonly />
              </div>

              <div class="form-grid-2">
                <div class="form-group">
                  <label>Rider Full Name <span class="req">*</span></label>
                  <input type="text" name="rider_name" class="form-control" placeholder="Enter your full name" required />
                </div>

                <div class="form-group">
                  <label>Bike Name / Model <span class="opt">(Optional)</span></label>
                  <input type="text" name="bike_name" class="form-control" placeholder="e.g. Royal Enfield Himalayan / R15" />
                </div>
              </div>

              <div class="form-grid-2">
                <div class="form-group">
                  <label>Rider Age <span class="req">*</span></label>
                  <input type="number" name="age" min="16" max="80" class="form-control" placeholder="e.g. 24" required />
                </div>

                <div class="form-group">
                  <label>Contact / WhatsApp No. <span class="req">*</span></label>
                  <input type="tel" name="contact" class="form-control" placeholder="e.g. +91 9876543210" required />
                </div>
              </div>

              <div class="form-group">
                <label>Email Address <span class="req">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="rider@example.com" required />
              </div>

              <div class="form-group">
                <label>Full Address &amp; Riding Club Name <span class="req">*</span></label>
                <textarea name="address" class="form-control" placeholder="Village/Street, City, District, Pin Code (Mention your Riding Club name if applicable)" required></textarea>
              </div>

              <button type="submit" class="btn-brm-primary">
                <span>Save &amp; Proceed to Pay ₹249/-</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </form>

          <?php elseif ($step === 2 && $current_booking): ?>
            <!-- ================= STEP 2: QR CODE & PAYMENT PROOF ================= -->
            <div class="qr-payment-box">
              <div class="qr-frame">
                <img src="Assets/qr.png" alt="Milestone Riding Club Payment QR" />
              </div>
              <div class="qr-scan-label">Scan QR To Pay ₹249/- Per Person</div>
              <p style="font-size: 13.5px; color: var(--brm-silver); margin-bottom: 18px;">
                Rider: <strong style="color: #fff;"><?php echo htmlspecialchars($current_booking['rider_name']); ?></strong> |
                Temp Ref: <strong style="color: var(--brm-gold);"><?php echo htmlspecialchars($current_booking['booking_no']); ?></strong>
              </p>

              <button type="button" id="showPaymentProofBtn" class="btn-brm-primary" style="max-width: 340px;">
                <i class="fa-solid fa-check-circle"></i>
                <span>Payment Done</span>
              </button>

              <!-- Hidden until "Payment Done" is clicked -->
              <div class="payment-proof-panel" id="paymentProofPanel">
                <form method="POST" action="register.php#registration-section" enctype="multipart/form-data">
                  <input type="hidden" name="action" value="submit_payment" />
                  <input type="hidden" name="reg_id" value="<?php echo intval($current_booking['id']); ?>" />

                  <div class="form-group">
                    <label>Upload Payment Screenshot <span class="req">*</span></label>
                    <input type="file" name="payment_screenshot" accept="image/*" class="form-control" required />
                  </div>

                  <div class="form-group">
                    <label>Payment ID / UPI UTR Number <span class="opt">(Optional)</span></label>
                    <input type="text" name="payment_utr" class="form-control" placeholder="Enter 12-digit UTR / Transaction ID (Optional)" />
                  </div>

                  <div class="form-group">
                    <label>Remarks <span class="opt">(Optional)</span></label>
                    <textarea name="remarks" class="form-control" placeholder="Any note for Milestone Riding Club organizers..."></textarea>
                  </div>

                  <button type="submit" class="btn-brm-primary">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Submit Payment Proof</span>
                  </button>
                </form>
              </div>
            </div>

          <?php elseif ($step === 3 && $current_booking): ?>
            <!-- ================= STEP 3: DIGITAL GATE PASS / CONFIRMATION ================= -->
            <?php
              $isApproved = ($current_booking['status'] === 'APPROVED');
              $isRejected = ($current_booking['status'] === 'REJECTED');
            ?>
            <div class="gate-pass-ticket">
              <div class="ticket-header-banner">
                <?php if ($isApproved): ?>
                  <span><?php echo htmlspecialchars($current_booking['booking_no']); ?></span>
                <?php else: ?>
                  <?php echo htmlspecialchars($current_booking['event_name']); ?>
                <?php endif; ?>
              </div>

              <div class="ticket-rows">
                <div class="ticket-row">
                  <span class="label">Booking &amp; Lucky Draw ID</span>
                  <strong class="val" style="color: var(--brm-gold);">
                    <?php echo $isApproved ? htmlspecialchars($current_booking['booking_no']) : 'PENDING APPROVAL (' . htmlspecialchars($current_booking['booking_no']) . ')'; ?>
                  </strong>
                </div>

                <div class="ticket-row">
                  <span class="label">Rider Name</span>
                  <strong class="val"><?php echo htmlspecialchars($current_booking['rider_name']); ?></strong>
                </div>

                <?php if (!empty($current_booking['bike_name'])): ?>
                <div class="ticket-row">
                  <span class="label">Bike Model</span>
                  <strong class="val"><?php echo htmlspecialchars($current_booking['bike_name']); ?></strong>
                </div>
                <?php endif; ?>

                <div class="ticket-row">
                  <span class="label">Pass Status</span>
                  <?php if ($isApproved): ?>
                    <strong class="val status-active">ACTIVE &bull; ENTERED IN LUCKY DRAW</strong>
                  <?php elseif ($isRejected): ?>
                    <strong class="val status-rejected">REJECTED &bull; CONTACT ORGANIZER</strong>
                  <?php else: ?>
                    <strong class="val status-pending">VERIFICATION PENDING &bull; PAYMENT SUBMITTED</strong>
                  <?php endif; ?>
                </div>

                <div class="ticket-row">
                  <span class="label">Event Date</span>
                  <strong class="val"><?php echo htmlspecialchars($current_booking['event_date']); ?></strong>
                </div>

                <div class="ticket-row">
                  <span class="label">Reporting Time</span>
                  <strong class="val"><?php echo htmlspecialchars($current_booking['start_time']); ?></strong>
                </div>

                <div class="ticket-row">
                  <span class="label">Venue</span>
                  <strong class="val"><?php echo htmlspecialchars($event_venue); ?> (Milestone Riding Club)</strong>
                </div>
              </div>

              <div class="ticket-qr-center">
                <div class="ticket-qr-whitebox">
                  <?php
                    $qr_payload = urlencode("BRM4.0-PASS|" . $current_booking['booking_no'] . "|" . $current_booking['rider_name'] . "|" . $current_booking['status']);
                  ?>
                  <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $qr_payload; ?>" alt="Ticket Verification QR" />
                </div>
                <div class="ticket-scan-caption">SCAN TO VERIFY THIS BRM 4.O GATE PASS</div>
              </div>

              <div class="ticket-warning-footer">
                PLEASE KEEP THIS TICKET SAFE.<br />
                THIS IS YOUR GATE PASS FOR ENTRY TO <?php echo htmlspecialchars($current_booking['event_name']); ?> AT <?php echo strtoupper(htmlspecialchars($event_venue)); ?>.<br />
                ONLY SOLD PASSES MAKE IT TO THE GRAND LUCKY DRAW BUCKET.
              </div>
            </div>

            <div style="margin-top: 18px; text-align: center;">
              <a href="register.php#registration-section" style="color: var(--brm-gold); font-family: var(--font-tech); font-size: 15px; text-decoration: none; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;">
                <i class="fa-solid fa-plus"></i> Register Another Rider
              </a>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </section>

  <!-- ================= 3. GRAND LUCKY DRAW BIG PRIZE BOXES ================= -->
  <section class="brm-prizes-section">
    <div class="brm-wrap">
      <div class="brm-section-head">
        <div>
          <div class="brm-kicker">Register Yourself &amp; Stand A Chance To Win</div>
          <h2 class="brm-heading-xl">GRAND LUCKY DRAW <span>EXCITING PRIZES</span></h2>
        </div>
        <div class="brm-lucky-rule-pill">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <span>Only sold passes make it to the Lucky Draw bucket</span>
        </div>
      </div>

      <div class="brm-prize-grid">
        <!-- 1st Prize -->
        <div class="brm-prize-box rank-1">
          <span class="prize-watermark">01</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-trophy"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">1st Grand Prize</span>
            <h3 class="prize-item-name">Top Box</h3>
          </div>
        </div>

        <!-- 2nd Prize -->
        <div class="brm-prize-box rank-2">
          <span class="prize-watermark">02</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-vest"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">2nd Grand Prize</span>
            <h3 class="prize-item-name">Riding Jacket</h3>
          </div>
        </div>

        <!-- 3rd Prize -->
        <div class="brm-prize-box rank-3">
          <span class="prize-watermark">03</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-helmet-safety"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">3rd Grand Prize</span>
            <h3 class="prize-item-name">Axor Helmet</h3>
          </div>
        </div>

        <!-- 4th Prize -->
        <div class="brm-prize-box">
          <span class="prize-watermark">04</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-headset"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">4th Prize</span>
            <h3 class="prize-item-name">Intercom</h3>
          </div>
        </div>

        <!-- 5th Prize -->
        <div class="brm-prize-box">
          <span class="prize-watermark">05</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-shield-halved"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">5th Prize</span>
            <h3 class="prize-item-name">Kneeguard</h3>
          </div>
        </div>

        <!-- 6th Prize -->
        <div class="brm-prize-box">
          <span class="prize-watermark">06</span>
          <div class="prize-icon-badge"><i class="fa-solid fa-shirt"></i></div>
          <div class="prize-details">
            <span class="prize-rank-tag">6th Prize</span>
            <h3 class="prize-item-name">T-Shirt</h3>
          </div>
        </div>

        <!-- Mega Bonus Lucky Draw -->
        <div class="brm-prize-box mega-bonus">
          <div style="display: flex; align-items: center; gap: 20px;">
            <div class="prize-icon-badge"><i class="fa-solid fa-gift"></i></div>
            <div class="prize-details">
              <span class="prize-rank-tag">Special Bumper Lucky Draw</span>
              <h3 class="prize-item-name">10 Pcs Vega Helmet</h3>
            </div>
          </div>
          <div class="mega-bonus-cta">
            <i class="fa-solid fa-ticket"></i> 10 Lucky Riders Will Win Vega Helmets!
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 4. EVENT PROGRAM, INCLUSIONS & CONTACT DETAILS ================= -->
  <section class="brm-details-bottom">
    <div class="brm-wrap">
      <div class="brm-bottom-grid">

        <!-- Left: Full Event Program & Inclusions -->
        <div class="brm-panel-card">
          <h2 class="brm-panel-title">EVENT PROGRAM &amp; <span>INCLUSIONS</span></h2>
          <p class="brm-panel-desc">Everything included with your ₹249/- Bengal Riders Meet 4.O registration pass:</p>

          <div class="brm-attractions-grid">
            <div class="attraction-chip"><i class="fa-solid fa-box-open"></i><span>Welcome Food Packet</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-mug-hot"></i><span>Tea &amp; Water</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-flag-checkered"></i><span>Rally Program</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-motorcycle"></i><span>Gathering of Travel Enthusiast Motorcyclists From All Around</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-camera-retro"></i><span>Selfie Zone</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-fire-flame-curved"></i><span>Bengal Survival Challenge</span></div>
            <div class="attraction-chip"><i class="fa-brands fa-youtube"></i><span>Renowned YouTuber Meet</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-utensils"></i><span>Lunch</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-heart-pulse"></i><span>Rider's Health Checkup</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-award"></i><span>Motorcycle Club Felicitations</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-music"></i><span>DJ Program</span></div>
            <div class="attraction-chip"><i class="fa-solid fa-gifts"></i><span>Goodies</span></div>
          </div>
        </div>

        <!-- Right: Contact & Support Helpline -->
        <aside class="brm-contact-card">
          <h2 class="brm-panel-title">CONTACT <span>HELPLINE</span></h2>
          <p class="brm-panel-desc">More details &amp; registration assistance by Milestone Riding Club:</p>

          <div class="contact-person-list">
            <div class="contact-person-row">
              <span class="c-name"><i class="fa-solid fa-user-shield"></i> Pritam</span>
              <a href="tel:7001242565" class="c-phone"><i class="fa-solid fa-phone"></i> 7001242565</a>
            </div>
            <div class="contact-person-row">
              <span class="c-name"><i class="fa-solid fa-user-shield"></i> Atin</span>
              <a href="tel:6297126929" class="c-phone"><i class="fa-solid fa-phone"></i> 6297126929</a>
            </div>
            <div class="contact-person-row">
              <span class="c-name"><i class="fa-solid fa-user-shield"></i> Rohit</span>
              <a href="tel:7890961761" class="c-phone"><i class="fa-solid fa-phone"></i> 7890961761</a>
            </div>
          </div>

          <div class="brm-social-footer-box">
            <a href="<?php echo htmlspecialchars($venue_map_url); ?>" target="_blank" rel="noopener" class="btn-map-full">
              <i class="fa-solid fa-location-dot"></i> Venue Location: Arambagh (Google Map)
            </a>
            <div class="brm-social-tags">
              <span>@milestone_riding_club</span>
              <span>#bengal_riders_meet</span>
              <span>#BRM</span>
            </div>
          </div>
        </aside>

      </div>
    </div>
  </section>

  <script>
    const showProofBtn = document.getElementById('showPaymentProofBtn');
    const proofPanel = document.getElementById('paymentProofPanel');

    if (showProofBtn && proofPanel) {
      showProofBtn.addEventListener('click', function () {
        proofPanel.classList.add('open');
        showProofBtn.style.display = 'none';
      });
    }
  </script>

</body>
</html>