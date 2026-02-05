<?php
/**
 * Fix AUTO_INCREMENT for all tables
 * This script will set AUTO_INCREMENT to the correct value based on existing data
 * Run this once to fix the primary key auto-increment issue
 * 
 * Access via browser: http://localhost/mess-management/fix_auto_increment.php
 */

require_once 'config/db.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fix AUTO_INCREMENT</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        pre { background: white; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Fixing AUTO_INCREMENT for all tables...</h1>
    <pre>
<?php
echo "Fixing AUTO_INCREMENT for all tables...\n\n";

// List of tables and their primary key columns
$tables = [
    'Role' => 'Role_id',
    'Room' => 'room_id',
    'Seat' => 'seat_id',
    'Permission' => 'Permission_id',
    'MessCycle' => 'Cycle_id',
    'Expense_Category' => 'category_id',
    'Member' => 'member_id',
    'Expense' => 'expense_id',
    'Meal' => 'meal_id',
    'Deposit' => 'deposit_id',
    'Seat_Assignment' => 'assign_id',
    'Bill' => 'bill_id'
];

global $conn;

foreach ($tables as $table => $primaryKey) {
    // Get the current maximum ID
    $result = query("SELECT MAX($primaryKey) as max_id FROM $table");
    
    if ($result) {
        $row = $result->fetch_assoc();
        $maxId = $row['max_id'] ? (int)$row['max_id'] : 0;
        $nextId = $maxId + 1;
        
        // Set AUTO_INCREMENT
        $sql = "ALTER TABLE $table MODIFY $primaryKey INT NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=$nextId";
        
        if (query($sql)) {
            echo "<span class='success'>✓ Fixed $table: AUTO_INCREMENT set to $nextId (max existing ID: $maxId)</span>\n";
        } else {
            echo "<span class='error'>✗ Error fixing $table: " . $conn->error . "</span>\n";
        }
    } else {
        echo "<span class='error'>✗ Error querying $table: " . $conn->error . "</span>\n";
    }
}

echo "\n=================================================================\n";
echo "<span class='success'>AUTO_INCREMENT fix completed!</span>\n";
echo "=================================================================\n";
echo "\n<span class='info'>All tables now have AUTO_INCREMENT properly configured.</span>\n";
echo "<span class='info'>You can now add new records without duplicate key errors.</span>\n";
?>
    </pre>
    <p><a href="index.php">← Back to Login</a></p>
</body>
</html>

