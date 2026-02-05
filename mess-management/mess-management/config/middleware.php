<?php
require_once __DIR__ . '/auth.php';

class Middleware {
    
    /**
     * Check if user is logged in, redirect to login if not
     */
    public static function requireLogin() {
        if (!Auth::isLoggedIn()) {
            header("Location: /index.php");
            exit();
        }
    }
    
    /**
     * Check if user has specific role
     */
    public static function requireRole($roles = array()) {
        self::requireLogin();
        
        $userRole = Auth::getUserRole();
        
        if (!in_array($userRole, $roles)) {
            header("Location: /views/forbidden.php");
            exit();
        }
    }
    
    /**
     * Check if user is Manager
     */
    public static function requireManager() {
        self::requireRole(['Manager']);
    }
    
    /**
     * Check if user is Manager or Assistant Manager
     */
    public static function requireManagerOrAssistant() {
        self::requireRole(['Manager', 'Assistant Manager']);
    }
    
    /**
     * Check if user is Member
     */
    public static function requireMember() {
        self::requireRole(['Member']);
    }
    
    /**
     * Prevent access for specific role
     */
    public static function preventRole($roles = array()) {
        self::requireLogin();
        
        $userRole = Auth::getUserRole();
        
        if (in_array($userRole, $roles)) {
            header("Location: /views/forbidden.php");
            exit();
        }
    }
}
?>
