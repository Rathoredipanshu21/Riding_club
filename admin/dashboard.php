<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

// Include your database connection file (adjust path/variable if needed)
include '../config/db.php';
// Fallback if connection variable is $con instead of $conn
if (!isset($conn) && isset($con)) {
    $conn = $con;
}

// ==========================================
// 1. FETCH SUMMARY STATS FROM MYSQL TABLES
// ==========================================

// Meetup Registrations Stats
$regTotal = 0;
$regApproved = 0;
$regPending = 0;
$regRejected = 0;

$regQuery = mysqli_query($conn, "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN LOWER(status) IN ('approved', 'confirmed', 'verified') THEN 1 ELSE 0 END) AS approved,
    SUM(CASE WHEN LOWER(status) = 'pending' OR status IS NULL OR status = '' THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN LOWER(status) IN ('rejected', 'cancelled') THEN 1 ELSE 0 END) AS rejected
    FROM `meetup_registrations`");
if ($regQuery && $row = mysqli_fetch_assoc($regQuery)) {
    $regTotal = (int)($row['total'] ?? 0);
    $regApproved = (int)($row['approved'] ?? 0);
    $regPending = (int)($row['pending'] ?? 0);
    $regRejected = (int)($row['rejected'] ?? 0);
}

// Contact Enquiries Stats
$enqTotal = 0;
$enqUnread = 0;
$enqResolved = 0;

$enqQuery = mysqli_query($conn, "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN LOWER(status) IN ('pending', 'unread', 'new', 'open') OR status IS NULL OR status = '' THEN 1 ELSE 0 END) AS unread,
    SUM(CASE WHEN LOWER(status) IN ('resolved', 'replied', 'closed', 'read') THEN 1 ELSE 0 END) AS resolved
    FROM `contact_enquiries`");
if ($enqQuery && $row = mysqli_fetch_assoc($enqQuery)) {
    $enqTotal = (int)($row['total'] ?? 0);
    $enqUnread = (int)($row['unread'] ?? 0);
    $enqResolved = (int)($row['resolved'] ?? 0);
}

// Gallery Stats
$galleryTotal = 0;
$galQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `gallery`");
if ($galQuery && $row = mysqli_fetch_assoc($galQuery)) {
    $galleryTotal = (int)($row['total'] ?? 0);
}

// Distinct Events Count
$eventsTotal = 0;
$evtQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT `event_name`) AS total FROM `meetup_registrations` WHERE `event_name` IS NOT NULL AND `event_name` != ''");
if ($evtQuery && $row = mysqli_fetch_assoc($evtQuery)) {
    $eventsTotal = (int)($row['total'] ?? 0);
}

// ==========================================
// 2. CHART DATA: LAST 6 MONTHS ACTIVITY (BAR GRAPH)
// ==========================================
$monthsLabels = [];
$monthlyRegs = [];
$monthlyEnqs = [];
$monthlyGals = [];

for ($i = 5; $i >= 0; $i--) {
    $ym = date('Y-m', strtotime("-$i months"));
    $monthsLabels[] = date('M Y', strtotime("-$i months"));
    $monthlyRegs[$ym] = 0;
    $monthlyEnqs[$ym] = 0;
    $monthlyGals[$ym] = 0;
}

$mRegQ = mysqli_query($conn, "SELECT DATE_FORMAT(`created_at`, '%Y-%m') AS ym, COUNT(*) AS cnt FROM `meetup_registrations` WHERE `created_at` >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY ym");
if ($mRegQ) {
    while ($r = mysqli_fetch_assoc($mRegQ)) {
        if (isset($monthlyRegs[$r['ym']])) $monthlyRegs[$r['ym']] = (int)$r['cnt'];
    }
}

$mEnqQ = mysqli_query($conn, "SELECT DATE_FORMAT(`created_at`, '%Y-%m') AS ym, COUNT(*) AS cnt FROM `contact_enquiries` WHERE `created_at` >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY ym");
if ($mEnqQ) {
    while ($r = mysqli_fetch_assoc($mEnqQ)) {
        if (isset($monthlyEnqs[$r['ym']])) $monthlyEnqs[$r['ym']] = (int)$r['cnt'];
    }
}

$mGalQ = mysqli_query($conn, "SELECT DATE_FORMAT(`created_at`, '%Y-%m') AS ym, COUNT(*) AS cnt FROM `gallery` WHERE `created_at` >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY ym");
if ($mGalQ) {
    while ($r = mysqli_fetch_assoc($mGalQ)) {
        if (isset($monthlyGals[$r['ym']])) $monthlyGals[$r['ym']] = (int)$r['cnt'];
    }
}

// ==========================================
// 3. CHART DATA: TOP BIKES & EVENT BREAKDOWN
// ==========================================
$bikeLabels = [];
$bikeCounts = [];
$bikeQ = mysqli_query($conn, "SELECT `bike_name`, COUNT(*) AS cnt FROM `meetup_registrations` WHERE `bike_name` IS NOT NULL AND `bike_name` != '' GROUP BY `bike_name` ORDER BY cnt DESC LIMIT 6");
if ($bikeQ) {
    while ($r = mysqli_fetch_assoc($bikeQ)) {
        $bikeLabels[] = $r['bike_name'];
        $bikeCounts[] = (int)$r['cnt'];
    }
}

// ==========================================
// 4. RECENT RECORDS TABLES
// ==========================================
$recentRegs = mysqli_query($conn, "SELECT `id`, `booking_no`, `event_name`, `event_date`, `rider_name`, `bike_name`, `contact`, `status`, `created_at` FROM `meetup_registrations` ORDER BY `id` DESC LIMIT 5");
$recentEnqs = mysqli_query($conn, "SELECT `id`, `full_name`, `contact_no`, `subject`, `status`, `created_at` FROM `contact_enquiries` ORDER BY `id` DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Milestone Riding Club</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
            --border-gold: rgba(207, 163, 52, 0.4);
        }

        * {
            font-style: normal !important;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-jet-black);
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 28px 28px;
            color: var(--pure-white);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        .heading-font {
            font-family: 'Barlow', sans-serif;
        }

        .stat-card {
            background: var(--bg-slate-charcoal);
            border: 1px solid var(--border-dark);
            border-left: 3px solid var(--re-gold);
            border-radius: 2px;
            transition: all 0.25s ease;
        }

        .stat-card:hover {
            border-color: var(--border-gold);
            border-left-color: var(--re-red);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.5);
        }

        .panel-box {
            background: var(--bg-slate-charcoal);
            border: 1px solid var(--border-dark);
            border-top: 2px solid var(--re-gold);
            border-radius: 2px;
        }

        .table-row {
            border-bottom: 1px solid var(--border-dark);
            transition: background 0.2s ease;
        }

        .table-row:hover {
            background: rgba(207, 163, 52, 0.06);
        }

        .badge-approved {
            background: rgba(34, 197, 94, 0.14);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.35);
        }

        .badge-pending {
            background: rgba(207, 163, 52, 0.15);
            color: #cfa334;
            border: 1px solid rgba(207, 163, 52, 0.4);
        }

        .badge-rejected {
            background: rgba(211, 30, 36, 0.15);
            color: #f87171;
            border: 1px solid rgba(211, 30, 36, 0.4);
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }
        ::-webkit-scrollbar-thumb {
            background: #cfa334;
            border-radius: 2px;
        }
    </style>
</head>
<body class="p-4 sm:p-6 lg:p-8">

    <!-- Top Welcome & Date Strip -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-white/10">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-[#d31e24] inline-block"></span>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#cfa334]">Live Club Analytics</span>
            </div>
            <h1 class="heading-font text-2xl sm:text-3xl font-black uppercase tracking-wide text-white mt-1">
                Milestone Riding Club <span class="text-[#d31e24]">Overview</span>
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="registration.php" class="heading-font bg-[#cfa334] hover:bg-[#d31e24] text-[#0a0a0a] hover:text-white text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-[2px] transition flex items-center gap-2">
                <i class="fa-solid fa-motorcycle"></i> Manage Riders
            </a>
            <a href="add_gallery.php" class="heading-font bg-[#222222] hover:bg-[#cfa334] text-white hover:text-[#0a0a0a] border border-[#cfa334]/40 text-xs font-extrabold uppercase tracking-wider px-4 py-2.5 rounded-[2px] transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Media
            </a>
        </div>
    </div>

    <!-- Primary Stats Grid (4 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 mb-6">
        <!-- Total Meetup Registrations -->
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="heading-font text-xs font-bold uppercase tracking-widest text-[#b8b8b8]">Total Registrations</p>
                    <h3 class="heading-font text-3xl font-black text-white mt-1.5"><?php echo number_format($regTotal); ?></h3>
                </div>
                <div class="w-11 h-11 rounded-[2px] bg-[#222222] border border-[#cfa334]/40 flex items-center justify-center text-[#cfa334]">
                    <i class="fa-solid fa-motorcycle text-lg"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-green-400 font-semibold"><i class="fa-solid fa-circle-check mr-1"></i><?php echo $regApproved; ?> Approved</span>
                <span class="text-[#cfa334] font-semibold"><i class="fa-solid fa-clock mr-1"></i><?php echo $regPending; ?> Pending</span>
            </div>
        </div>

        <!-- Pending Verifications -->
        <div class="stat-card p-5" style="border-left-color: #d31e24;">
            <div class="flex items-start justify-between">
                <div>
                    <p class="heading-font text-xs font-bold uppercase tracking-widest text-[#b8b8b8]">Pending Approvals</p>
                    <h3 class="heading-font text-3xl font-black text-[#cfa334] mt-1.5"><?php echo number_format($regPending); ?></h3>
                </div>
                <div class="w-11 h-11 rounded-[2px] bg-[#222222] border border-[#d31e24]/50 flex items-center justify-center text-[#d31e24]">
                    <i class="fa-solid fa-hourglass-half text-lg"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-[#b8b8b8]">Rejected: <strong class="text-red-400"><?php echo $regRejected; ?></strong></span>
                <span class="text-[#cfa334] font-bold uppercase tracking-wider">Events: <?php echo $eventsTotal; ?></span>
            </div>
        </div>

        <!-- Contact Enquiries -->
        <div class="stat-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="heading-font text-xs font-bold uppercase tracking-widest text-[#b8b8b8]">Contact Enquiries</p>
                    <h3 class="heading-font text-3xl font-black text-white mt-1.5"><?php echo number_format($enqTotal); ?></h3>
                </div>
                <div class="w-11 h-11 rounded-[2px] bg-[#222222] border border-[#cfa334]/40 flex items-center justify-center text-[#cfa334]">
                    <i class="fa-solid fa-envelope-open-text text-lg"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-[#d31e24] font-semibold"><i class="fa-solid fa-bell mr-1"></i><?php echo $enqUnread; ?> Open</span>
                <span class="text-green-400 font-semibold"><i class="fa-solid fa-check-double mr-1"></i><?php echo $enqResolved; ?> Resolved</span>
            </div>
        </div>

        <!-- Gallery Media Count -->
        <div class="stat-card p-5" style="border-left-color: #d31e24;">
            <div class="flex items-start justify-between">
                <div>
                    <p class="heading-font text-xs font-bold uppercase tracking-widest text-[#b8b8b8]">Club Gallery Photos</p>
                    <h3 class="heading-font text-3xl font-black text-white mt-1.5"><?php echo number_format($galleryTotal); ?></h3>
                </div>
                <div class="w-11 h-11 rounded-[2px] bg-[#222222] border border-[#d31e24]/50 flex items-center justify-center text-[#d31e24]">
                    <i class="fa-solid fa-images text-lg"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-[#b8b8b8]">Active Showcase Media</span>
                <a href="add_gallery.php" class="text-[#cfa334] hover:underline font-bold uppercase">View All &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Charts Section (Bar Graph + Doughnut & Bike Distribution) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <!-- Monthly Activity Bar Graph -->
        <div class="panel-box p-5 lg:col-span-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-white/10">
                <div>
                    <h2 class="heading-font text-base font-extrabold uppercase tracking-wider text-white">
                        6-Month Club Activity <span class="text-[#cfa334]">(Bar Graph)</span>
                    </h2>
                    <p class="text-[11px] text-[#b8b8b8]">Monthly registrations, contact enquiries & gallery uploads</p>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 bg-[#222222] border border-[#cfa334]/40 text-[#cfa334] rounded-[2px] self-start">
                    Last 6 Months
                </span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="activityBarChart"></canvas>
            </div>
        </div>

        <!-- Registration Status Chart -->
        <div class="panel-box p-5 lg:col-span-4 flex flex-col justify-between">
            <div class="mb-4 pb-3 border-b border-white/10">
                <h2 class="heading-font text-base font-extrabold uppercase tracking-wider text-white">
                    Registration <span class="text-[#d31e24]">Status</span>
                </h2>
                <p class="text-[11px] text-[#b8b8b8]">Breakdown of rider payment approvals</p>
            </div>
            <div class="relative h-56 w-full flex items-center justify-center">
                <canvas id="statusDoughnutChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 mt-4 pt-3 border-t border-white/10 text-center">
                <div class="bg-[#0a0a0a] p-2 rounded-[2px] border border-white/5">
                    <span class="block text-[10px] uppercase text-[#b8b8b8] font-bold">Approved</span>
                    <span class="heading-font text-base font-black text-green-400"><?php echo $regApproved; ?></span>
                </div>
                <div class="bg-[#0a0a0a] p-2 rounded-[2px] border border-white/5">
                    <span class="block text-[10px] uppercase text-[#b8b8b8] font-bold">Pending</span>
                    <span class="heading-font text-base font-black text-[#cfa334]"><?php echo $regPending; ?></span>
                </div>
                <div class="bg-[#0a0a0a] p-2 rounded-[2px] border border-white/5">
                    <span class="block text-[10px] uppercase text-[#b8b8b8] font-bold">Rejected</span>
                    <span class="heading-font text-base font-black text-[#d31e24]"><?php echo $regRejected; ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Motorcycles Bar Chart & Recent Enquiries -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <!-- Top Registered Bikes Horizontal Bar -->
        <div class="panel-box p-5 lg:col-span-5">
            <div class="mb-4 pb-3 border-b border-white/10">
                <h2 class="heading-font text-base font-extrabold uppercase tracking-wider text-white">
                    Top Registered <span class="text-[#cfa334]">Motorcycles</span>
                </h2>
                <p class="text-[11px] text-[#b8b8b8]">Most popular machines in meetup registrations</p>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="bikesBarChart"></canvas>
            </div>
        </div>

        <!-- Recent Contact Enquiries -->
        <div class="panel-box p-5 lg:col-span-7 flex flex-col">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-white/10">
                <div>
                    <h2 class="heading-font text-base font-extrabold uppercase tracking-wider text-white">
                        Recent <span class="text-[#d31e24]">Contact Enquiries</span>
                    </h2>
                    <p class="text-[11px] text-[#b8b8b8]">Latest messages submitted from website visitors</p>
                </div>
                <a href="manage_enquiries.php" class="heading-font text-xs font-bold uppercase tracking-wider text-[#cfa334] hover:text-white transition">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-[520px]">
                    <thead>
                        <tr class="bg-[#0a0a0a] text-[#cfa334] heading-font text-xs uppercase tracking-wider border-b border-[#cfa334]/30">
                            <th class="py-2.5 px-3">Sender</th>
                            <th class="py-2.5 px-3">Contact</th>
                            <th class="py-2.5 px-3">Subject</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        <?php if ($recentEnqs && mysqli_num_rows($recentEnqs) > 0): ?>
                            <?php while ($enq = mysqli_fetch_assoc($recentEnqs)): 
                                $st = strtolower(trim($enq['status'] ?? 'pending'));
                                $badgeClass = ($st === 'resolved' || $st === 'replied' || $st === 'closed') ? 'badge-approved' : 'badge-pending';
                            ?>
                            <tr class="table-row">
                                <td class="py-3 px-3 font-semibold text-white"><?php echo htmlspecialchars($enq['full_name']); ?></td>
                                <td class="py-3 px-3 text-[#b8b8b8]"><?php echo htmlspecialchars($enq['contact_no']); ?></td>
                                <td class="py-3 px-3 text-white max-w-[180px] truncate"><?php echo htmlspecialchars($enq['subject']); ?></td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-[2px] <?php echo $badgeClass; ?>">
                                        <?php echo htmlspecialchars($enq['status'] ?: 'Pending'); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right text-[#b8b8b8]">
                                    <?php echo !empty($enq['created_at']) ? date('d M Y', strtotime($enq['created_at'])) : '-'; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#b8b8b8]">No contact enquiries found in database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Latest Meetup Registrations Full-Width Table -->
    <div class="panel-box p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-white/10">
            <div>
                <h2 class="heading-font text-base font-extrabold uppercase tracking-wider text-white">
                    Latest Rider <span class="text-[#cfa334]">Meetup Registrations</span>
                </h2>
                <p class="text-[11px] text-[#b8b8b8]">Recent bookings from meetup_registrations</p>
            </div>
            <a href="registration.php" class="heading-font text-xs font-bold uppercase tracking-wider text-[#cfa334] hover:text-white transition">
                Open Full Registry &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]">
                <thead>
                    <tr class="bg-[#0a0a0a] text-[#cfa334] heading-font text-xs uppercase tracking-wider border-b border-[#cfa334]/30">
                        <th class="py-3 px-3">Booking No</th>
                        <th class="py-3 px-3">Rider Name</th>
                        <th class="py-3 px-3">Bike Model</th>
                        <th class="py-3 px-3">Event Name</th>
                        <th class="py-3 px-3">Event Date</th>
                        <th class="py-3 px-3">Contact</th>
                        <th class="py-3 px-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    <?php if ($recentRegs && mysqli_num_rows($recentRegs) > 0): ?>
                        <?php while ($reg = mysqli_fetch_assoc($recentRegs)): 
                            $rst = strtolower(trim($reg['status'] ?? 'pending'));
                            if (in_array($rst, ['approved', 'confirmed', 'verified'])) {
                                $rBadge = 'badge-approved';
                            } elseif (in_array($rst, ['rejected', 'cancelled'])) {
                                $rBadge = 'badge-rejected';
                            } else {
                                $rBadge = 'badge-pending';
                            }
                        ?>
                        <tr class="table-row">
                            <td class="py-3 px-3 font-bold text-[#cfa334]"><?php echo htmlspecialchars($reg['booking_no'] ?: '#' . $reg['id']); ?></td>
                            <td class="py-3 px-3 font-semibold text-white"><?php echo htmlspecialchars($reg['rider_name']); ?></td>
                            <td class="py-3 px-3 text-[#b8b8b8]"><?php echo htmlspecialchars($reg['bike_name']); ?></td>
                            <td class="py-3 px-3 text-white"><?php echo htmlspecialchars($reg['event_name']); ?></td>
                            <td class="py-3 px-3 text-[#b8b8b8]">
                                <?php echo !empty($reg['event_date']) ? date('d M Y', strtotime($reg['event_date'])) : '-'; ?>
                            </td>
                            <td class="py-3 px-3 text-[#b8b8b8]"><?php echo htmlspecialchars($reg['contact']); ?></td>
                            <td class="py-3 px-3 text-right">
                                <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-[2px] <?php echo $rBadge; ?>">
                                    <?php echo htmlspecialchars($reg['status'] ?: 'Pending'); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#b8b8b8]">No rider registrations recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        Chart.defaults.color = '#b8b8b8';
        Chart.defaults.font.family = "'Inter', sans-serif";

        // 1. 6-Month Activity Bar Graph
        const activityCtx = document.getElementById('activityBarChart').getContext('2d');
        new Chart(activityCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($monthsLabels); ?>,
                datasets: [
                    {
                        label: 'Meetup Registrations',
                        data: <?php echo json_encode(array_values($monthlyRegs)); ?>,
                        backgroundColor: '#cfa334',
                        borderRadius: 2,
                        barPercentage: 0.7
                    },
                    {
                        label: 'Contact Enquiries',
                        data: <?php echo json_encode(array_values($monthlyEnqs)); ?>,
                        backgroundColor: '#d31e24',
                        borderRadius: 2,
                        barPercentage: 0.7
                    },
                    {
                        label: 'Gallery Uploads',
                        data: <?php echo json_encode(array_values($monthlyGals)); ?>,
                        backgroundColor: '#ffffff',
                        borderRadius: 2,
                        barPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            usePointStyle: true,
                            pointStyle: 'rect'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    }
                }
            }
        });

        // 2. Registration Status Doughnut Chart
        const statusCtx = document.getElementById('statusDoughnutChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets: [{
                    data: [<?php echo $regApproved; ?>, <?php echo $regPending; ?>, <?php echo $regRejected; ?>],
                    backgroundColor: ['#22c55e', '#cfa334', '#d31e24'],
                    borderColor: '#161616',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 14 }
                    }
                }
            }
        });

        // 3. Top Motorcycles Horizontal Bar Chart
        const bikesCtx = document.getElementById('bikesBarChart').getContext('2d');
        const bikeLabelsData = <?php echo json_encode(!empty($bikeLabels) ? $bikeLabels : ['No Bike Data']); ?>;
        const bikeCountsData = <?php echo json_encode(!empty($bikeCounts) ? $bikeCounts : [0]); ?>;

        new Chart(bikesCtx, {
            type: 'bar',
            data: {
                labels: bikeLabelsData,
                datasets: [{
                    label: 'Riders Count',
                    data: bikeCountsData,
                    backgroundColor: 'rgba(207, 163, 52, 0.85)',
                    borderColor: '#d31e24',
                    borderWidth: 1,
                    borderRadius: 2
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
</body>
</html>