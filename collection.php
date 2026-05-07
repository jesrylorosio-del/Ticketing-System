<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to view this page.'); window.location = 'login.php';</script>";
    exit();
}

// Set default values for filters
$search = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
$vehicle_type = $_GET['vehicle_type'] ?? '';

// Use firstName + lastName for issuer_name
$sql = "SELECT t.*, CONCAT(u.firstName, ' ', u.lastName) as issuer_name 
        FROM tickets t 
        JOIN signup u ON t.issued_by = u.id 
        WHERE 1=1";
$params = [];

// Add search filter
if (!empty($search)) {
    $sql .= " AND (t.ticket_number LIKE ? OR t.driver_id LIKE ? OR t.plate_number LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

// Add date range filter
if (!empty($date_from)) {
    $sql .= " AND t.issued_date >= ?";
    $params[] = $date_from . ' 00:00:00';
}
if (!empty($date_to)) {
    $sql .= " AND t.issued_date <= ?";
    $params[] = $date_to . ' 23:59:59';
}

// Add vehicle type filter
if (!empty($vehicle_type)) {
    $sql .= " AND t.vehicle_type = ?";
    $params[] = $vehicle_type;
}

// Order by most recent
$sql .= " ORDER BY t.issued_date DESC";

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Count total records
$count_sql = str_replace("t.*, CONCAT(u.firstName, ' ', u.lastName) as issuer_name", "COUNT(*) as total", $sql);
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_records = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_records / $records_per_page);

// Apply LIMIT
$sql .= " LIMIT $offset, $records_per_page";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get list of vehicle types
$vehicle_types_stmt = $pdo->query("SELECT DISTINCT vehicle_type FROM tickets ORDER BY vehicle_type");
$vehicle_types = $vehicle_types_stmt->fetchAll(PDO::FETCH_COLUMN);

// Export to CSV
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="tickets_export_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Ticket Number', 'Driver ID', 'Vehicle Type', 'Plate Number', 'Amount', 'Issued Date', 'Issued By']);

    $export_sql = str_replace(" LIMIT $offset, $records_per_page", "", $sql);
    $export_stmt = $pdo->prepare($export_sql);
    $export_stmt->execute($params);

    while ($row = $export_stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [
            $row['ticket_number'],
            $row['driver_id'],
            $row['vehicle_type'],
            $row['plate_number'],
            $row['amount_value'],
            $row['issued_date'],
            $row['issuer_name']
        ]);
    }

    fclose($output);
    exit;
}

$title = "Ticket Collection";
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Ticket System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .filter-section {
            background-color: #ff7f50;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .actions-column {
            width: 120px;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .ticket-count {
            margin-bottom: 15px;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
        }
        .no-tickets {
            text-align: center;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
        }

        /* Table styling */
        .table {
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .table thead th {
            background-color: #343a40;
            color: white;
        }
        
        .table tbody tr:hover {
            background-color: #f1f1f1;
        }
        
        /* Text styling */
        h1, .lead {
            color: white;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        }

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
        
        /* Pagination styling */
        .pagination .page-link {
            background-color: rgba(255, 255, 255, 0.9);
            color: #333;
        }
        
        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }
    </style>

</head>
<body>
    <!-- Include Navigation -->

    <div class="container mt-4">
        <h1><?php echo $title; ?></h1>
        <p class="lead">View and manage all issued tickets in the system.</p>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="collection.php" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" placeholder="Ticket #, Driver ID, Plate" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2">
                    <label for="date_from" class="form-label">Date From</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo $date_from; ?>">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label">Date To</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo $date_to; ?>">
                </div>
                <div class="col-md-2">
                    <label for="vehicle_type" class="form-label">Vehicle Type</label>
                    <select class="form-select" id="vehicle_type" name="vehicle_type">
                        <option value="">All Types</option>
                        <?php foreach ($vehicle_types as $type): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>" <?php echo ($vehicle_type == $type) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($type); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="dashboard.php" class="btn btn-secondary me-2">Home</a>
                    <a href="collection.php?<?php echo http_build_query(array_merge($_GET, ['export' => 'csv'])); ?>" class="btn btn-success">
                        <i class="fas fa-file-csv"></i> Export
                    </a>
                </div>
            </form>
        </div>

        <!-- Ticket Count -->
        <div class="ticket-count">
            <p><strong>Total Records:</strong> <?php echo $total_records; ?></p>
        </div>

        <!-- Tickets Table -->
        <?php if (count($tickets) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Driver ID</th>
                            <th>Vehicle Type</th>
                            <th>Plate Number</th>
                            <th>Amount</th>
                            <th>Issued Date</th>
                            <th>Issued By</th>
                            <th class="actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ticket['ticket_number']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['driver_id']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['vehicle_type']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['plate_number']); ?></td>
                                <td><?php echo htmlspecialchars($ticket['amount_value']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($ticket['issued_date'])); ?></td>
                                <td><?php echo htmlspecialchars($ticket['issuer_name']); ?></td>
                                <td>
                                    <a href="view_ticket.php? id=<?php echo $ticket['id']; ?>" class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($_SESSION['user_id'] == $ticket['issued_by'] || isset($_SESSION['is_admin'])): ?>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="no-tickets alert alert-info">
                <i class="fas fa-info-circle"></i> No data found.
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Add datepicker functionality if needed
        $(document).ready(function() {
            // Ensure date fields are not in the future
            let today = new Date().toISOString().split('T')[0];
            document.getElementById('date_from').setAttribute('max', today);
            document.getElementById('date_to').setAttribute('max', today);
            
            // Validate date range
            document.querySelector('form').addEventListener('submit', function(e) {
                let dateFrom = document.getElementById('date_from').value;
                let dateTo = document.getElementById('date_to').value;
                
                if (dateFrom && dateTo && dateFrom > dateTo) {
                    alert('Date From cannot be after Date To');
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>