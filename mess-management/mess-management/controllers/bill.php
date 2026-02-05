<?php
require_once __DIR__ . '/../config/db.php';

class BillController {
    
    /**
     * Get all bills
     */
    public static function getAllBills() {
        $sql = "SELECT b.*, m.name FROM Bill b 
                JOIN Member m ON b.member_id = m.member_id 
                ORDER BY b.date DESC";
        return query($sql);
    }
    
    /**
     * Get bills by cycle
     */
    public static function getBillsByCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        $sql = "SELECT b.*, m.name FROM Bill b 
                JOIN Member m ON b.member_id = m.member_id 
                WHERE b.Cycle_id = $cycle_id 
                ORDER BY b.date DESC";
        return query($sql);
    }
    
    /**
     * Get bills by member
     */
    public static function getBillsByMember($member_id) {
        $member_id = (int)$member_id;
        $sql = "SELECT b.*, m.name FROM Bill b 
                JOIN Member m ON b.member_id = m.member_id 
                WHERE b.member_id = $member_id 
                ORDER BY b.date DESC";
        return query($sql);
    }
    
    /**
     * Get bill by ID
     */
    public static function getBillById($id) {
        $id = (int)$id;
        $sql = "SELECT b.*, m.name FROM Bill b 
                JOIN Member m ON b.member_id = m.member_id 
                WHERE b.bill_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Generate bills for cycle
     */
    public static function generateBills($cycle_id) {
        $cycle_id = (int)$cycle_id;
        
        // Get cycle info
        $cycle_result = query("SELECT * FROM MessCycle WHERE Cycle_id = $cycle_id");
        if (!$cycle_result) {
            return array('success' => false, 'message' => 'Error fetching cycle');
        }
        $cycle = $cycle_result->fetch_assoc();
        if (!$cycle) {
            return array('success' => false, 'message' => 'Cycle not found');
        }
        
        $rate = $cycle['calculated_rate_'];
        $today = date('Y-m-d');
        
        // Get all active members
        $members = query("SELECT member_id FROM Member WHERE is_active = 1");
        if (!$members) {
            return array('success' => false, 'message' => 'Error fetching members');
        }
        
        $count = 0;
        while ($member = $members->fetch_assoc()) {
            $member_id = $member['member_id'];
            
            // Check if bill already exists
            $existing = query("SELECT * FROM Bill WHERE member_id = $member_id AND Cycle_id = $cycle_id");
            if ($existing->num_rows > 0) {
                continue;
            }
            
            // Calculate meal count for member in cycle
            $meal_result = query("SELECT SUM(meal_count) as total FROM Meal WHERE member_id = $member_id AND Cycle_id = $cycle_id");
            $meal_count = 0;
            if ($meal_result) {
                $meal_row = $meal_result->fetch_assoc();
                $meal_count = $meal_row['total'] ? $meal_row['total'] : 0;
            }
            
            $charge = $meal_count * $rate;
            
            // Get deposits for member
            $deposits = query("SELECT SUM(amount) as total FROM Deposit WHERE member_id = $member_id");
            $balance = -$charge;
            if ($deposits) {
                $deposit_row = $deposits->fetch_assoc();
                $balance = $deposit_row['total'] ? $deposit_row['total'] - $charge : -$charge;
            }
            
            // Insert bill
            $sql = "INSERT INTO Bill (total_meal_charge_, Closing_balance, is_settled_, date, meal_rate, member_id, Cycle_id) 
                    VALUES ($charge, $balance, 0, '$today', $rate, $member_id, $cycle_id)";
            
            if (query($sql)) {
                $count++;
            }
        }
        
        return array('success' => true, 'message' => "Bills generated for $count members");
    }
    
    /**
     * Mark bill as settled
     */
    public static function markSettled($bill_id) {
        $bill_id = (int)$bill_id;
        $sql = "UPDATE Bill SET is_settled_ = 1 WHERE bill_id = $bill_id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Bill marked as settled');
        }
        
        return array('success' => false, 'message' => 'Error marking bill as settled');
    }
    
    /**
     * Get pending bills count
     */
    public static function getPendingBillsCount() {
        $result = query("SELECT COUNT(*) as count FROM Bill WHERE is_settled_ = 0");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}
?>
