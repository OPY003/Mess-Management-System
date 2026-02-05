<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/bill.php';

Middleware::requireLogin();

$user = Auth::getUser();
$memberId = $user['id'];
$bills = BillController::getBillsByMember($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bills - Mess Management System</title>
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
            <li class="sidebar-menu-item active"><a href="my_bills.php" class="sidebar-menu-link">📋 My Bills</a></li>
            <li class="sidebar-menu-item"><a href="my_deposits.php" class="sidebar-menu-link">💳 My Deposits</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">My Bills</div>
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
                <h1 class="page-title">My Bills</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Meal Charge</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Meal Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($bills && $bills->num_rows > 0): ?>
                                    <?php while($row = $bills->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td>৳<?php echo number_format($row['total_meal_charge_'], 2); ?></td>
                                            <td>৳<?php echo number_format($row['Closing_balance'], 2); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $row['is_settled_'] ? 'active' : 'pending'; ?>">
                                                    <?php echo $row['is_settled_'] ? 'Settled' : 'Pending'; ?>
                                                </span>
                                            </td>
                                            <td>৳<?php echo number_format($row['meal_rate'], 2); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 20px;">No bills found</td></tr>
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
