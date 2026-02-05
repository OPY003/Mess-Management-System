<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/expense.php';
require_once '../../controllers/cycle.php';

Middleware::requireManager();

$user = Auth::getUser();
$expenses = ExpenseController::getAllExpenses();
$categories = ExpenseController::getCategories();
$cycles = CycleController::getAllCycles();
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_expense'])) {
        $data = [
            'date' => $_POST['date'],
            'amount' => $_POST['amount'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category_id'],
            'cycle_id' => $_POST['cycle_id']
        ];
        $result = ExpenseController::createExpense($data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: expenses.php");
            exit();
        }
    } elseif (isset($_POST['edit_expense'])) {
        $id = $_POST['expense_id'];
        $data = [
            'date' => $_POST['date'],
            'amount' => $_POST['amount'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category_id']
        ];
        $result = ExpenseController::updateExpense($id, $data);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: expenses.php");
            exit();
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $result = ExpenseController::deleteExpense($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: expenses.php");
    exit();
}

// Get expense for editing
$editExpense = null;
if (isset($_GET['edit']) && isset($_GET['id'])) {
    $editExpense = ExpenseController::getExpenseById($_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses - Mess Management System</title>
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
            <li class="sidebar-menu-item active"><a href="#" class="sidebar-menu-link">💰 Expenses</a></li>
            <li class="sidebar-menu-item"><a href="bills.php" class="sidebar-menu-link">📋 Bills</a></li>
            <li class="sidebar-menu-item"><a href="deposits.php" class="sidebar-menu-link">💳 Deposits</a></li>
            <li class="sidebar-menu-item"><a href="rooms.php" class="sidebar-menu-link">🏠 Rooms</a></li>
            <li class="sidebar-menu-item"><a href="seat_assignments.php" class="sidebar-menu-link">🪑 Seat Assignments</a></li>
            <li class="sidebar-menu-item"><a href="cycles.php" class="sidebar-menu-link">🔄 Cycles</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">Expenses</div>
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
                <h1 class="page-title">Expenses Management</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="showModal('addExpenseModal')">+ Add Expense</button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-filter">
                        <input type="text" class="table-search" data-table-search="expensesTable" placeholder="Search expenses...">
                    </div>

                    <div class="table-responsive">
                        <table id="expensesTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Cycle</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($expenses && $expenses->num_rows > 0): ?>
                                    <?php while($row = $expenses->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                                            <td><?php echo htmlspecialchars($row['category_name_']); ?></td>
                                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                                            <td>৳<?php echo number_format($row['amount'], 2); ?></td>
                                            <td><?php echo $row['Cycle_id']; ?></td>
                                            <td class="table-actions">
                                                <a href="?edit=1&id=<?php echo $row['expense_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="?delete=1&id=<?php echo $row['expense_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this expense?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" style="text-align: center; padding: 20px;">No expenses recorded</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Expense Modal -->
    <div class="modal" id="addExpenseModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Add Expense</h2>
                <button class="modal-close" onclick="hideModal('addExpenseModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="expenseForm">
                    <input type="hidden" name="add_expense" value="1">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php 
                            $categories->data_seek(0);
                            while($cat = $categories->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name_']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Cycle *</label>
                        <select name="cycle_id" required>
                            <option value="">Select Cycle</option>
                            <?php 
                            $cycles->data_seek(0);
                            while($cy = $cycles->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cy['Cycle_id']; ?>">
                                    Cycle <?php echo $cy['Cycle_id']; ?> (<?php echo date('d-m-Y', strtotime($cy['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($cy['end_date'])); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="hideModal('addExpenseModal')">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Expense</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Expense Modal -->
    <?php if ($editExpense): ?>
    <div class="modal" id="editExpenseModal" style="display: block;">
        <div class="modal-dialog">
            <div class="modal-header">
                <h2 class="modal-title">Edit Expense</h2>
                <button class="modal-close" onclick="location.href='expenses.php'">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editExpenseForm">
                    <input type="hidden" name="edit_expense" value="1">
                    <input type="hidden" name="expense_id" value="<?php echo $editExpense['expense_id']; ?>">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo $editExpense['date']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php 
                            $categories->data_seek(0);
                            while($cat = $categories->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cat['category_id']; ?>" <?php echo $editExpense['category_id'] == $cat['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name_']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" step="0.01" min="0" value="<?php echo $editExpense['amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required><?php echo htmlspecialchars($editExpense['description']); ?></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="location.href='expenses.php'">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Expense</button>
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
