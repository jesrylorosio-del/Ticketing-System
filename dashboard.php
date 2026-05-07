<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';
$first_name = $_SESSION['firstName'] ?? '';
$last_name = $_SESSION['lastName'] ?? '';
$staff_name = trim($first_name . ' ' . $last_name);
if ($staff_name === '') {
    $staff_name = $username;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Centralized Terminal Ticketing System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('/img/492330730_122153733902562794_8973452132736149002_n.jpg');
            background-size: cover;
            background-position: center;
            filter: brightness(0.7);
            z-index: -2;
        }

        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.4), rgba(37, 99, 235, 0.4));
            z-index: -1;
        }

        body {
            min-height: 100vh;
            background-color: #f0f2f5;
            position: relative;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #dc2626, #2563eb);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo span {
            font-size: 1.2rem;
            font-weight: bold;
            background: linear-gradient(135deg, #dc2626, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .clock {
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #2563eb;
            font-weight: bold;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
    	max-width: 1200px;
    	margin: 30px auto;
   		padding: 0 20px;
   		position: relative;
  		z-index: 1;
			}

        /* Welcome Card */
        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
   			z-index: 1;
        }

        .welcome-card h2 {
            margin-bottom: 10px;
            color: #1e3a8a;
        }

        /* Cards Grid */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
    		z-index: 1;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .card-banner {
            height: 8px;
        }

        .card-banner.red   { background: linear-gradient(90deg, #dc2626, #ef4444); }
        .card-banner.blue  { background: linear-gradient(90deg, #2563eb, #3b82f6); }
        .card-banner.green { background: linear-gradient(90deg, #059669, #10b981); }

        .card-content {
            padding: 25px;
            text-align: center;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
        }

        .card-icon.red   { color: #dc2626; }
        .card-icon.blue  { color: #2563eb; }
        .card-icon.green { color: #059669; }

        .card h3 {
            margin-bottom: 10px;
            font-size: 1.2rem;
            color: #1e293b;
        }

        .card p {
            color: #64748b;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .card-link {
            display: inline-block;
            padding: 10px 25px;
            background: #f3f4f6;
            color: #1e293b;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .card-link:hover {
            background: #e2e8f0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px;
                flex-wrap: wrap;
            }

            .navbar-right {
                margin-top: 10px;
                width: 100%;
                justify-content: space-between;
            }

            .cards-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-brand">
            <div class="logo">
                <span>CT</span>
            </div>
            <div class="navbar-title">Centralized Terminal Ticketing System</div>
        </div>
        <div class="navbar-right">
            <div class="clock" id="clock"><?php echo date("H:i:s"); ?></div>
            <div class="user-info">
                <div class="avatar"><?php echo strtoupper(substr($staff_name, 0, 1)); ?></div>
                <span><?php echo htmlspecialchars($staff_name); ?></span>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">

        <!-- Welcome -->
        <div class="welcome-card">
            <h2>Welcome, <?= htmlspecialchars($staff_name); ?>!</h2>
            <p>Please select an option below to continue.</p>
        </div>

        <!-- Cards -->
        <div class="cards-container">

            <!-- Driver Registration -->
            <div class="card">
                <div class="card-banner red"></div>
                <div class="card-content">
                    <div class="card-icon red">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                        </svg>
                    </div>
                    <h3>Driver Registration</h3>
                    <p>Register new drivers into the system by providing their personal and license information.</p>
                    <a class="card-link" href="https://centralized-terminal-ticketing-system.free.nf/driver.php">Register Driver</a>
                </div>
            </div>

            <!-- Release Ticket -->
            <div class="card">
                <div class="card-banner blue"></div>
                <div class="card-content">
                    <div class="card-icon blue">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 1 0 0-3A.5.5 0 0 1 0 6V4.5ZM1.5 4a.5.5 0 0 0-.5.5v1.05a2.5 2.5 0 0 1 0 4.9v1.05a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-1.05a2.5 2.5 0 0 1 0-4.9V4.5a.5.5 0 0 0-.5-.5h-13Z"/>
                        </svg>
                    </div>
                    <h3>Release a Ticket</h3>
                    <p>Issue tickets to registered drivers with relevant vehicle information and tracking details.</p>
                    <a class="card-link" href="https://centralized-terminal-ticketing-system.free.nf/process_ticket.php">Issue Ticket</a>
                </div>
            </div>

            <!-- Ticket Collection -->
            <div class="card">
                <div class="card-banner green"></div>
                <div class="card-content">
                    <div class="card-icon green">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2zm15 2h-4v3h4V4zm0 4h-4v3h4V8zm0 4h-4v3h3a1 1 0 0 0 1-1v-2zm-5 3v-3H6v3h4zm-5 0v-3H1v2a1 1 0 0 0 1 1h3zm-4-4h4V8H1v3zm0-4h4V4H1v3zm5-3v3h4V4H6zm4 4H6v3h4V8z"/>
                        </svg>
                    </div>
                    <h3>Ticket Collection</h3>
                    <p>View and manage all issued tickets with filtering options and see the detailed information.</p>
                    <a class="card-link" href="https://centralized-terminal-ticketing-system.free.nf/collection.php">View Collection</a>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Real-time clock
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${h}:${m}:${s}`;
        }
         	updateClock();                    
    		setInterval(updateClock, 1000);   
        
    </script>

</body>
</html>