<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/bill.php';
require_once '../../controllers/cycle.php';

Middleware::requireManager();

$user = Auth::getUser();
$bills = BillController::getAllBills();
$cycles = CycleController::getAllCycles();
$message = '';

// Handle bill generation
if (isset($_POST['generate_bills'])) {
    $cycle_id = $_POST['cycle_id'];
    $result = BillController::generateBills($cycle_id);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    if ($result['success']) {
        header("Location: bills.php");
        exit();
    }
}

// Handle mark as settled
if (isset($_GET['settle']) && isset($_GET['id'])) {
    $result = BillController::markSettled($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: bills.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bills - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">Mess Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item"><a href="members.php" class="sidebar-menu-link">👥 Members</a></li>
            <li class="sidebar-menu-item"><a href="meals.php" class="sidebar-menu-link">🍽️ Meals</a></li>
            <li class="sidebar-menu-item"><a href="expenses.php" class="sidebar-menu-link">💰 Expenses</a></li>
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">📋 Bills</a></li>
            <li class="sidebar-menu-item"><a href="deposits.php" class="sidebar-menu-link">💳 Deposits</a></li>
            <li class="sidebar-menu-item"><a href="rooms.php" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Bills</div>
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
            <?php if ($message): ?>
                <div class="alert alert-<?php echo strpos($message, 'Error') !== false ? 'danger' : 'success'; ?>">
                    <span><?php echo htmlspecialchars($message); ?></span>
                    <button class="alert-close">&times;</button>
                </div>
            <?php endif; ?>

            <div class="page-header">
                <h1 class="page-title">Bills Management</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('generateBillsModal')">Generate Bills</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <input type="text" class="table-search" data-table-search="billsTable" placeholder="Search bills...">
                    </div>

                    <div class="table-responsive">
                        <table id="billsTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Meal Charge</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($bills && $bills->num_rows > 0): ?>
                                    <?php while($row = $bills->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>৳<?php echo number_format($row['total_meal_charge_'], 2); ?></td>
                                            <td>৳<?php echo number_format($row['Closing_balance'], 2); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $row['is_settled_'] ? 'active' : 'pending'; ?>">
                                                    <?php echo $row['is_settled_'] ? 'Settled' : 'Pending'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td class="table-actions">
                                                <?php if (!$row['is_settled_']): ?>
                                                    <a href="?settle=1&id=<?php echo $row['bill_id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Mark this bill as settled?')">Mark Settled</a>
                                                <?php else: ?>
                                                    <span class="text-muted">Settled</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" style="text-align: center; padding: 20px;">No bills found. Generate bills for a cycle to get started.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Generate Bills Modal -->
    <div class="modal" id="generateBillsModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Generate Bills</h2>
                <button class="modal-close" onclick="hideModal('generateBillsModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="generate_bills" value="1">
                    <div class="form-group">
                        <label>Select Cycle *</label>
                        <select name="cycle_id" required>
                            <?php 
                            $cycles->data_seek(0);
                            while($cycle = $cycles->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cycle['Cycle_id']; ?>">
                                    Cycle <?php echo $cycle['Cycle_id']; ?> (<?php echo date('d-m-Y', strtotime($cycle['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($cycle['end_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <small>Bills will be generated for all active members in the selected cycle.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('generateBillsModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Generate Bills</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
