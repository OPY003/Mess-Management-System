<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/expense.php';
require_once '../../controllers/cycle.php';

Middleware::requireManagerOrAssistant();

$user = Auth::getUser();
$expenses = ExpenseController::getAllExpenses();
$categories = ExpenseController::getCategories();
$cycles = CycleController::getAllCycles();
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
        <div class="sidebar-brand">Assistant Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item"><a href="meals.php" class="sidebar-menu-link">🍽️ Meals</a></li>
            <li class="sidebar-menu-item active"><a href="expenses.php" class="sidebar-menu-link">💰 Expenses</a></li>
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
                                                <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" style="text-align: center; padding: 20px;">No expenses found</td></tr>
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
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="expenseForm" onsubmit="return validateExpenseForm()">
                    <div class="form-group">
                        <label>Date *</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php $categories->data_seek(0); while($cat = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name_']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" name="amount" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" required></textarea>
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
                        <button type="button" class="btn btn-secondary" onclick="hideModal('addExpenseModal')">Cancel</button>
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
