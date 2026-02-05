<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/middleware.php';
require_once '../../controllers/member.php';

Middleware::requireLogin();

$user = Auth::getUser();
$memberId = $user['id'];
$member = MemberController::getMemberById($memberId);
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updateData = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'role_id' => $member['Role_id']
    ];
    
    $result = MemberController::updateMember($memberId, $updateData);
    $message = $result['message'];
    
    if ($result['success']) {
        $member = MemberController::getMemberById($memberId);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Mess Management System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">My Mess</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item"><a href="dashboard.php" class="sidebar-menu-link">📊 Dashboard</a></li>
            <li class="sidebar-menu-item active"><a href="profile.php" class="sidebar-menu-link">👤 Profile</a></li>
        </ul>
    </aside>

    <nav class="navbar">
        <button class="sidebar-toggle">☰</button>
        <div class="navbar-title">My Profile</div>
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
                <h1 class="page-title">My Profile</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <span><?php echo htmlspecialchars($message); ?></span>
                    <button class="alert-close">&times;</button>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width: 600px;">
                <div class="card-header">
                    <h3>Personal Information</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="<?php echo htmlspecialchars($member['name']); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="<?php echo htmlspecialchars($member['email']); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input 
                                type="text" 
                                id="phone" 
                                name="phone" 
                                value="<?php echo htmlspecialchars($member['phone']); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <input 
                                type="text" 
                                value="<?php echo htmlspecialchars($member['Role_name']); ?>"
                                disabled
                            >
                        </div>

                        <div class="form-group">
                            <label>Join Date</label>
                            <input 
                                type="text" 
                                value="<?php echo date('d-m-Y', strtotime($member['join_date'])); ?>"
                                disabled
                            >
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-success">Save Changes</button>
                            <a href="dashboard.php" class="btn btn-secondary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
