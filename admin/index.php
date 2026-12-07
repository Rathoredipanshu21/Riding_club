<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milestone Riding Club | Admin Control Panel</title>
    <link rel="icon" type="image/png" href="../Assets/icon.png">
    <script src="https://cdn.tailwindcss.com"></script>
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
            --border-gold: rgba(207, 163, 52, 0.45);
        }

        * {
            font-style: normal !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-jet-black);
            color: var(--pure-white);
            overflow: hidden;
        }

        /* --- Sidebar --- */
        .sidebar {
            background: var(--bg-slate-charcoal);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border-gold);
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
        }

        .logo-box {
            padding: 1.35rem 1.5rem;
            background: var(--bg-jet-black);
            border-bottom: 1px solid var(--border-gold);
        }

        .brand-heading {
            font-family: 'Barlow', sans-serif;
            font-weight: 900;
            letter-spacing: 1.2px;
            color: var(--re-red);
        }

        .brand-heading span {
            color: var(--pure-white);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--silver-grey);
            font-family: 'Barlow', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 2px;
            border-left: 3px solid transparent;
            transition: all 0.25s ease;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        .sidebar-link:hover {
            background: var(--bg-graphite);
            color: var(--re-gold);
            border-left-color: var(--re-red);
            transform: translateX(3px);
        }

        .sidebar-link.active {
            background: var(--re-gold);
            color: var(--bg-jet-black);
            border-left-color: var(--re-red);
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.45);
        }
        
        .sidebar-link i {
            width: 30px;
            font-size: 0.95rem;
        }

        .nav-label {
            font-family: 'Barlow', sans-serif;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--re-gold);
            padding: 18px 16px 8px;
            font-weight: 800;
            letter-spacing: 0.18em;
        }

        /* --- Header & Content --- */
        .glass-header {
            background: var(--bg-slate-charcoal);
            border-bottom: 1px solid var(--border-dark);
        }

        .top-accent {
            height: 3px;
            background: linear-gradient(90deg, var(--re-red), var(--re-gold), var(--re-red));
            width: 100%;
        }

        .user-pill {
            background: var(--bg-jet-black);
            border: 1px solid var(--border-gold);
            border-left: 3px solid var(--re-red);
            padding: 12px;
            border-radius: 2px;
            margin: 12px;
        }

        .visit-btn {
            font-family: 'Barlow', sans-serif;
            border: 1px solid var(--re-gold);
            color: var(--re-gold);
            background: var(--bg-jet-black);
            border-radius: 2px;
            transition: all 0.25s ease;
        }

        .visit-btn:hover {
            background: var(--re-red);
            border-color: var(--re-red);
            color: var(--pure-white);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                z-index: 100;
                width: 280px;
            }
            .sidebar.active {
                left: 0;
            }
        }
    </style>
</head>
<body>

    <div id="overlay" class="fixed inset-0 bg-black/75 z-[90] hidden backdrop-blur-sm"></div>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar w-72 flex-shrink-0">
            <div class="logo-box">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 bg-[#222222] border border-[#cfa334] rounded-[2px] p-1 flex items-center justify-center flex-shrink-0">
                        <img src="../Assets/icon.png" alt="Milestone Riding Club Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="brand-heading text-xl leading-none uppercase">MILE<span>STONE</span></h1>
                        <span class="text-[#cfa334] text-[10px] font-bold uppercase tracking-[0.22em] block mt-1">Riding Club Admin</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Overview</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>

                <div class="nav-label">Club Management</div>
                <a href="registration.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-motorcycle"></i> Registrations
                </a>
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images"></i>Manage Gallery
                </a>
                <a href="manage_enquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-envelope-open-text"></i> Contact Enquiries
                </a>

                <div class="nav-label">Account Security</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-key"></i> Change Password
                </a>
            </nav>

            <div class="user-pill">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Milestone+Admin&background=cfa334&color=0a0a0a&bold=true" class="w-10 h-10 rounded-[2px] border border-[#cfa334]">
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-[#0a0a0a] rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-white truncate uppercase tracking-wider"><?php echo htmlspecialchars($_SESSION['admin']); ?></p>
                        <a href="logout.php" class="text-[10px] text-[#cfa334] hover:text-[#d31e24] flex items-center gap-1.5 font-extrabold uppercase tracking-widest transition mt-0.5">
                            <i class="fa-solid fa-power-off"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <div class="top-accent"></div>
            <header class="glass-header h-20 flex items-center justify-between px-6 md:px-8">
                <div class="flex items-center gap-4">
                    <button id="menu-toggle" class="md:hidden w-11 h-11 flex items-center justify-center rounded-[2px] bg-[#222222] border border-[#cfa334]/50 text-[#cfa334]">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div class="flex flex-col">
                        <h2 id="page-title" class="text-xl font-black text-white uppercase tracking-wide" style="font-family: 'Barlow', sans-serif;">Dashboard</h2>
                        <p class="text-[10px] text-[#cfa334] font-bold uppercase tracking-[0.2em]">Milestone Riding Club Control Panel</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="../index.php" target="_blank" class="visit-btn hidden sm:flex items-center gap-2 text-xs font-extrabold px-4 py-2.5 uppercase tracking-wider">
                        <i class="fa-solid fa-globe"></i> Visit Website
                    </a>
                    <button onclick="toggleFullScreen()" class="w-11 h-11 rounded-[2px] bg-[#222222] border border-[#cfa334]/40 text-[#cfa334] hover:bg-[#cfa334] hover:text-[#0a0a0a] flex items-center justify-center transition-all" title="Toggle Fullscreen">
                        <i id="fullscreen-icon" class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </header>

            <main class="flex-1 relative overflow-hidden bg-[#0a0a0a]">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" class="w-full h-full border-none" allowfullscreen></iframe>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if (pageTitle) pageTitle.textContent = this.textContent.trim();
                if (window.innerWidth < 768) toggleSidebar();
            });
        });

        function toggleFullScreen() {
            const icon = document.getElementById('fullscreen-icon');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                icon.classList.replace('fa-expand', 'fa-compress');
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                    icon.classList.replace('fa-compress', 'fa-expand');
                }
            }
        }
    </script>
</body>
</html>