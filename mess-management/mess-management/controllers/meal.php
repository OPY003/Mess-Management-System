<?php
require_once __DIR__ . '/../config/db.php';

class MealController {
    
    /**
     * Get all meals
     */
    public static function getAllMeals() {
        $sql = "SELECT m.*, COALESCE(mb.name, 'Not Assigned') as member_name FROM Meal m 
                LEFT JOIN Member mb ON m.member_id = mb.member_id 
                ORDER BY m.date DESC";
        return query($sql);
    }
    
    /**
     * Get meals by cycle
     */
    public static function getMealsByCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        $sql = "SELECT m.*, COALESCE(mb.name, 'Not Assigned') as member_name FROM Meal m 
                LEFT JOIN Member mb ON m.member_id = mb.member_id 
                WHERE m.Cycle_id = $cycle_id 
                ORDER BY m.date DESC";
        return query($sql);
    }
    
    /**
     * Get meals by member
     */
    public static function getMealsByMember($member_id) {
        $member_id = (int)$member_id;
        $sql = "SELECT m.* FROM Meal m WHERE m.member_id = $member_id ORDER BY m.date DESC";
        return query($sql);
    }
    
    /**
     * Get meal by ID
     */
    public static function getMealById($id) {
        $id = (int)$id;
        $sql = "SELECT m.* FROM Meal m WHERE m.meal_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Add meal
     */
    public static function addMeal($data) {
        $date = escape($data['date']);
        $meal_count = (int)$data['meal_count'];
        $member_id = isset($data['member_id']) && $data['member_id'] ? (int)$data['member_id'] : null;
        $cycle_id = (int)$data['cycle_id'];
        
        $member_part = $member_id ? $member_id : "NULL";
        
        $sql = "INSERT INTO Meal (date, meal_count, member_id, Cycle_id) 
                VALUES ('$date', $meal_count, $member_part, $cycle_id)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Meal added successfully');
        }
        
        return array('success' => false, 'message' => 'Error adding meal');
    }
    
    /**
     * Update meal
     */
    public static function updateMeal($id, $data) {
        $id = (int)$id;
        $date = escape($data['date']);
        $meal_count = (int)$data['meal_count'];
        $member_id = isset($data['member_id']) && $data['member_id'] ? (int)$data['member_id'] : null;
        
        $member_part = $member_id ? $member_id : "NULL";
        
        $sql = "UPDATE Meal SET date = '$date', meal_count = $meal_count, member_id = $member_part 
                WHERE meal_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Meal updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating meal');
    }
    
    /**
     * Delete meal
     */
    public static function deleteMeal($id) {
        $id = (int)$id;
        $sql = "DELETE FROM Meal WHERE meal_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Meal deleted successfully');
        }
        
        return array('success' => false, 'message' => 'Error deleting meal');
    }
    
    /**
     * Get total meals for cycle
     */
    public static function getTotalMealsByCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        $result = query("SELECT SUM(meal_count) as total FROM Meal WHERE Cycle_id = $cycle_id");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
    
    /**
     * Get today's meals count
     */
    public static function getTodaysMealsCount() {
        $today = date('Y-m-d');
        $result = query("SELECT COUNT(*) as count FROM Meal WHERE date = '$today'");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
}
?>
