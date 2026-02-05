<?php
/**
 * User Registration Page
 * Allows new users to register as Members (inactive status)
 * Only Manager or Assistant Manager can activate accounts
 */

require_once 'config/db.php';
require_once 'config/auth.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif (strlen($name) < 3) {
        $error = 'Name must be at least 3 characters long';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($phone) < 10) {
        $error = 'Please enter a valid phone number';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if email already exists
        $email = escape($email);
        $check = query("SELECT member_id FROM Member WHERE email = '$email'");
        
        if ($check && $check->num_rows > 0) {
            $error = 'Email already registered. Please use a different email or try logging in.';
        } else {
            // Get Member role ID (should be 3)
            $roleResult = query("SELECT Role_id FROM Role WHERE Role_name = 'Member' OR name = 'Member' LIMIT 1");
            if (!$roleResult || $roleResult->num_rows == 0) {
                // Fallback: use role_id 3 if role lookup fails
                $role_id = 3;
            } else {
                $roleData = $roleResult->fetch_assoc();
                $role_id = (int)$roleData['Role_id'];
            }
            
            // Prepare data
            $name = escape($name);
            $phone = escape($phone);
            $hashedPassword = Auth::hashPassword($password);
            $join_date = date('Y-m-d');
            
            // Insert new member with is_active = 0 (inactive)
            $sql = "INSERT INTO Member (name, email, password, phone, join_date, is_active, Role_id, exit_date) 
                    VALUES ('$name', '$email', '$hashedPassword', '$phone', '$join_date', 0, $role_id, '0000-00-00')";
            
            if (query($sql)) {
                $message = "Registration successful! Your account has been created but is currently inactive. Please wait for a Manager or Assistant Manager to activate your account before you can login.";
            } else {
                $error = "Error creating account. Please try again.";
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
    <title>Register - Mess Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .register-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            padding: 20px;
        }
        
        .register-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h1 {
            color: #2c3e50;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        
        .register-header p {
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
        
        .form-group small {
            display: block;
            margin-top: 5px;
            color: #7f8c8d;
            font-size: 12px;
        }
        
        .register-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        .register-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }
        
        .register-info {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
            font-size: 13px;
        }
        
        .btn-register {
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
        
        .btn-register:hover {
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
        
        .form-error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }
        
        .form-error.show {
            display: block;
        }
        
        .password-strength {
            font-size: 12px;
            margin-top: 5px;
        }
        
        .password-strength.weak {
            color: #e74c3c;
        }
        
        .password-strength.medium {
            color: #f39c12;
        }
        
        .password-strength.strong {
            color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1>📝 Create Account</h1>
                <p>Register as a new member</p>
            </div>
            
            <div class="register-info">
                <strong>ℹ️ Important:</strong> After registration, your account will be inactive. A Manager or Assistant Manager must activate your account before you can login.
            </div>
            
            <?php if ($message): ?>
                <div class="register-message">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="register-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$message): ?>
                <form method="POST" id="registerForm" onsubmit="return validateRegisterForm()">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            placeholder="Enter your full name"
                            required
                            minlength="3"
                            data-rules="required|min:3"
                            data-name="Name"
                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        >
                        <div class="form-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="Enter your email"
                            required
                            data-rules="required|email"
                            data-name="Email"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        >
                        <div class="form-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            placeholder="Enter your phone number"
                            required
                            minlength="10"
                            data-rules="required|min:10|phone"
                            data-name="Phone"
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                        >
                        <small>Enter 10-digit phone number</small>
                        <div class="form-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter password (min 6 characters)"
                            required
                            minlength="6"
                            data-rules="required|min:6"
                            data-name="Password"
                            onkeyup="checkPasswordStrength(this.value)"
                        >
                        <div id="passwordStrength" class="password-strength"></div>
                        <div class="form-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Confirm your password"
                            required
                            minlength="6"
                            data-rules="required|min:6"
                            data-name="Confirm Password"
                        >
                        <div class="form-error"></div>
                    </div>
                    
                    <button type="submit" class="btn-register">Create Account</button>
                    <a href="index.php" class="btn-secondary">Already have an account? Login</a>
                </form>
            <?php else: ?>
                <a href="index.php" class="btn-register">Go to Login</a>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="assets/js/form_validation.js"></script>
    <script>
        function validateRegisterForm() {
            const form = document.getElementById('registerForm');
            const password = form.querySelector('[name="password"]').value;
            const confirmPassword = form.querySelector('[name="confirm_password"]').value;
            
            // Check password match
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                form.querySelector('[name="confirm_password"]').focus();
                return false;
            }
            
            // Check password length
            if (password.length < 6) {
                alert('Password must be at least 6 characters long!');
                form.querySelector('[name="password"]').focus();
                return false;
            }
            
            return true;
        }
        
        function checkPasswordStrength(password) {
            const strengthDiv = document.getElementById('passwordStrength');
            if (!password) {
                strengthDiv.textContent = '';
                strengthDiv.className = 'password-strength';
                return;
            }
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            if (strength <= 2) {
                strengthDiv.textContent = 'Weak password';
                strengthDiv.className = 'password-strength weak';
            } else if (strength <= 3) {
                strengthDiv.textContent = 'Medium password';
                strengthDiv.className = 'password-strength medium';
            } else {
                strengthDiv.textContent = 'Strong password';
                strengthDiv.className = 'password-strength strong';
            }
        }
    </script>
</body>
</html>

