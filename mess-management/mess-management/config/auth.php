<?php
session_start();
require_once 'db.php';

class Auth {
    
    /**
     * Hash password using password_hash
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
    
    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Login user
     */
    public static function login($email, $password) {
        global $conn;
        
        $email = escape($email);
        
        $sql = "SELECT m.member_id, m.name, m.email, m.password, m.is_active, r.Role_id, r.Role_name 
                FROM Member m 
                JOIN Role r ON m.Role_id = r.Role_id 
                WHERE m.email = '$email' AND m.is_active = 1";
        
        $result = query($sql);
        
        if ($result && $result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (self::verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['member_id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role_id'] = $user['Role_id'];
                $_SESSION['role_name'] = $user['Role_name'];
                $_SESSION['logged_in'] = true;
                
                return array('success' => true, 'message' => 'Login successful');
            }
        }
        
        return array('success' => false, 'message' => 'Invalid email or password');
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Get current user
     */
    public static function getUser() {
        if (self::isLoggedIn()) {
            return array(
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'role_id' => $_SESSION['role_id'],
                'role_name' => $_SESSION['role_name']
            );
        }
        return null;
    }
    
    /**
     * Get user role
     */
    public static function getUserRole() {
        return isset($_SESSION['role_name']) ? $_SESSION['role_name'] : null;
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        session_unset();
        session_destroy();
    }
}
?>
