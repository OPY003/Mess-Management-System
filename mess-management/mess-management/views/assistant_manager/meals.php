<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/meal.php';
require_once '../../controllers/cycle.php';
require_once '../../controllers/member.php';

Middleware::requireManagerOrAssistant();

$user = Auth::getUser();
$meals = MealController::getAllMeals();
$cycles = CycleController::getAllCycles();
$members = MemberController::getAllMembers();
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
        <div class="sidebar-brand">Assistant Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="meals.php" class="sidebar-menu-link">🍽️ Meals</a></li>
            <li class="sidebar-menu-item"><a href="expenses.php" class="sidebar-menu-link">💰 Expenses</a></li>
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
            <div class="page-header">
                <h1 class="page-title">Meals Management</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('addMealModal')">+ Add Meal</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <input type="text" class="table-search" data-table-search="mealsTable" placeholder="Search meals...">
                    </div>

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
                                            <td><?php echo htmlspecialchars($row['member_name']); ?></td>
                                            <td><?php echo $row['meal_count']; ?></td>
                                            <td><?php echo $row['Cycle_id']; ?></td>
                                            <td class="table-actions">
                                                <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 20px;">No meals found</td></tr>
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
                <h2 class="modal-title">Add Meal</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="mealForm" onsubmit="return validateMealForm()">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Member</label>
                        <select name="member_id">
                            <option value="">Select Member (Optional)</option>
                            <?php $members->data_seek(0); while($member = $members->fetch_assoc()): ?>
                                <option value="<?php echo $member['member_id']; ?>"><?php echo htmlspecialchars($member['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Meal Count *</label>
                        <input type="number" name="meal_count" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Cycle *</label>
                        <select name="cycle_id" required>
                            <option value="">Select Cycle</option>
                            <?php $cycles->data_seek(0); while($cy = $cycles->fetch_assoc()): ?>
                                <option value="<?php echo $cy['Cycle_id']; ?>"><?php echo date('d M Y', strtotime($cy['start_date'])); ?> - <?php echo date('d M Y', strtotime($cy['end_date'])); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('addMealModal')">Cancel</button>
                        <button type="submit" class="btn btn-success">Save</button>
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
