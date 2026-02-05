<?php
require_once __DIR__ . '/../config/db.php';

class ExpenseController {
    
    /**
     * Get all expenses
     */
    public static function getAllExpenses() {
        $sql = "SELECT e.*, c.category_name_, mc.Cycle_id FROM Expense e 
                JOIN Expense_Category c ON e.category_id = c.category_id 
                JOIN MessCycle mc ON e.Cycle_id = mc.Cycle_id 
                ORDER BY e.date DESC";
        return query($sql);
    }
    
    /**
     * Get expenses by cycle
     */
    public static function getExpensesByCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        $sql = "SELECT e.*, c.category_name_ FROM Expense e 
                JOIN Expense_Category c ON e.category_id = c.category_id 
                WHERE e.Cycle_id = $cycle_id 
                ORDER BY e.date DESC";
        return query($sql);
    }
    
    /**
     * Get expense by ID
     */
    public static function getExpenseById($id) {
        $id = (int)$id;
        $sql = "SELECT e.*, c.category_name_ FROM Expense e 
                JOIN Expense_Category c ON e.category_id = c.category_id 
                WHERE e.expense_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Create new expense
     */
    public static function createExpense($data) {
        $date = escape($data['date']);
        $amount = (float)$data['amount'];
        $description = escape($data['description']);
        $category_id = (int)$data['category_id'];
        $cycle_id = (int)$data['cycle_id'];
        
        $sql = "INSERT INTO Expense (date, amount, description, category_id, Cycle_id) 
                VALUES ('$date', $amount, '$description', $category_id, $cycle_id)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Expense created successfully');
        }
        
        return array('success' => false, 'message' => 'Error creating expense');
    }
    
    /**
     * Update expense
     */
    public static function updateExpense($id, $data) {
        $id = (int)$id;
        $date = escape($data['date']);
        $amount = (float)$data['amount'];
        $description = escape($data['description']);
        $category_id = (int)$data['category_id'];
        
        $sql = "UPDATE Expense SET date = '$date', amount = $amount, description = '$description', 
                category_id = $category_id WHERE expense_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Expense updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating expense');
    }
    
    /**
     * Delete expense
     */
    public static function deleteExpense($id) {
        $id = (int)$id;
        $sql = "DELETE FROM Expense WHERE expense_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Expense deleted successfully');
        }
        
        return array('success' => false, 'message' => 'Error deleting expense');
    }
    
    /**
     * Get total expenses for cycle
     */
    public static function getTotalExpensesByCycle($cycle_id) {
        $cycle_id = (int)$cycle_id;
        $result = query("SELECT SUM(amount) as total FROM Expense WHERE Cycle_id = $cycle_id");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
    
    /**
     * Get expense categories
     */
    public static function getCategories() {
        $sql = "SELECT * FROM Expense_Category";
        return query($sql);
    }
}
?>
