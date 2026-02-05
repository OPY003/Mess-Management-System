<?php
/**
 * Database Initialization Script
 * Run this once to set up demo data
 */

require_once 'config/db.php';
require_once 'config/auth.php';

echo "Starting database initialization...\n\n";

// 1. Insert Roles
echo "Setting up roles...\n";
$roles = [
    ['name' => 'Manager', 'description' => 'Full access to all features'],
    ['name' => 'Assistant Manager', 'description' => 'Limited management access'],
    ['name' => 'Member', 'description' => 'View own data only']
];

foreach ($roles as $role) {
    query("INSERT IGNORE INTO Role (name, description) VALUES ('" . escape($role['name']) . "', '" . escape($role['description']) . "')");
}
echo "✓ Roles setup complete\n\n";

// 2. Insert Demo Members
echo "Creating demo members...\n";
$members = [
    [
        'name' => 'Manager User',
        'email' => 'manager@mess.com',
        'phone' => '9999999999',
        'role_id' => 1,
        'password' => 'password123'
    ],
    [
        'name' => 'Assistant Manager',
        'email' => 'assistant@mess.com',
        'phone' => '8888888888',
        'role_id' => 2,
        'password' => 'password123'
    ],
    [
        'name' => 'Member User',
        'email' => 'member@mess.com',
        'phone' => '7777777777',
        'role_id' => 3,
        'password' => 'password123'
    ]
];

foreach ($members as $member) {
    $hashedPassword = Auth::hashPassword($member['password']);
    query("INSERT IGNORE INTO Member (name, email, phone, Role_id, password, join_date) 
           VALUES ('" . escape($member['name']) . "', '" . escape($member['email']) . "', 
           '" . escape($member['phone']) . "', " . $member['role_id'] . ", 
           '" . escape($hashedPassword) . "', NOW())");
}
echo "✓ Demo members created\n\n";

// 3. Insert Rooms
echo "Creating rooms...\n";
$rooms = [
    ['room_number' => '101', 'capacity' => 4],
    ['room_number' => '102', 'capacity' => 4],
    ['room_number' => '103', 'capacity' => 2],
    ['room_number' => '104', 'capacity' => 3]
];

foreach ($rooms as $room) {
    query("INSERT IGNORE INTO Room (room_number, capacity) 
           VALUES ('" . escape($room['room_number']) . "', " . $room['capacity'] . ")");
}
echo "✓ Rooms created\n\n";

// 4. Insert Seats
echo "Creating seats...\n";
$seatCounter = 1;
foreach ($rooms as $room) {
    for ($i = 1; $i <= $room['capacity']; $i++) {
        $roomResult = query("SELECT id FROM Room WHERE room_number = '" . escape($room['room_number']) . "'");
        $roomData = $roomResult->fetch_assoc();
        query("INSERT IGNORE INTO Seat (room_id, seat_number, is_available) 
               VALUES (" . $roomData['id'] . ", " . $i . ", 1)");
    }
}
echo "✓ Seats created\n\n";

// 5. Insert Expense Categories
echo "Creating expense categories...\n";
$categories = ['Food', 'Utilities', 'Maintenance', 'Miscellaneous'];
foreach ($categories as $category) {
    query("INSERT IGNORE INTO Expense (category, amount, description, date, manager_id, Cycle_id) 
           VALUES ('" . escape($category) . "', 0, 'Category seed', NOW(), 1, 1)");
}
echo "✓ Categories created\n\n";

// 6. Create Current Cycle
echo "Creating current cycle...\n";
query("INSERT IGNORE INTO Cycle (start_date, end_date, is_closed) 
       VALUES (DATE_SUB(NOW(), INTERVAL 10 DAY), DATE_ADD(NOW(), INTERVAL 20 DAY), 0)");
echo "✓ Current cycle created\n\n";

// 7. Assign Seats to Demo Member
echo "Creating seat assignment...\n";
$memberResult = query("SELECT id FROM Member WHERE email = 'member@mess.com'");
$memberData = $memberResult->fetch_assoc();
$seatResult = query("SELECT id FROM Seat LIMIT 1");
$seatData = $seatResult->fetch_assoc();

query("INSERT IGNORE INTO SeatAssignment (member_id, seat_id, start_date, end_date) 
       VALUES (" . $memberData['id'] . ", " . $seatData['id'] . ", DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_ADD(NOW(), INTERVAL 25 DAY))");
echo "✓ Seat assignment created\n\n";

echo "=================================================================\n";
echo "Database initialization completed successfully!\n";
echo "=================================================================\n\n";
echo "Demo Login Credentials:\n";
echo "  Manager:             manager@mess.com / password123\n";
echo "  Assistant Manager:   assistant@mess.com / password123\n";
echo "  Member:              member@mess.com / password123\n";
echo "\nYou can now login at: http://localhost/mess-management/\n";
?>
