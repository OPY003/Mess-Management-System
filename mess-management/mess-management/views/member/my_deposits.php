<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/deposit.php';

Middleware::requireLogin();

$user = Auth::getUser();
$memberId = $user['id'];
$deposits = DepositController::getDepositsByMember($memberId);
$totalDeposits = DepositController::getTotalDepositsByMember($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Deposits - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">My Mess</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item"><a href="my_meals.php" class="sidebar-menu-link">🍽️ My Meals</a></li>
            <li class="sidebar-menu-item"><a href="my_bills.php" class="sidebar-menu-link">📋 My Bills</a></li>
            <li class="sidebar-menu-item active"><a href="my_deposits.php" class="sidebar-menu-link">💳 My Deposits</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">My Deposits</div>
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
                <h1 class="page-title">My Deposits</h1>
            </div>

            <div class="card" style="margin-bottom: 20px;">
                <div class="card-header">
                    <h3>Total Deposited</h3>
                </div>
                <div class="card-body">
                    <div style="font-size: 32px; font-weight: 700; color: #2c3e50;">৳<?php echo number_format($totalDeposits, 2); ?></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>All Deposits</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($deposits && $deposits->num_rows > 0): ?>
                                    <?php while($row = $deposits->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td>৳<?php echo number_format($row['amount'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" style="text-align: center; padding: 20px;">No deposits found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
