<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/member.php';
require_once '../../controllers/role.php';

Middleware::requireManager();

$user = Auth::getUser();
$action = $_GET['action'] ?? 'view';
$member = null;
$members = null;
$roles = RoleController::getAllRoles();
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($action == 'add') {
        $result = MemberController::createMember($_POST);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: members.php");
            exit();
        }
    } elseif ($action == 'edit' && isset($_POST['member_id'])) {
        $result = MemberController::updateMember($_POST['member_id'], $_POST);
        $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
        if ($result['success']) {
            header("Location: members.php");
            exit();
        }
    }
}

// Handle activation/deactivation
if (isset($_GET['activate']) && isset($_GET['id'])) {
    $result = MemberController::activateMember($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: members.php");
    exit();
}

if (isset($_GET['deactivate']) && isset($_GET['id'])) {
    $result = MemberController::deactivateMember($_GET['id']);
    $message = $result['success'] ? $result['message'] : 'Error: ' . $result['message'];
    header("Location: members.php");
    exit();
}

if ($action == 'edit' && isset($_GET['id'])) {
    $member = MemberController::getMemberById($_GET['id']);
} elseif ($action == 'view') {
    $members = MemberController::getAllMembers();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $action == 'view' ? 'Members' : 'Member Form'; ?> - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">Mess Manager</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a>
            </li>
            <li class="sidebar-menu-item active">
                <a href="#" class="sidebar-menu-link">👥 Members</a>
                <ul class="sidebar-submenu">
                    <li><a href="members.php" class="sidebar-submenu-link active">View Members</a></li>
                    <li><a href="add_member.php" class="sidebar-submenu-link">Add Member</a></li>
                </ul>
            </li>
        </ul>
    </aside>

    <!-- Top Navbar -->
    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title"><?php echo $action == 'view' ? 'Members' : 'Member Form'; ?></div>
        <div class="navbar-user">
            <div class="user-dropdown">
                <div class="user-name" data-dropdown-toggle="userDropdown">
                    👤 <?php echo htmlspecialchars($user['name']); ?>
                </div>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="../../logout.php" class="dropdown-menu-item">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-wrapper">
        <div class="main-content">
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <span><?php echo htmlspecialchars($message); ?></span>
                    <button class="alert-close">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($action == 'view'): ?>
                <!-- Members List -->
                <div class="page-header">
                    <h1 class="page-title">Members</h1>
                    <div class="page-actions">
                        <a href="add_member.php" class="btn btn-primary">+ Add Member</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-filter">
                            <input type="text" class="table-search" data-table-search="membersTable" placeholder="Search members...">
                        </div>

                        <div class="table-responsive">
                            <table id="membersTable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th data-sort data-table="membersTable">Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $members->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                            <td><span class="badge badge-primary"><?php echo htmlspecialchars($row['Role_name']); ?></span></td>
                                            <td>
                                                <span class="status-badge <?php echo $row['is_active'] ? 'active' : 'inactive'; ?>">
                                                    <?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?>
                                                </span>
                                            </td>
                                            <td class="table-actions">
                                                <a href="?action=edit&id=<?php echo $row['member_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <?php if ($row['is_active']): ?>
                                                    <a href="?deactivate=1&id=<?php echo $row['member_id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Are you sure you want to deactivate this member?')">Deactivate</a>
                                                <?php else: ?>
                                                    <a href="?activate=1&id=<?php echo $row['member_id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Activate this member? They will be able to login after activation.')">Activate</a>
                                                <?php endif; ?>
                                                <a href="#" onclick="confirmDelete(<?php echo $row['member_id']; ?>)" class="btn btn-sm btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <!-- Add/Edit Member Form -->
                <div class="page-header">
                    <h1 class="page-title"><?php echo $action == 'add' ? 'Add New Member' : 'Edit Member'; ?></h1>
                </div>

                <div class="card" style="max-width: 600px;">
                    <div class="card-body">
                        <form method="POST" id="memberForm" onsubmit="return validateMemberForm()">
                            <?php if ($action == 'edit'): ?>
                                <input type="hidden" name="member_id" value="<?php echo $member['member_id']; ?>">
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="<?php echo $action == 'edit' ? htmlspecialchars($member['name']) : ''; ?>"
                                    data-rules="required|min:3"
                                    data-name="Full Name"
                                    required
                                >
                                <div class="form-error"></div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="<?php echo $action == 'edit' ? htmlspecialchars($member['email']) : ''; ?>"
                                    data-rules="required|email"
                                    data-name="Email"
                                    required
                                >
                                <div class="form-error"></div>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input 
                                    type="text" 
                                    id="phone" 
                                    name="phone" 
                                    value="<?php echo $action == 'edit' ? htmlspecialchars($member['phone']) : ''; ?>"
                                    data-rules="required|phone"
                                    data-name="Phone"
                                    placeholder="10-digit phone number"
                                    required
                                >
                                <div class="form-error"></div>
                            </div>

                            <div class="form-group">
                                <label for="role_id">Role *</label>
                                <select name="role_id" id="role_id" required>
                                    <option value="">Select Role</option>
                                    <?php while($role = $roles->fetch_assoc()): ?>
                                        <option value="<?php echo $role['Role_id']; ?>" 
                                            <?php echo ($action == 'edit' && $member['Role_id'] == $role['Role_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($role['Role_name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <div class="form-error"></div>
                            </div>

                            <div class="form-group">
                                <label for="join_date">Join Date *</label>
                                <input 
                                    type="date" 
                                    id="join_date" 
                                    name="join_date" 
                                    value="<?php echo $action == 'edit' ? htmlspecialchars($member['join_date']) : date('Y-m-d'); ?>"
                                    required
                                >
                                <div class="form-error"></div>
                            </div>

                            <?php if ($action == 'add'): ?>
                                <div class="form-group">
                                    <label for="password">Password *</label>
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        data-rules="required|min:6"
                                        data-name="Password"
                                        required
                                    >
                                    <div class="form-error"></div>
                                </div>
                            <?php endif; ?>

                            <div style="display: flex; gap: 10px;">
                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="members.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/form_validation.js"></script>
    <script src="../../assets/js/dashboard.js"></script>

    <script>
        function confirmDelete(memberId) {
            if (confirm('Are you sure you want to delete this member?')) {
                // Implement delete functionality
                console.log('Delete member:', memberId);
            }
        }
    </script>
</body>
</html>
