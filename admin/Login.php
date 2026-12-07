<?php
session_start();
$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $error = "System error. Please try again later.";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Milestone Riding Club</title>
    <link rel="icon" type="image/png" href="../Assets/icon.png">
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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-style: normal !important;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-jet-black);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: radial-gradient(circle at 20% 20%, rgba(207, 163, 52, 0.08), transparent 45%),
                              radial-gradient(circle at 80% 80%, rgba(211, 30, 36, 0.08), transparent 45%);
        }

        .main-container {
            width: 100%;
            max-width: 430px;
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-frame {
            width: 82px;
            height: 82px;
            margin: 0 auto 16px;
            background: var(--bg-slate-charcoal);
            border: 1.5px solid var(--re-gold);
            border-radius: 2px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.75);
        }

        .logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .header h1 {
            font-family: 'Barlow', sans-serif;
            font-size: 30px;
            font-weight: 900;
            color: var(--re-red);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        
        .header h1 span {
            color: var(--pure-white);
        }

        .header p {
            font-family: 'Barlow', sans-serif;
            font-size: 11.5px;
            color: var(--re-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            margin-top: 6px;
        }

        .login-card {
            background: var(--bg-slate-charcoal);
            padding: 38px 34px;
            border-radius: 2px;
            border: 1px solid var(--border-gold);
            border-top: 4px solid var(--re-red);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.85);
        }

        .login-card h2 {
            font-family: 'Barlow', sans-serif;
            font-size: 19px;
            font-weight: 800;
            color: var(--pure-white);
            margin-bottom: 28px;
            text-align: center;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-family: 'Barlow', sans-serif;
            font-size: 12px;
            font-weight: 700;
            color: var(--silver-grey);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--re-gold);
            font-size: 15px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 16px 13px 44px;
            border: 1px solid var(--border-dark);
            border-radius: 2px;
            font-size: 14px;
            background: var(--bg-jet-black);
            color: var(--pure-white);
            transition: border-color 0.25s ease;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--re-gold);
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--re-gold);
            border-radius: 2px;
            background: var(--re-gold);
            color: var(--bg-jet-black);
            font-family: 'Barlow', sans-serif;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.25s ease;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 8px;
        }

        .login-btn:hover {
            background: var(--re-red);
            border-color: var(--re-red);
            color: var(--pure-white);
        }

        .error-toast {
            background: rgba(211, 30, 36, 0.15);
            color: #ff8a8e;
            padding: 12px 14px;
            border-radius: 2px;
            font-size: 13px;
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
            border: 1px solid var(--re-red);
        }

        .footer-link {
            text-align: center;
            margin-top: 26px;
        }

        .footer-link a {
            color: var(--silver-grey);
            text-decoration: none;
            font-family: 'Barlow', sans-serif;
            font-size: 12.5px;
            font-weight: 700;
            transition: color 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .footer-link a:hover {
            color: var(--re-gold);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="header">
            <div class="logo-frame">
                <img src="../Assets/icon.png" alt="Milestone Riding Club Logo">
            </div>
            <h1>MILE<span>STONE</span></h1>
            <p>Riding Club Admin Portal</p>
        </header>

        <div class="login-card">
            <h2>Authorized Access</h2>
            <form method="post" action="">
                <div class="input-group">
                    <label>Admin Username</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Enter username" required autocomplete="off">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <i class="fa-solid fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="login-btn">Login To Control Panel</button>

                <?php if (!empty($error)): ?>
                    <div class="error-toast">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="footer-link">
            <a href="../index.php"><i class="fa-solid fa-arrow-left"></i> Back to Milestone Riding Club</a>
        </div>
    </div>
</body>
</html>