<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/seat_assign.php';

Middleware::requireManagerOrAssistant();

$user = Auth::getUser();
$assignments = SeatAssignmentController::getAllAssignments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Assignments - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">Assistant Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="seat_assignments.php" class="sidebar-menu-link">🏠 Seat Assignments</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Seat Assignments</div>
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
                <h1 class="page-title">Seat Assignments</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <input type="text" class="table-search" data-table-search="assignmentsTable" placeholder="Search assignments...">
                    </div>

                    <div class="table-responsive">
                        <table id="assignmentsTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Room</th>
                                    <th>Seat</th>
                                    <th>From Date</th>
                                    <th>To Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($assignments && $assignments->num_rows > 0): ?>
                                    <?php while($row = $assignments->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td>Room <?php echo htmlspecialchars($row['room_number']); ?></td>
                                            <td><?php echo $row['seat_number']; ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row['start_date'])); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row['end_date'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 20px;">No assignments found</td></tr>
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
