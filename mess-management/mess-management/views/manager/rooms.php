<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/room.php';
require_once '../../controllers/seat.php';

Middleware::requireManager();

$user = Auth::getUser();
$rooms = RoomController::getAllRooms();
$message = '';
$editRoom = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_room'])) {
        $data = [
            'room_number' => $_POST['room_number'],
            'total_seats' => $_POST['total_seats']
        ];
        $result = RoomController::createRoom($data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: rooms.php");
            exit();
        }
    } elseif (isset($_POST['edit_room'])) {
        $id = $_POST['room_id'];
        $data = [
            'room_number' => $_POST['room_number'],
            'total_seats' => $_POST['total_seats']
        ];
        $result = RoomController::updateRoom($id, $data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: rooms.php");
            exit();
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $result = RoomController::deleteRoom($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: rooms.php");
    exit();
}

// Get room for editing
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $editRoom = RoomController::getRoomById($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms - Mess Management System</title>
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
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item"><a href="seats.php" class="sidebar-menu-link">🪑 Seats</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Rooms</div>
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
                <h1 class="page-title">Rooms</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('newRoomModal')">+ Add Room</button>
                </div>
            </div>

            <div class="row">
                <?php if ($rooms && $rooms->num_rows > 0): ?>
                    <?php while($room = $rooms->fetch_assoc()): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Room <?php echo htmlspecialchars($room['room_number']); ?></h4>
                                </div>
                                <div class="card-body">
                                    <p><strong>Total Seats:</strong> <?php echo $room['total_seats']; ?></p>
                                    <p><strong>Room ID:</strong> <?php echo $room['room_id']; ?></p>
                                    <div class="page-actions" style="margin-top: 15px;">
                                        <a href="?edit=1&id=<?php echo $room['room_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="seats.php?room_id=<?php echo $room['room_id']; ?>" class="btn btn-sm btn-info">View Seats</a>
                                        <a href="?delete=1&id=<?php echo $room['room_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this room? This will also delete all seats in this room.')">Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info">No rooms found. <a href="#" onclick="showModal('newRoomModal')">Create a new room</a></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- New Room Modal -->
    <div class="modal" id="newRoomModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Add New Room</h2>
                <button class="modal-close" onclick="hideModal('newRoomModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="roomForm">
                    <input type="hidden" name="add_room" value="1">
                    <div class="form-group">
                        <label>Room Number *</label>
                        <input type="text" name="room_number" required placeholder="e.g., 101, A-201">
                    </div>
                    <div class="form-group">
                        <label>Total Seats *</label>
                        <input type="number" name="total_seats" min="1" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('newRoomModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Room Modal -->
    <?php if ($editRoom): ?>
    <div class="modal" id="editRoomModal" style="display: block;">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Edit Room</h2>
                <button class="modal-close" onclick="location.href='rooms.php'">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editRoomForm">
                    <input type="hidden" name="edit_room" value="1">
                    <input type="hidden" name="room_id" value="<?php echo $editRoom['room_id']; ?>">
                    <div class="form-group">
                        <label>Room Number *</label>
                        <input type="text" name="room_number" value="<?php echo htmlspecialchars($editRoom['room_number']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Total Seats *</label>
                        <input type="number" name="total_seats" min="1" value="<?php echo $editRoom['total_seats']; ?>" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="location.href='rooms.php'">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Room</button>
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
