<?php
require_once __DIR__ . '/../config/db.php';

class CycleController {
    
    /**
     * Get all cycles
     */
    public static function getAllCycles() {
        $sql = "SELECT * FROM MessCycle ORDER BY start_date DESC";
        return query($sql);
    }
    
    /**
     * Get current cycle
     */
    public static function getCurrentCycle() {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM MessCycle WHERE start_date <= '$today' AND end_date >= '$today' LIMIT 1";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Get cycle by ID
     */
    public static function getCycleById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM MessCycle WHERE Cycle_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Create new cycle
     */
    public static function createCycle($data) {
        $start_date = escape($data['start_date']);
        $end_date = escape($data['end_date']);
        $total_expense = (float)$data['total_expense'];
        
        $sql = "INSERT INTO MessCycle (start_date, end_date, total_expense_, calculated_rate_, closing_balance) 
                VALUES ('$start_date', '$end_date', $total_expense, 0, 0)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Cycle created successfully');
        }
        
        return array('success' => false, 'message' => 'Error creating cycle');
    }
    
    /**
     * Calculate meal rate for cycle
     */
    public static function calculateRate($cycle_id) {
        $cycle_id = (int)$cycle_id;
        
        // Get total meals and expenses
        $cycle = self::getCycleById($cycle_id);
        if (!$cycle) {
            return array('success' => false, 'message' => 'Cycle not found');
        }
        
        $meals_result = query("SELECT SUM(meal_count) as total FROM Meal WHERE Cycle_id = $cycle_id");
        $total_meals = 1;
        if ($meals_result) {
            $meals_row = $meals_result->fetch_assoc();
            $total_meals = $meals_row['total'] ? $meals_row['total'] : 1;
        }
        
        $rate = $cycle['total_expense_'] / $total_meals;
        
        // Update calculated rate
        $sql = "UPDATE MessCycle SET calculated_rate_ = $rate WHERE Cycle_id = $cycle_id";
        query($sql);
        
        return array('success' => true, 'message' => 'Rate calculated successfully', 'rate' => $rate);
    }
    
    /**
     * Close cycle
     */
    public static function closeCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        
        $sql = "UPDATE MessCycle SET closing_balance = total_expense_ WHERE Cycle_id = $cycle_id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Cycle closed successfully');
        }
        
        return array('success' => false, 'message' => 'Error closing cycle');
    }
    
    /**
     * Update cycle
     */
    public static function updateCycle($id, $data) {
        $id = (int)$id;
        $start_date = escape($data['start_date']);
        $end_date = escape($data['end_date']);
        $total_expense = (float)$data['total_expense'];
        
        $sql = "UPDATE MessCycle SET start_date = '$start_date', end_date = '$end_date', 
                total_expense_ = $total_expense WHERE Cycle_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Cycle updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating cycle');
    }
}
?>
