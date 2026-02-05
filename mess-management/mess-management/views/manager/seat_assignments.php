<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/seat_assign.php';

Middleware::requireManager();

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
        <div class="sidebar-brand">Mess Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">🏠 Rooms & Seats</a></li>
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
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('assignSeatModal')">+ Assign Seat</button>
                </div>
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
                                    <th>Actions</th>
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
                                            <td class="table-actions">
                                                <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="#" class="btn btn-sm btn-danger">End</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" style="text-align: center; padding: 20px;">No assignments found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Assign Seat Modal -->
    <div class="modal" id="assignSeatModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Assign Seat</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="seatAssignmentForm" onsubmit="return validateSeatAssignmentForm()">
                    <div class="form-group">
                        <label>Member *</label>
                        <select name="member_id" required>
                            <option value="">Select Member</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Seat *</label>
                        <select name="seat_id" required>
                            <option value="">Select Seat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Date *</label>
                        <input type="date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label>End Date *</label>
                        <input type="date" name="end_date" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('assignSeatModal')">Cancel</button>
                        <button type="submit" class="btn btn-success">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/form_validation.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
