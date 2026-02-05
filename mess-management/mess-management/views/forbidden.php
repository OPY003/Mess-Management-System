<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Forbidden</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/layout.css">
    <style>
        .forbidden-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #e74c3c 100%);
        }
        
        .forbidden-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 60px 40px;
            text-align: center;
            max-width: 500px;
        }
        
        .forbidden-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .forbidden-title {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .forbidden-message {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 30px;
        }
        
        .forbidden-details {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 30px;
            text-align: left;
            font-size: 14px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="forbidden-container">
        <div class="forbidden-card">
            <div class="forbidden-icon">🚫</div>
            <h1 class="forbidden-title">Access Forbidden</h1>
            <p class="forbidden-message">
                You don't have permission to access this resource.
            </p>
            
            <div class="forbidden-details">
                <strong>Your Role:</strong> <?php echo htmlspecialchars(Auth::getUserRole() ?? 'Unknown'); ?><br>
                <strong>Required Role:</strong> Administrator/Manager Only
            </div>
            
            <a href="/index.php" class="btn btn-primary">Go to Login</a>
        </div>
    </div>
</body>
</html>
