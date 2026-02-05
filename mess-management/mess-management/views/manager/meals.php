<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/meal.php';
require_once '../../controllers/cycle.php';
require_once '../../controllers/member.php';

Middleware::requireManager();

$user = Auth::getUser();
$action = $_GET['action'] ?? 'view';
$meals = null;
$cycles = CycleController::getAllCycles();
$members = MemberController::getAllMembers();
$message = '';
$selectedCycle = $_GET['cycle_id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_meal'])) {
        $data = [
            'date' => $_POST['date'],
            'meal_count' => $_POST['meal_count'],
            'member_id' => $_POST['member_id'] ?? null,
            'cycle_id' => $_POST['cycle_id']
        ];
        $result = MealController::addMeal($data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: meals.php");
            exit();
        }
    } elseif (isset($_POST['edit_meal'])) {
        $id = $_POST['meal_id'];
        $data = [
            'date' => $_POST['date'],
            'meal_count' => $_POST['meal_count'],
            'member_id' => $_POST['member_id'] ?? null
        ];
        $result = MealController::updateMeal($id, $data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: meals.php");
            exit();
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $result = MealController::deleteMeal($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: meals.php");
    exit();
}

// Get meals
if ($selectedCycle) {
    $meals = MealController::getMealsByCycle($selectedCycle);
} else {
    $meals = MealController::getAllMeals();
}

// Get meal for editing
$editMeal = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $editMeal = MealController::getMealById($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meals - Mess Management System</title>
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
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">🍽️ Meals</a></li>
            <li class="sidebar-menu-item"><a href="expenses.php" class="sidebar-menu-link">💰 Expenses</a></li>
            <li class="sidebar-menu-item"><a href="bills.php" class="sidebar-menu-link">📋 Bills</a></li>
            <li class="sidebar-menu-item"><a href="deposits.php" class="sidebar-menu-link">💳 Deposits</a></li>
            <li class="sidebar-menu-item"><a href="rooms.php" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Meals</div>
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
                <h1 class="page-title">Meals Management</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('addMealModal')">+ Add Meal</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>All Meals</h3>
                    <div class="table-filter">
                        <select onchange="location.href='meals.php?cycle_id=' + (this.value || '')" style="padding: 8px; margin-right: 10px;">
                            <option value="">All Cycles</option>
                            <?php 
                            $cycles->data_seek(0);
                            while($cycle = $cycles->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cycle['Cycle_id']; ?>" <?php echo $selectedCycle == $cycle['Cycle_id'] ? 'selected' : ''; ?>>
                                    Cycle <?php echo $cycle['Cycle_id']; ?> (<?php echo date('d-m-Y', strtotime($cycle['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($cycle['end_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="text" class="table-search" data-table-search="mealsTable" placeholder="Search meals...">
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="mealsTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Member</th>
                                    <th>Meal Count</th>
                                    <th>Cycle</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($meals && $meals->num_rows > 0): ?>
                                    <?php while($row = $meals->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td><?php echo htmlspecialchars($row['member_name'] ?? 'Not Assigned'); ?></td>
                                            <td><?php echo $row['meal_count']; ?></td>
                                            <td><?php echo $row['Cycle_id']; ?></td>
                                            <td class="table-actions">
                                                <a href="?edit=1&id=<?php echo $row['meal_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="?delete=1&id=<?php echo $row['meal_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this meal?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 20px;">No meals recorded</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Meal Modal -->
    <div class="modal" id="addMealModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Add New Meal</h2>
                <button class="modal-close" onclick="hideModal('addMealModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="addMealForm">
                    <input type="hidden" name="add_meal" value="1">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Member (Optional)</label>
                        <select name="member_id">
                            <option value="">Not Assigned</option>
                            <?php 
                            $members->data_seek(0);
                            while($member = $members->fetch_assoc()): 
                                if ($member['is_active']):
                            ?>
                                <option value="<?php echo $member['member_id']; ?>">
                                    <?php echo htmlspecialchars($member['name']); ?>
                                </option>
                            <?php 
                                endif;
                            endwhile; 
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Meal Count *</label>
                        <input type="number" name="meal_count" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Cycle *</label>
                        <select name="cycle_id" required>
                            <?php 
                            $cycles->data_seek(0);
                            while($cycle = $cycles->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cycle['Cycle_id']; ?>">
                                    Cycle <?php echo $cycle['Cycle_id']; ?> (<?php echo date('d-m-Y', strtotime($cycle['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($cycle['end_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('addMealModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Meal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Meal Modal -->
    <?php if ($editMeal): ?>
    <div class="modal" id="editMealModal" style="display: block;">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Edit Meal</h2>
                <button class="modal-close" onclick="location.href='meals.php'">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editMealForm">
                    <input type="hidden" name="edit_meal" value="1">
                    <input type="hidden" name="meal_id" value="<?php echo $editMeal['meal_id']; ?>">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo $editMeal['date']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Member (Optional)</label>
                        <select name="member_id">
                            <option value="">Not Assigned</option>
                            <?php 
                            $members->data_seek(0);
                            while($member = $members->fetch_assoc()): 
                                if ($member['is_active']):
                            ?>
                                <option value="<?php echo $member['member_id']; ?>" <?php echo $editMeal['member_id'] == $member['member_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($member['name']); ?>
                                </option>
                            <?php 
                                endif;
                            endwhile; 
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Meal Count *</label>
                        <input type="number" name="meal_count" min="1" value="<?php echo $editMeal['meal_count']; ?>" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="location.href='meals.php'">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Meal</button>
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
