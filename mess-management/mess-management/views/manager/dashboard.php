<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/member.php';
require_once '../../controllers/meal.php';
require_once '../../controllers/expense.php';
require_once '../../controllers/cycle.php';
require_once '../../controllers/bill.php';
require_once '../../controllers/seat.php';

Middleware::requireManager();

$user = Auth::getUser();
$activeMembersCount = MemberController::getActiveMembersCount();
$totalMembersCount = MemberController::getTotalMembersCount();
$todaysMealsCount = MealController::getTodaysMealsCount();
$availableSeatsCount = SeatController::getAvailableSeatsCount();
$pendingBillsCount = BillController::getPendingBillsCount();

$currentCycle = CycleController::getCurrentCycle();
$cycleInfo = $currentCycle ? [
    'start' => $currentCycle['start_date'],
    'end' => $currentCycle['end_date'],
    'expense' => $currentCycle['total_expense_'],
    'rate' => $currentCycle['calculated_rate_']
] : null;

$recentMembers = MemberController::getAllMembers();
$recentMeals = MealController::getAllMeals();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">Mess Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item active">
                <a href="dashboard.php" class="sidebar-menu-link">
                    📊 Dashboard
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    👥 Members
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="members.php" class="sidebar-submenu-link">View Members</a></li>
                    <li><a href="add_member.php" class="sidebar-submenu-link">Add Member</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    🍽️ Meals
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="meals.php" class="sidebar-submenu-link">View Meals</a></li>
                    <li><a href="meals.php?action=add" class="sidebar-submenu-link">Add Meal</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    💰 Expenses
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="expenses.php" class="sidebar-submenu-link">View Expenses</a></li>
                    <li><a href="expenses.php?action=add" class="sidebar-submenu-link">Add Expense</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    📋 Bills
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="bills.php" class="sidebar-submenu-link">View Bills</a></li>
                    <li><a href="bills.php?action=generate" class="sidebar-submenu-link">Generate Bills</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    🏠 Rooms & Seats
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="rooms.php" class="sidebar-submenu-link">Rooms</a></li>
                    <li><a href="seats.php" class="sidebar-submenu-link">Seats</a></li>
                    <li><a href="seat_assignments.php" class="sidebar-submenu-link">Assignments</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    🔄 Cycles
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="cycles.php" class="sidebar-submenu-link">View Cycles</a></li>
                    <li><a href="cycles.php?action=new" class="sidebar-submenu-link">New Cycle</a></li>
                </ul>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">
                    💳 Deposits
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="deposits.php" class="sidebar-submenu-link">View Deposits</a></li>
                </ul>
            </li>
        </ul>
    </aside>

    <!-- Top Navbar -->
    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Manager Dashboard</div>
        <div class="navbar-user">
            <div class="user-dropdown">
                <div class="user-name" data-dropdown-toggle="userDropdown">
                    👤 <?php echo htmlspecialchars($user['name']); ?>
                </div>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="../../logout.php" class="dropdown-menu-item">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-wrapper">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="location.href='members.php'">+ Add Member</button>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="dashboard-grid">
                <div class="dashboard-card primary">
                    <div class="dashboard-card-label">Active Members</div>
                    <div class="dashboard-card-value"><?php echo $activeMembersCount; ?></div>
                </div>
                <div class="dashboard-card success">
                    <div class="dashboard-card-label">Total Members</div>
                    <div class="dashboard-card-value"><?php echo $totalMembersCount; ?></div>
                </div>
                <div class="dashboard-card warning">
                    <div class="dashboard-card-label">Today's Meals</div>
                    <div class="dashboard-card-value"><?php echo $todaysMealsCount; ?></div>
                </div>
                <div class="dashboard-card danger">
                    <div class="dashboard-card-label">Pending Bills</div>
                    <div class="dashboard-card-value"><?php echo $pendingBillsCount; ?></div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="dashboard-grid">
                <div class="dashboard-card primary">
                    <div class="dashboard-card-label">Available Seats</div>
                    <div class="dashboard-card-value"><?php echo $availableSeatsCount; ?></div>
                </div>
                <?php if ($cycleInfo): ?>
                    <div class="dashboard-card success">
                        <div class="dashboard-card-label">Current Cycle</div>
                        <div class="dashboard-card-value" style="font-size: 16px;">
                            <?php echo date('M d', strtotime($cycleInfo['start'])); ?> - <?php echo date('M d', strtotime($cycleInfo['end'])); ?>
                        </div>
                    </div>
                    <div class="dashboard-card warning">
                        <div class="dashboard-card-label">Total Expenses</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">
                            ৳<?php echo number_format($cycleInfo['expense'], 0); ?>
                        </div>
                    </div>
                    <div class="dashboard-card danger">
                        <div class="dashboard-card-label">Meal Rate</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">
                            ৳<?php echo number_format($cycleInfo['rate'], 2); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Links -->
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <a href="members.php" class="btn btn-primary btn-block">Manage Members</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="meals.php" class="btn btn-primary btn-block">Add Meal</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="expenses.php" class="btn btn-primary btn-block">Add Expense</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="bills.php" class="btn btn-primary btn-block">Generate Bills</a>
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
