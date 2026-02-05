<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/seat_assign.php';

Middleware::requireLogin();

$user = Auth::getUser();
$memberId = $user['id'];
$assignment = SeatAssignmentController::getCurrentAssignmentByMember($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Seat - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">My Mess</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="my_seat.php" class="sidebar-menu-link">🏠 My Seat</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">My Seat Assignment</div>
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
                <h1 class="page-title">My Seat Assignment</h1>
            </div>

            <?php if ($assignment): ?>
                <div class="card">
                    <div class="card-header">
                        <h3>Current Assignment</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <h4>Location Details</h4>
                                <p>
                                    <strong>Room:</strong> Room <?php echo htmlspecialchars($assignment['room_number']); ?><br>
                                    <strong>Seat Number:</strong> <?php echo $assignment['seat_number']; ?>
                                </p>
                            </div>
                            <div class="col-6">
                                <h4>Duration</h4>
                                <p>
                                    <strong>Start Date:</strong> <?php echo date('d-m-Y', strtotime($assignment['start_date'])); ?><br>
                                    <strong>End Date:</strong> <?php echo date('d-m-Y', strtotime($assignment['end_date'])); ?><br>
                                    <strong>Duration:</strong> <?php 
                                        $start = new DateTime($assignment['start_date']);
                                        $end = new DateTime($assignment['end_date']);
                                        $diff = $end->diff($start);
                                        echo $diff->days . " days";
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    No active seat assignment found. Please contact the manager.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
