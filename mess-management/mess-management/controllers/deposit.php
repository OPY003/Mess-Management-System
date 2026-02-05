<?php
require_once __DIR__ . '/../config/db.php';

class DepositController {
    
    /**
     * Get all deposits
     */
    public static function getAllDeposits() {
        $sql = "SELECT d.*, m.name FROM Deposit d 
                JOIN Member m ON d.member_id = m.member_id 
                ORDER BY d.date DESC";
        return query($sql);
    }
    
    /**
     * Get deposits by member
     */
    public static function getDepositsByMember($member_id) {
        $member_id = (int)$member_id;
        $sql = "SELECT d.* FROM Deposit d 
                WHERE d.member_id = $member_id 
                ORDER BY d.date DESC";
        return query($sql);
    }
    
    /**
     * Get deposit by ID
     */
    public static function getDepositById($id) {
        $id = (int)$id;
        $sql = "SELECT d.*, m.name FROM Deposit d 
                JOIN Member m ON d.member_id = m.member_id 
                WHERE d.deposit_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Add deposit
     */
    public static function addDeposit($data) {
        $date = escape($data['date']);
        $amount = (float)$data['amount'];
        $payment_method = escape($data['payment_method']);
        $member_id = (int)$data['member_id'];
        
        $sql = "INSERT INTO Deposit (date, amount, payment_method, member_id) 
                VALUES ('$date', $amount, '$payment_method', $member_id)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Deposit added successfully');
        }
        
        return array('success' => false, 'message' => 'Error adding deposit');
    }
    
    /**
     * Update deposit
     */
    public static function updateDeposit($id, $data) {
        $id = (int)$id;
        $date = escape($data['date']);
        $amount = (float)$data['amount'];
        $payment_method = escape($data['payment_method']);
        
        $sql = "UPDATE Deposit SET date = '$date', amount = $amount, payment_method = '$payment_method' 
                WHERE deposit_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Deposit updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating deposit');
    }
    
    /**
     * Delete deposit
     */
    public static function deleteDeposit($id) {
        $id = (int)$id;
        $sql = "DELETE FROM Deposit WHERE deposit_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Deposit deleted successfully');
        }
        
        return array('success' => false, 'message' => 'Error deleting deposit');
    }
    
    /**
     * Get total deposits for member
     */
    public static function getTotalDepositsByMember($member_id) {
        $member_id = (int)$member_id;
        $result = query("SELECT SUM(amount) as total FROM Deposit WHERE member_id = $member_id");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
}
?>
