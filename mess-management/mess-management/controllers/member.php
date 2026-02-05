<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

class MemberController {
    
    /**
     * Get all members
     */
    public static function getAllMembers() {
        $sql = "SELECT m.*, r.Role_name FROM Member m 
                JOIN Role r ON m.Role_id = r.Role_id 
                ORDER BY m.member_id DESC";
        return query($sql);
    }
    
    /**
     * Get member by ID
     */
    public static function getMemberById($id) {
        $id = (int)$id;
        $sql = "SELECT m.*, r.Role_name FROM Member m 
                JOIN Role r ON m.Role_id = r.Role_id 
                WHERE m.member_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Create new member
     */
    public static function createMember($data) {
        $name = escape($data['name']);
        $email = escape($data['email']);
        $phone = escape($data['phone']);
        $role_id = (int)$data['role_id'];
        $password = Auth::hashPassword($data['password']);
        $join_date = escape($data['join_date']);
        
        // Check if email already exists
        $check = query("SELECT member_id FROM Member WHERE email = '$email'");
        if ($check->num_rows > 0) {
            return array('success' => false, 'message' => 'Email already exists');
        }
        
        $sql = "INSERT INTO Member (name, email, password, phone, join_date, is_active, Role_id, exit_date) 
                VALUES ('$name', '$email', '$password', '$phone', '$join_date', 1, $role_id, '0000-00-00')";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Member created successfully');
        }
        
        return array('success' => false, 'message' => 'Error creating member');
    }
    
    /**
     * Update member
     */
    public static function updateMember($id, $data) {
        $id = (int)$id;
        $name = escape($data['name']);
        $email = escape($data['email']);
        $phone = escape($data['phone']);
        $role_id = (int)$data['role_id'];
        
        $sql = "UPDATE Member SET name = '$name', email = '$email', phone = '$phone', Role_id = $role_id 
                WHERE member_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Member updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating member');
    }
    
    /**
     * Delete member
     */
    public static function deleteMember($id) {
        $id = (int)$id;
        
        // First delete related records
        query("DELETE FROM Seat_Assignment WHERE member_id = $id");
        query("DELETE FROM Deposit WHERE member_id = $id");
        query("DELETE FROM Bill WHERE member_id = $id");
        query("DELETE FROM Meal WHERE member_id = $id");
        
        $sql = "DELETE FROM Member WHERE member_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Member deleted successfully');
        }
        
        return array('success' => false, 'message' => 'Error deleting member');
    }
    
    /**
     * Activate member
     */
    public static function activateMember($id) {
        $id = (int)$id;
        
        $sql = "UPDATE Member SET is_active = 1 WHERE member_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Member activated successfully');
        }
        
        return array('success' => false, 'message' => 'Error activating member');
    }
    
    /**
     * Deactivate member
     */
    public static function deactivateMember($id) {
        $id = (int)$id;
        $exit_date = date('Y-m-d');
        
        $sql = "UPDATE Member SET is_active = 0, exit_date = '$exit_date' WHERE member_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Member deactivated successfully');
        }
        
        return array('success' => false, 'message' => 'Error deactivating member');
    }
    
    /**
     * Get active members count
     */
    public static function getActiveMembersCount() {
        $result = query("SELECT COUNT(*) as count FROM Member WHERE is_active = 1");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
    
    /**
     * Get total members count
     */
    public static function getTotalMembersCount() {
        $result = query("SELECT COUNT(*) as count FROM Member");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}
?>
