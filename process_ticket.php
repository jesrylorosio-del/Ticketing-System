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
    $driver_id = $_POST['driver_id'] ?? '';
    $vehicle_type = $_POST['vehicle_type'] ?? '';
    $plate_number = trim($_POST['plate_number'] ?? '');
    $ticket_number = $_POST['ticket_number'] ?? 'TCK-' . date('Ymd') . '-' . rand(1000, 9999);
    $issued_date = $_POST['issued_date'] ?? date('Y-m-d H:i:s');
    $amount_value = $_POST['amount_value'] ?? '';
    $issued_by = $_SESSION['user_id'];

    // Basic validation
    if (empty($driver_id) || empty($vehicle_type) || empty($plate_number) || empty($amount_value)) {
        echo "<script>alert('All required fields must be filled out.'); window.location = 'dashboard.php';</script>";
        exit();
    }

    try {

        // Check if driver exists
        $stmt = $pdo->prepare("SELECT id FROM drivers WHERE id = ?");
        $stmt->execute([$driver_id]);

        if ($stmt->rowCount() == 0) {
            echo "<script>alert('Selected driver not found.'); window.location = 'dashboard.php';</script>";
            exit();
        }

        // Insert new ticket
        $stmt = $pdo->prepare("
            INSERT INTO tickets (ticket_number, driver_id, vehicle_type, plate_number, issued_date, amount_value, issued_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $ticket_number,
            $driver_id,
            $vehicle_type,
            $plate_number,
            $issued_date,
            $amount_value,
            $issued_by
        ]);

        // Success message and redirect
        echo "<script>
            alert('Ticket #" . htmlspecialchars($ticket_number) . " has been issued successfully!');
            window.location = 'dashboard.php';
        </script>";

    } catch (PDOException $e) {
        // Error handling
        error_log("Database error: " . $e->getMessage());
        echo "<script>alert('Database error occurred. Please try again or contact support.'); window.location = 'dashboard.php';</script>";
    }

} else {
    // Fetch drivers for dropdown
    $drivers = [];
    try {
        $stmt = $pdo->query("SELECT id, first_name, middle_name, last_name FROM drivers ORDER BY last_name");
        $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // table may not exist yet
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Ticket - Centralized Terminal Ticketing System</title>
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
            background: linear-gradient(90deg, #2563eb, #3b82f6);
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

        .ticket-preview {
            background: #f0f7ff;
            border: 1px dashed #2563eb;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 18px;
            font-size: 0.9rem;
            color: #2563eb;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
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

        .no-drivers {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            padding: 12px 15px;
            color: #c2410c;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }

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
            <h2>Issue a Ticket</h2>
            <p>Fill in the details below to issue a ticket to a registered driver.</p>

            <?php if (empty($drivers)): ?>
                <div class="no-drivers">
                    ⚠️ No registered drivers found. Please <a href="https://centralized-terminal-ticketing-system.free.nf/driver.php">register a driver</a> first.
                </div>
            <?php endif; ?>

            <div class="ticket-preview">
                🎫 Ticket Number will be auto-generated upon submission.
            </div>

            <form method="POST" action="https://centralized-terminal-ticketing-system.free.nf/process_ticket.php">

                <div class="form-group">
                    <label>Select Driver *</label>
                    <select name="driver_id" required>
                        <option value="">-- Select a Driver --</option>
                        <?php foreach ($drivers as $driver): ?>
                            <option value="<?= $driver['id'] ?>">
                                <?= htmlspecialchars($driver['last_name'] . ', ' . $driver['first_name'] . ' ' . $driver['middle_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Vehicle Type *</label>
                    <select name="vehicle_type" required>
                        <option value="">-- Select Vehicle Type --</option>
                        <option value="Tricycle">Tricycle</option>
                        <option value="Jeepney">Jeepney</option>
                        <option value="Bus">Bus</option>
                        <option value="Van">Van</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Plate Number *</label>
                        <input type="text" name="plate_number" placeholder="e.g. ABC 1234" required>
                    </div>
                    <div class="form-group">
                        <label>Amount (₱) *</label>
                        <input type="number" name="amount_value" placeholder="0.00" min="0" step="0.01" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Issued Date</label>
                    <input type="datetime-local" name="issued_date" value="<?= date('Y-m-d\TH:i') ?>">
                </div>

                <button type="submit" class="submit-btn">🎫 Issue Ticket</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
<?php
}
?>