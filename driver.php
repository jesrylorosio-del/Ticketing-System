<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to perform this action.'); window.location = 'login.php';</script>";
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $license_number = trim($_POST['license_number'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $registered_by = $_SESSION['user_id'];
    $registered_date = date('Y-m-d H:i:s');

    // Basic validation
    if (empty($first_name) || empty($last_name) || $age < 18 || empty($gender) || empty($license_number) || empty($phone)) {
        echo "<script>alert('All required fields must be filled out correctly.'); window.location = 'dashboard.php';</script>";
        exit();
    }

    try {
        // Check if drivers table exists, create if not
        $pdo->exec("CREATE TABLE IF NOT EXISTS drivers (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(50) NOT NULL,
            middle_name VARCHAR(50),
            last_name VARCHAR(50) NOT NULL,
            age INT(3) NOT NULL,
            gender VARCHAR(10) NOT NULL,
            license_number VARCHAR(50) NOT NULL UNIQUE,
            phone VARCHAR(20) NOT NULL,
            registered_by INT(11) NOT NULL,
            registered_date DATETIME NOT NULL,
            FOREIGN KEY (registered_by) REFERENCES signup(id) ON DELETE CASCADE
        )");

        // Check if driver license already exists
        $stmt = $pdo->prepare("SELECT id FROM drivers WHERE license_number = ?");
        $stmt->execute([$license_number]);
        
        if ($stmt->rowCount() > 0) {
            echo "<script>alert('A driver with this license number already exists.'); window.location = 'dashboard.php';</script>";
            exit();
        }

        // Insert new driver
        $stmt = $pdo->prepare("
            INSERT INTO drivers (first_name, middle_name, last_name, age, gender, license_number, phone, registered_by, registered_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $first_name,
            $middle_name,
            $last_name,
            $age,
            $gender,
            $license_number,
            $phone,
            $registered_by,
            $registered_date
        ]);

        // Success message and redirect
        echo "<script>alert('Driver registered successfully!'); window.location = 'dashboard.php';</script>";
    } catch (PDOException $e) {
        // Error handling
        error_log("Database error: " . $e->getMessage());
        echo "<script>alert('Database error occurred. Please try again or contact support.'); window.location = 'dashboard.php';</script>";
    }
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Registration - Centralized Terminal Ticketing System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url('/img/492330730_122153733902562794_8973452132736149002_n.jpg');
            background-size: cover;
            background-position: center;
            filter: brightness(0.7);
            z-index: -2;
        }

        body::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(220,38,38,0.4), rgba(37,99,235,0.4));
            z-index: -1;
        }

        body { min-height: 100vh; position: relative; }

        .navbar {
            background: linear-gradient(135deg, #dc2626, #2563eb);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand { display: flex; align-items: center; gap: 10px; }

        .logo {
            width: 40px; height: 40px;
            background: white; border-radius: 8px;
            display: flex; justify-content: center; align-items: center;
        }

        .logo span {
            font-size: 1.2rem; font-weight: bold;
            background: linear-gradient(135deg, #dc2626, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-title { font-size: 1.2rem; font-weight: 600; }

        .back-btn {
            background: rgba(255,255,255,0.2);
            border: none; color: white;
            padding: 8px 15px; border-radius: 50px;
            cursor: pointer; text-decoration: none;
            font-size: 0.9rem; transition: all 0.3s ease;
        }

        .back-btn:hover { background: rgba(255,255,255,0.3); }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-card-banner {
            height: 8px;
            background: linear-gradient(90deg, #dc2626, #ef4444);
        }

        .form-card-content { padding: 35px; }

        .form-card-content h2 {
            color: #1e3a8a;
            margin-bottom: 5px;
            font-size: 1.5rem;
        }

        .form-card-content p {
            color: #64748b;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #1e293b;
            transition: border 0.3s ease;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #dc2626, #2563eb);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: opacity 0.3s ease;
        }

        .submit-btn:hover { opacity: 0.9; }

        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="navbar-brand">
        <div class="logo"><span>CT</span></div>
        <div class="navbar-title">Centralized Terminal Ticketing System</div>
    </div>
    <a href="https://centralized-terminal-ticketing-system.free.nf/dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="container">
    <div class="form-card">
        <div class="form-card-banner"></div>
        <div class="form-card-content">
            <h2>Driver Registration</h2>
            <p>Fill in the details below to register a new driver.</p>

            <form method="POST" action="https://centralized-terminal-ticketing-system.free.nf/driver.php">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" placeholder="Juan" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" placeholder="Dela Cruz" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" placeholder="Optional">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Age *</label>
                        <input type="number" name="age" placeholder="18" min="18" required>
                    </div>
                    <div class="form-group">
                        <label>Gender *</label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>License Number *</label>
                    <input type="text" name="license_number" placeholder="e.g. N01-23-456789" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" placeholder="e.g. 09123456789" required>
                </div>

                <button type="submit" class="submit-btn">Register Driver</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
<?php
}
?>