<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/seat.php';
require_once '../../controllers/room.php';

Middleware::requireManager();

$user = Auth::getUser();
$roomId = $_GET['room_id'] ?? null;
$seats = $roomId ? SeatController::getSeatsByRoom($roomId) : SeatController::getAllSeats();
$rooms = RoomController::getAllRooms();
$message = '';

// Handle toggle availability
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $result = SeatController::toggleAvailability($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: seats.php" . ($roomId ? "?room_id=$roomId" : ""));
    exit();
}

// Handle create seat
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_seat'])) {
    $data = [
        'seat_number' => $_POST['seat_number'],
        'room_id' => $_POST['room_id']
    ];
    $result = SeatController::createSeat($data);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    if ($result['success']) {
        header("Location: seats.php" . ($roomId ? "?room_id=$roomId" : ""));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seats - Mess Management System</title>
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
            <li class="sidebar-menu-item"><a href="deposits.php" class="sidebar-menu-link">💳 Deposits</a></li>
            <li class="sidebar-menu-item"><a href="rooms.php" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">🪑 Seats</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Seats</div>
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
                <h1 class="page-title">Seats</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('newSeatModal')">+ Add Seat</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <select onchange="location.href='seats.php?room_id=' + (this.value || '')" style="padding: 8px; margin-right: 10px;">
                            <option value="">All Rooms</option>
                            <?php 
                            $rooms->data_seek(0);
                            while($room = $rooms->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $room['room_id']; ?>" <?php echo $roomId == $room['room_id'] ? 'selected' : ''; ?>>
                                    Room <?php echo htmlspecialchars($room['room_number']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="text" class="table-search" data-table-search="seatsTable" placeholder="Search seats...">
                    </div>

                    <div class="table-responsive">
                        <table id="seatsTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>Seat Number</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($seats && $seats->num_rows > 0): ?>
                                    <?php while($row = $seats->fetch_assoc()): ?>
                                        <tr>
                                            <td>Room <?php echo htmlspecialchars($row['room_number'] ?? 'N/A'); ?></td>
                                            <td><?php echo $row['seat_number']; ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $row['is_available'] ? 'active' : 'inactive'; ?>">
                                                    <?php echo $row['is_available'] ? 'Available' : 'Occupied'; ?>
                                                </span>
                                            </td>
                                            <td class="table-actions">
                                                <a href="?toggle=1&id=<?php echo $row['seat_id']; ?><?php echo $roomId ? '&room_id=' . $roomId : ''; ?>" class="btn btn-sm btn-primary" onclick="return confirm('Toggle seat availability?')">
                                                    <?php echo $row['is_available'] ? 'Mark Occupied' : 'Mark Available'; ?>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" style="text-align: center; padding: 20px;">No seats found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- New Seat Modal -->
    <div class="modal" id="newSeatModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Add New Seat</h2>
                <button class="modal-close" onclick="hideModal('newSeatModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="seatForm">
                    <input type="hidden" name="create_seat" value="1">
                    <div class="form-group">
                        <label>Room *</label>
                        <select name="room_id" required>
                            <option value="">Select Room</option>
                            <?php 
                            $rooms->data_seek(0);
                            while($room = $rooms->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $room['room_id']; ?>" <?php echo $roomId == $room['room_id'] ? 'selected' : ''; ?>>
                                    Room <?php echo htmlspecialchars($room['room_number']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Seat Number *</label>
                        <input type="number" name="seat_number" min="1" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('newSeatModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Seat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
