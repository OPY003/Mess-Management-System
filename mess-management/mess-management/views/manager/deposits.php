<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/deposit.php';
require_once '../../controllers/member.php';

Middleware::requireManager();

$user = Auth::getUser();
$deposits = DepositController::getAllDeposits();
$members = MemberController::getAllMembers();
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_deposit'])) {
        $data = [
            'date' => $_POST['date'],
            'amount' => $_POST['amount'],
            'payment_method' => $_POST['payment_method'],
            'member_id' => $_POST['member_id']
        ];
        $result = DepositController::addDeposit($data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: deposits.php");
            exit();
        }
    } elseif (isset($_POST['edit_deposit'])) {
        $id = $_POST['deposit_id'];
        $data = [
            'date' => $_POST['date'],
            'amount' => $_POST['amount'],
            'payment_method' => $_POST['payment_method']
        ];
        $result = DepositController::updateDeposit($id, $data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: deposits.php");
            exit();
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $result = DepositController::deleteDeposit($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: deposits.php");
    exit();
}

// Get deposit for editing
$editDeposit = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $editDeposit = DepositController::getDepositById($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposits - Mess Management System</title>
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
            <li class="sidebar-menu-item"><a href="bills.php" class="sidebar-menu-link">📋 Bills</a></li>
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">💳 Deposits</a></li>
            <li class="sidebar-menu-item"><a href="rooms.php" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Deposits</div>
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
                <h1 class="page-title">Deposits</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('addDepositModal')">+ Add Deposit</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <input type="text" class="table-search" data-table-search="depositsTable" placeholder="Search deposits...">
                    </div>

                    <div class="table-responsive">
                        <table id="depositsTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($deposits && $deposits->num_rows > 0): ?>
                                    <?php while($row = $deposits->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>৳<?php echo number_format($row['amount'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td class="table-actions">
                                                <a href="?edit=1&id=<?php echo $row['deposit_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="?delete=1&id=<?php echo $row['deposit_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this deposit?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 20px;">No deposits found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Deposit Modal -->
    <div class="modal" id="addDepositModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Add Deposit</h2>
                <button class="modal-close" onclick="hideModal('addDepositModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="depositForm">
                    <input type="hidden" name="add_deposit" value="1">
                    <div class="form-group">
                        <label>Member *</label>
                        <select name="member_id" required>
                            <option value="">Select Member</option>
                            <?php 
                            $members->data_seek(0);
                            while($member = $members->fetch_assoc()): 
                                if ($member['is_active']):
                            ?>
                                <option value="<?php echo $member['member_id']; ?>">
                                    <?php echo htmlspecialchars($member['name']); ?>
                                </option>
                            <?php 
                                endif;
                            endwhile; 
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="">Select Method</option>
                            <option value="Bkash">Bkash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('addDepositModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Deposit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Deposit Modal -->
    <?php if ($editDeposit): ?>
    <div class="modal" id="editDepositModal" style="display: block;">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Edit Deposit</h2>
                <button class="modal-close" onclick="location.href='deposits.php'">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editDepositForm">
                    <input type="hidden" name="edit_deposit" value="1">
                    <input type="hidden" name="deposit_id" value="<?php echo $editDeposit['deposit_id']; ?>">
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" step="0.01" min="0" value="<?php echo $editDeposit['amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method" required>
                            <option value="Bkash" <?php echo $editDeposit['payment_method'] == 'Bkash' ? 'selected' : ''; ?>>Bkash</option>
                            <option value="Nagad" <?php echo $editDeposit['payment_method'] == 'Nagad' ? 'selected' : ''; ?>>Nagad</option>
                            <option value="Cash" <?php echo $editDeposit['payment_method'] == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                            <option value="Card" <?php echo $editDeposit['payment_method'] == 'Card' ? 'selected' : ''; ?>>Card</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo $editDeposit['date']; ?>" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="location.href='deposits.php'">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Deposit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
