<?php
require_once __DIR__ . '/../config/db.php';

class RoleController {
    
    /**
     * Get all roles
     */
    public static function getAllRoles() {
        $sql = "SELECT * FROM Role";
        return query($sql);
    }
    
    /**
     * Get role by ID
     */
    public static function getRoleById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM Role WHERE Role_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Get role permissions
     */
    public static function getRolePermissions($role_id) {
        $role_id = (int)$role_id;
        $sql = "SELECT p.* FROM Permission p 
                JOIN role_permission rp ON p.Permission_id = rp.Permission_id 
                WHERE rp.Role_id = $role_id";
        return query($sql);
    }
    
    /**
     * Assign permission to role
     */
    public static function assignPermission($role_id, $permission_id) {
        $role_id = (int)$role_id;
        $permission_id = (int)$permission_id;
        
        // Check if already assigned
        $check = query("SELECT * FROM role_permission WHERE Role_id = $role_id AND Permission_id = $permission_id");
        if ($check->num_rows > 0) {
            return array('success' => false, 'message' => 'Permission already assigned');
        }
        
        $sql = "INSERT INTO role_permission (Role_id, Permission_id) VALUES ($role_id, $permission_id)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Permission assigned successfully');
        }
        
        return array('success' => false, 'message' => 'Error assigning permission');
    }
    
    /**
     * Remove permission from role
     */
    public static function removePermission($role_id, $permission_id) {
        $role_id = (int)$role_id;
        $permission_id = (int)$permission_id;
        
        $sql = "DELETE FROM role_permission WHERE Role_id = $role_id AND Permission_id = $permission_id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Permission removed successfully');
        }
        
        return array('success' => false, 'message' => 'Error removing permission');
    }
}
?>
