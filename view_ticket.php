<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to view this page.'); window.location = 'login.php';</script>";
    exit();
}

// Check if ticket ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid ticket ID.'); window.location = 'collection.php';</script>";
    exit();
}

$ticket_id = (int)$_GET['id'];

// Get ticket details
$sql = "SELECT t.*, 
               CONCAT(u.firstName, ' ', u.lastName) AS issuer_name,
               CONCAT(d.first_name, ' ', d.last_name) AS driver_name
        FROM tickets t
        JOIN signup u ON t.issued_by = u.id
        LEFT JOIN drivers d ON t.driver_id = d.id
        WHERE t.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if ticket exists
if (!$ticket) {
    echo "<script>alert('Ticket not found.'); window.location = 'collection.php';</script>";
    exit();
}

// Check if user is authorized (issuer or admin)
if ($_SESSION['user_id'] != $ticket['issued_by'] && (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin'])) {
    echo "<script>alert('You are not authorized to view this ticket.'); window.location = 'collection.php';</script>";
    exit();
}

$title = "Ticket Details";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Ticket System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('/img/maxresdefault.jpg'); /* Replace with your image */
            background-size: cover;
            background-position: center;
            filter: brightness(0.7);
            z-index: -2;
        }

        /* Red and Blue Gradient Overlay */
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
        
        /* Container styling */
        .container {
            position: relative;
            z-index: 1;
        }
        
        /* Text styling */
        h1, .lead {
            color: white;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        }
        
        .ticket-details {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .ticket-info {
            background-color: #f8f9fa;
            border-left: 5px solid #0d6efd;
            padding: 15px;
            margin-bottom: 20px;
        }

        .status-badge {
            font-size: 0.9rem;
            padding: 5px 10px;
        }

        .detail-row {
            border-bottom: 1px solid #e9ecef;
            padding: 10px 0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <!-- Include Navigation (You can add your navigation include here) -->
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1><?php echo $title; ?></h1>
                <p class="lead">View information for ticket #<?php echo htmlspecialchars($ticket['ticket_number']); ?></p>
            </div>
            <div>
                <a href="collection.php" class="btn btn-outline-light">
                    <i class="fas fa-arrow-left"></i> Back to Collection
                </a>
            </div>
        </div>
        
        <div class="ticket-details">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Ticket #<?php echo htmlspecialchars($ticket['ticket_number']); ?></h3>
                
                <?php
                $status_class = 'bg-secondary';
                if (isset($ticket['status'])) {
                    switch($ticket['status']) {
                        case 'Pending':
                            $status_class = 'bg-warning text-dark';
                            break;
                        case 'Paid':
                            $status_class = 'bg-success';
                            break;
                        case 'Overdue':
                            $status_class = 'bg-danger';
                            break;
                        case 'Canceled':
                            $status_class = 'bg-secondary';
                            break;
                    }
                }
                ?>
                
                <span class="badge bg-primary status-badge">
                    <?php echo isset($ticket['driver_id']) ? htmlspecialchars($ticket['driver_id']) : 'Unknown'; ?>
                </span>
            </div>

            <div class="ticket-info mb-4">
                <div class="row">
                    <div class="col-md-4">
                    <strong>Ticket Number:</strong> <?php echo htmlspecialchars($ticket['ticket_number']); ?>
                </div>
                <div class="col-md-4">
                    <strong>Driver ID:</strong> <?php echo htmlspecialchars($ticket['driver_id']); ?>
                </div>
                <div class="col-md-4">
                    <strong>Amount:</strong> ₱<?php echo number_format((float)$ticket['amount_value'], 2); ?>
                </div>
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Ticket Details</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($ticket['issued_date'])): ?>
                    <div class="row detail-row">
                        <div class="col-md-4"><strong>Issued Date:</strong></div>
                        <div class="col-md-8"><?php echo htmlspecialchars(date('m/d/Y H:i', strtotime($ticket['issued_date'])) ?? 'N/A'); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($ticket['vehicle_type'])): ?>
                    <div class="row detail-row">
                        <div class="col-md-4"><strong>Vehicle Type:</strong></div>
                        <div class="col-md-8"><?php echo htmlspecialchars($ticket['vehicle_type']); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($ticket['plate_number'])): ?>
                    <div class="row detail-row">
                        <div class="col-md-4"><strong>Plate Number:</strong></div>
                        <div class="col-md-8"><?php echo htmlspecialchars($ticket['plate_number']); ?></div>
                    </div>
                    <?php endif; ?>
                    <div class="row detail-row">
                        <div class="col-md-4"><strong>Driver's Name:</strong></div>
                        <div class="col-md-8"><?php echo htmlspecialchars($ticket['driver_name'] ?? 'N/A'); ?> </div>

                    </div>
                    <div class="row detail-row">
                        <div class="col-md-4"><strong>Issuer:</strong></div>
                        <div class="col-md-8"><?php echo htmlspecialchars($ticket['issuer_name'] ?? 'N/A'); ?></div>
                    </div>
                </div>
            </div>

            <?php if (!empty($ticket['notes'])): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="fas fa-comment-alt me-2"></i>Notes</h5>
                </div>
                <div class="card-body">
                    <p><?php echo nl2br(htmlspecialchars($ticket['notes'])); ?></p>
                </div>
            </div>
            <?php endif; ?>
                
                <!-- <?php if ($_SESSION['user_id'] == $ticket['issued_by'] || (isset($_SESSION['is_admin']) && $_SESSION['is_admin'])): ?>
                <a href="edit_ticket.php?id=<?php echo $ticket_id; ?>" class="btn btn-primary me-2">
                    <i class="fas fa-edit"></i> Edit
                </a> -->
                <?php endif; ?>
                
                <a href="collection.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>