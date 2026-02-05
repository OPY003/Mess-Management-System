<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/cycle.php';

Middleware::requireManager();

$user = Auth::getUser();
$cycles = CycleController::getAllCycles();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mess Cycles - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">Mess Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Mess Cycles</div>
        <div class="navbar-user">
            <div class="user-dropdown">
                <div class="user-name" data-dropdown-toggle="userDropdown">👤 <?php echo htmlspecialchars($user['name']); ?></div>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="../../logout.php" class="dropdown-menu-item">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-wrapper">
        <div class="main-content">
            <div class="page-header">
                <h1 class="page-title">Mess Cycles</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('newCycleModal')">+ New Cycle</button>
                </div>
            </div>

            <div class="row">
                <?php if ($cycles && $cycles->num_rows > 0): ?>
                    <?php while($cycle = $cycles->fetch_assoc()): ?>
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4><?php echo date('M d, Y', strtotime($cycle['start_date'])); ?> - <?php echo date('M d, Y', strtotime($cycle['end_date'])); ?></h4>
                                </div>
                                <div class="card-body">
                                    <div style="margin-bottom: 15px;">
                                        <strong>Total Expense:</strong> ৳<?php echo number_format($cycle['total_expense_'], 2); ?><br>
                                        <strong>Calculated Rate:</strong> ৳<?php echo number_format($cycle['calculated_rate_'], 2); ?><br>
                                        <strong>Closing Balance:</strong> ৳<?php echo number_format($cycle['closing_balance'], 2); ?>
                                    </div>
                                    <div class="page-actions">
                                        <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="#" class="btn btn-sm btn-warning">Calculate Rate</a>
                                        <a href="#" class="btn btn-sm btn-danger">Close</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">No cycles found. <a href="#" onclick="showModal('newCycleModal')">Create a new cycle</a></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- New Cycle Modal -->
    <div class="modal" id="newCycleModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">New Mess Cycle</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="cycleForm">
                    <div class="form-group">
                        <label>Start Date *</label>
                        <input type="date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label>End Date *</label>
                        <input type="date" name="end_date" required>
                    </div>
                    <div class="form-group">
                        <label>Total Expense *</label>
                        <input type="number" name="total_expense" step="0.01" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('newCycleModal')">Cancel</button>
                        <button type="submit" class="btn btn-success">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
