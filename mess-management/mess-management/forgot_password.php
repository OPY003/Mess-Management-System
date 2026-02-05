<?php
/**
 * Forgot Password Page
 * Allows users to reset their password by email
 */

require_once 'config/db.php';
require_once 'config/auth.php';

$message = '';
$error = '';
$showResetForm = false;
$userEmail = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['step']) && $_POST['step'] == 'verify') {
        // Step 1: Verify email
        $email = $_POST['email'] ?? '';
        
        if (empty($email)) {
            $error = 'Please enter your email address';
        } else {
            $email = escape($email);
            $result = query("SELECT member_id, name, email FROM Member WHERE email = '$email' AND is_active = 1");
            
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $showResetForm = true;
                $userEmail = $user['email'];
                $message = "Email verified! Please set a new password for " . htmlspecialchars($user['name']);
            } else {
                $error = 'Email not found or account is inactive. Please check your email address.';
            }
        }
    } elseif (isset($_POST['step']) && $_POST['step'] == 'reset') {
        // Step 2: Reset password
        $email = $_POST['email'] ?? '';
        $new_password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($email) || empty($new_password) || empty($confirm_password)) {
            $error = 'Please fill in all fields';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Passwords do not match';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password must be at least 6 characters long';
        } else {
            $email = escape($email);
            $hashedPassword = Auth::hashPassword($new_password);
            
            $update = query("UPDATE Member SET password = '$hashedPassword' WHERE email = '$email' AND is_active = 1");
            
            if ($update) {
                $message = "Password reset successfully! You can now login with your new password.";
                $showResetForm = false;
            } else {
                $error = "Error updating password. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Mess Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .forgot-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        }
        
        .forgot-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }
        
        .forgot-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .forgot-header h1 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        
        .forgot-header p {
            color: #7f8c8d;
            margin: 0;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .forgot-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        .forgot-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }
        
        .btn-reset {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .btn-reset:hover {
            background-color: #2980b9;
        }
        
        .btn-secondary {
            width: 100%;
            padding: 12px;
            background-color: #95a5a6;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        
        .steps-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ecf0f1;
            color: #7f8c8d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 10px;
        }
        
        .step.active {
            background: #3498db;
            color: white;
        }
        
        .step.completed {
            background: #27ae60;
            color: white;
        }
        
        .password-requirements {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-card">
            <div class="forgot-header">
                <h1>🔑 Forgot Password</h1>
                <p>Reset your account password</p>
            </div>
            
            <div class="steps-indicator">
                <div class="step <?php echo !$showResetForm ? 'active' : 'completed'; ?>">1</div>
                <div class="step <?php echo $showResetForm ? 'active' : ''; ?>">2</div>
            </div>
            
            <?php if ($message): ?>
                <div class="forgot-message">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="forgot-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$showResetForm && !$message): ?>
                <!-- Step 1: Enter Email -->
                <form method="POST">
                    <input type="hidden" name="step" value="verify">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your registered email"
                            required
                            autofocus
                        >
                    </div>
                    <button type="submit" class="btn-reset">Verify Email</button>
                    <a href="index.php" class="btn-secondary">Back to Login</a>
                </form>
            <?php elseif ($showResetForm): ?>
                <!-- Step 2: Reset Password -->
                <form method="POST" id="resetForm" onsubmit="return validateResetForm()">
                    <input type="hidden" name="step" value="reset">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($userEmail); ?>">
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter new password"
                            required
                            minlength="6"
                            data-rules="required|min:6"
                            data-name="Password"
                        >
                        <div class="password-requirements">Password must be at least 6 characters</div>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm new password"
                            required
                            minlength="6"
                            data-rules="required|min:6"
                            data-name="Confirm Password"
                        >
                    </div>
                    <button type="submit" class="btn-reset">Reset Password</button>
                    <a href="index.php" class="btn-secondary">Back to Login</a>
                </form>
            <?php else: ?>
                <!-- Success Message -->
                <a href="index.php" class="btn-reset">Go to Login</a>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="assets/js/form_validation.js"></script>
    <script>
        function validateResetForm() {
            const form = document.getElementById('resetForm');
            const password = form.querySelector('[name="password"]').value;
            const confirmPassword = form.querySelector('[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters long!');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>

