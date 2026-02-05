<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/meal.php';
require_once '../../controllers/bill.php';
require_once '../../controllers/deposit.php';
require_once '../../controllers/seat_assign.php';

Middleware::requireLogin();

$user = Auth::getUser();
$memberId = $user['id'];

// Get member's current data
$currentBill = query("SELECT * FROM Bill WHERE member_id = $memberId AND is_settled_ = 0 ORDER BY date DESC LIMIT 1");
$currentBillData = $currentBill ? $currentBill->fetch_assoc() : null;

$totalDeposits = DepositController::getTotalDepositsByMember($memberId);
$todaysMeals = query("SELECT COUNT(*) as count FROM Meal WHERE member_id = $memberId AND date = '" . date('Y-m-d') . "'");
$todaysMealsData = $todaysMeals ? $todaysMeals->fetch_assoc() : ['count' => 0];

$currentAssignment = SeatAssignmentController::getCurrentAssignmentByMember($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">My Mess</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item active"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item"><a href="my_meals.php" class="sidebar-menu-link">🍽️ My Meals</a></li>
            <li class="sidebar-menu-item"><a href="my_bills.php" class="sidebar-menu-link">📋 My Bills</a></li>
            <li class="sidebar-menu-item"><a href="my_deposits.php" class="sidebar-menu-link">💳 My Deposits</a></li>
            <li class="sidebar-menu-item"><a href="my_seat.php" class="sidebar-menu-link">🏠 My Seat</a></li>
            <li class="sidebar-menu-item"><a href="profile.php" class="sidebar-menu-link">👤 Profile</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Member Dashboard</div>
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
                <h1 class="page-title">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card primary">
                    <div class="dashboard-card-label">Today's Meals</div>
                    <div class="dashboard-card-value"><?php echo $todaysMealsData['count']; ?></div>
                </div>
                <div class="dashboard-card success">
                    <div class="dashboard-card-label">Total Deposits</div>
                    <div class="dashboard-card-value" style="font-size: 18px;">৳<?php echo number_format($totalDeposits, 0); ?></div>
                </div>
                <?php if ($currentBillData): ?>
                    <div class="dashboard-card warning">
                        <div class="dashboard-card-label">Pending Bill</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">৳<?php echo number_format($currentBillData['total_meal_charge_'], 0); ?></div>
                    </div>
                    <div class="dashboard-card danger">
                        <div class="dashboard-card-label">Balance</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">৳<?php echo number_format($currentBillData['Closing_balance'], 0); ?></div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($currentAssignment): ?>
                <div class="card" style="margin-top: 30px;">
                    <div class="card-header">
                        <h3>My Seat Assignment</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <strong>Room:</strong> Room <?php echo htmlspecialchars($currentAssignment['room_number']); ?><br>
                                <strong>Seat Number:</strong> <?php echo $currentAssignment['seat_number']; ?><br>
                            </div>
                            <div class="col-6">
                                <strong>From:</strong> <?php echo date('d-m-Y', strtotime($currentAssignment['start_date'])); ?><br>
                                <strong>To:</strong> <?php echo date('d-m-Y', strtotime($currentAssignment['end_date'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h3>Quick Links</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <a href="my_meals.php" class="btn btn-primary btn-block">View Meals</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="my_bills.php" class="btn btn-primary btn-block">View Bills</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="my_deposits.php" class="btn btn-primary btn-block">View Deposits</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="profile.php" class="btn btn-primary btn-block">Edit Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
