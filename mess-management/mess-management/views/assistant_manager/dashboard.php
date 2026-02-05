<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/meal.php';
require_once '../../controllers/expense.php';
require_once '../../controllers/cycle.php';

Middleware::requireManagerOrAssistant();

$user = Auth::getUser();
$todaysMealsCount = MealController::getTodaysMealsCount();
$currentCycle = CycleController::getCurrentCycle();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistant Manager Dashboard - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">Assistant Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item active"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item"><a href="meals.php" class="sidebar-menu-link">🍽️ Meals</a></li>
            <li class="sidebar-menu-item"><a href="expenses.php" class="sidebar-menu-link">💰 Expenses</a></li>
            <li class="sidebar-menu-item"><a href="bills.php" class="sidebar-menu-link">📋 Bills</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🏠 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Assistant Manager Dashboard</div>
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
                <h1 class="page-title">Dashboard</h1>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card primary">
                    <div class="dashboard-card-label">Today's Meals</div>
                    <div class="dashboard-card-value"><?php echo $todaysMealsCount; ?></div>
                </div>
                <?php if ($currentCycle): ?>
                    <div class="dashboard-card success">
                        <div class="dashboard-card-label">Current Cycle</div>
                        <div class="dashboard-card-value" style="font-size: 14px;">
                            <?php echo date('M d', strtotime($currentCycle['start_date'])); ?> - <?php echo date('M d', strtotime($currentCycle['end_date'])); ?>
                        </div>
                    </div>
                    <div class="dashboard-card warning">
                        <div class="dashboard-card-label">Total Expenses</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">
                            ৳<?php echo number_format($currentCycle['total_expense_'], 0); ?>
                        </div>
                    </div>
                    <div class="dashboard-card danger">
                        <div class="dashboard-card-label">Meal Rate</div>
                        <div class="dashboard-card-value" style="font-size: 18px;">
                            ৳<?php echo number_format($currentCycle['calculated_rate_'], 2); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <a href="meals.php" class="btn btn-primary btn-block">Add Meal</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="expenses.php" class="btn btn-primary btn-block">Add Expense</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="bills.php" class="btn btn-primary btn-block">View Bills</a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="cycles.php" class="btn btn-primary btn-block">View Cycles</a>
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
