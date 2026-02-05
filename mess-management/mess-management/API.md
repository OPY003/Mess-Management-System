# API Documentation

## Overview
This document describes all available controller methods for the Mess Management System.

---

## Member Controller (`controllers/member.php`)

### getAllMembers()
Returns all members with their role information.

**Usage:**
```php
$result = MemberController::getAllMembers();
while($row = $result->fetch_assoc()) {
    echo $row['name']; // Output: Member name
}
```

**Returns:** MySQLi Result Object

---

### getMemberById($id)
Get a specific member's details by ID.

**Parameters:**
- `$id` (int): Member ID

**Returns:** Array with keys: id, name, email, phone, Role_id, Role_name, password, join_date, exit_date

**Example:**
```php
$member = MemberController::getMemberById(5);
echo $member['name']; // Output: Member name
```

---

### createMember($data)
Create a new member account.

**Parameters:**
- `$data` (array): 
  - `name` (string): Member name
  - `email` (string): Email address (must be unique)
  - `phone` (string): Phone number
  - `role_id` (int): Role ID (1=Manager, 2=Assistant, 3=Member)
  - `password` (string): Plain password (will be hashed)

**Returns:** Array with `success` (bool) and `message` (string)

**Example:**
```php
$result = MemberController::createMember([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '9999999999',
    'role_id' => 3,
    'password' => 'securepass123'
]);
```

---

### updateMember($id, $data)
Update member information.

**Parameters:**
- `$id` (int): Member ID
- `$data` (array): Fields to update (name, email, phone, role_id)

**Returns:** Array with `success` (bool) and `message` (string)

---

### deleteMember($id)
Permanently delete a member.

**Parameters:**
- `$id` (int): Member ID

**Returns:** Array with `success` (bool) and `message` (string)

---

### deactivateMember($id)
Mark member as inactive (soft delete).

**Parameters:**
- `$id` (int): Member ID

**Returns:** Array with `success` (bool) and `message` (string)

---

### getActiveMembersCount()
Get count of active members.

**Returns:** Integer

**Example:**
```php
$count = MemberController::getActiveMembersCount();
echo "Active members: " . $count;
```

---

### getTotalMembersCount()
Get total member count (including inactive).

**Returns:** Integer

---

## Meal Controller (`controllers/meal.php`)

### getAllMeals()
Get all meal records.

**Returns:** MySQLi Result Object

---

### getMealsByMember($memberId)
Get meals logged for a specific member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** MySQLi Result Object with fields: id, date, member_id, meal_count, Cycle_id

---

### getMealsByCycle($cycleId)
Get all meals in a billing cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** MySQLi Result Object

---

### addMeal($data)
Log a meal for a member.

**Parameters:**
- `$data` (array):
  - `date` (string): YYYY-MM-DD format
  - `member_id` (int): Member ID
  - `meal_count` (int): Number of meals
  - `Cycle_id` (int): Cycle ID

**Returns:** Array with `success` and `message`

---

### updateMeal($id, $data)
Update meal record.

**Parameters:**
- `$id` (int): Meal ID
- `$data` (array): Fields to update

**Returns:** Array with `success` and `message`

---

### deleteMeal($id)
Delete a meal record.

**Parameters:**
- `$id` (int): Meal ID

**Returns:** Array with `success` and `message`

---

### getTotalMealsByCycle($cycleId)
Get total meal count in a cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** Integer

---

### getTodaysMealsCount()
Get meals logged for today.

**Returns:** Integer

---

## Expense Controller (`controllers/expense.php`)

### getAllExpenses()
Get all expenses.

**Returns:** MySQLi Result Object

---

### getExpensesByCycle($cycleId)
Get expenses in a specific cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** MySQLi Result Object

---

### createExpense($data)
Record a new expense.

**Parameters:**
- `$data` (array):
  - `category` (string): Expense category
  - `amount` (float): Amount
  - `description` (string): Details
  - `date` (string): YYYY-MM-DD
  - `manager_id` (int): Manager who logged it
  - `Cycle_id` (int): Cycle ID

**Returns:** Array with `success` and `message`

---

### getTotalExpensesByCycle($cycleId)
Get total expenses in a cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** Float

---

### getCategories()
Get list of expense categories.

**Returns:** MySQLi Result Object

---

## Cycle Controller (`controllers/cycle.php`)

### getCurrentCycle()
Get the active billing cycle.

**Returns:** Array with cycle data or null

**Example:**
```php
$cycle = CycleController::getCurrentCycle();
echo $cycle['start_date']; // Output: 2024-01-01
```

---

### getAllCycles()
Get all cycles (active and closed).

**Returns:** MySQLi Result Object

---

### getCycleById($id)
Get a specific cycle.

**Parameters:**
- `$id` (int): Cycle ID

**Returns:** Array with cycle data

---

### createCycle($data)
Create a new billing cycle.

**Parameters:**
- `$data` (array):
  - `start_date` (string): YYYY-MM-DD
  - `end_date` (string): YYYY-MM-DD

**Returns:** Array with `success` and `message`

---

### calculateRate($cycleId)
Calculate meal rate for a cycle.

Formula: Total Expenses / Total Meals

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** Float (meal rate)

---

### closeCycle($cycleId)
Close a billing cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** Array with `success` and `message`

---

## Bill Controller (`controllers/bill.php`)

### getAllBills()
Get all bills.

**Returns:** MySQLi Result Object

---

### getBillsByMember($memberId)
Get bills for a specific member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** MySQLi Result Object

---

### getBillsByCycle($cycleId)
Get all bills in a cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** MySQLi Result Object

---

### generateBills($cycleId)
Auto-generate bills for all members in a cycle.

**Parameters:**
- `$cycleId` (int): Cycle ID

**Returns:** Array with `success` and `message`

**Logic:**
1. Gets all meals for each member
2. Multiplies meals × meal_rate
3. Gets member's deposits
4. Calculates closing balance
5. Creates Bill records

---

### markSettled($billId)
Mark a bill as paid/settled.

**Parameters:**
- `$billId` (int): Bill ID

**Returns:** Array with `success` and `message`

---

### getPendingBillsCount()
Get count of unsettled bills.

**Returns:** Integer

---

## Deposit Controller (`controllers/deposit.php`)

### getAllDeposits()
Get all deposits.

**Returns:** MySQLi Result Object

---

### getDepositsByMember($memberId)
Get deposits by a specific member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** MySQLi Result Object

---

### getTotalDepositsByMember($memberId)
Get sum of all deposits by a member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** Float

---

### addDeposit($data)
Record a new deposit/payment.

**Parameters:**
- `$data` (array):
  - `member_id` (int): Member ID
  - `amount` (float): Amount
  - `date` (string): YYYY-MM-DD
  - `payment_method` (string): Cash/Bank/Check

**Returns:** Array with `success` and `message`

---

### updateDeposit($id, $data)
Update deposit record.

**Parameters:**
- `$id` (int): Deposit ID
- `$data` (array): Fields to update

**Returns:** Array with `success` and `message`

---

## Seat Controller (`controllers/seat.php`)

### getAllSeats()
Get all seats.

**Returns:** MySQLi Result Object

---

### getSeatsByRoom($roomId)
Get seats in a specific room.

**Parameters:**
- `$roomId` (int): Room ID

**Returns:** MySQLi Result Object

---

### getAvailableSeats()
Get all available (unoccupied) seats.

**Returns:** MySQLi Result Object

---

### getAvailableSeatsCount()
Get count of available seats.

**Returns:** Integer

---

### toggleAvailability($seatId)
Toggle seat availability.

**Parameters:**
- `$seatId` (int): Seat ID

**Returns:** Array with `success` and `message`

---

## Room Controller (`controllers/room.php`)

### getAllRooms()
Get all rooms.

**Returns:** MySQLi Result Object

---

### createRoom($data)
Add a new room.

**Parameters:**
- `$data` (array):
  - `room_number` (string): Room number
  - `capacity` (int): Number of seats

**Returns:** Array with `success` and `message`

---

### updateRoom($id, $data)
Update room information.

**Parameters:**
- `$id` (int): Room ID
- `$data` (array): Fields to update

**Returns:** Array with `success` and `message`

---

## Seat Assignment Controller (`controllers/seat_assign.php`)

### getCurrentAssignmentByMember($memberId)
Get current seat assignment for a member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** Array with assignment data or null

---

### getAssignmentsByMember($memberId)
Get all assignments (current and past) for a member.

**Parameters:**
- `$memberId` (int): Member ID

**Returns:** MySQLi Result Object

---

### getAllAssignments()
Get all seat assignments.

**Returns:** MySQLi Result Object

---

### assignSeat($data)
Assign a seat to a member.

**Parameters:**
- `$data` (array):
  - `member_id` (int): Member ID
  - `seat_id` (int): Seat ID
  - `start_date` (string): YYYY-MM-DD
  - `end_date` (string): YYYY-MM-DD

**Returns:** Array with `success` and `message`

---

### endAssignment($assignmentId)
End a seat assignment.

**Parameters:**
- `$assignmentId` (int): Assignment ID

**Returns:** Array with `success` and `message`

---

## Role Controller (`controllers/role.php`)

### getAllRoles()
Get all roles.

**Returns:** MySQLi Result Object

---

### getRoleById($id)
Get role details.

**Parameters:**
- `$id` (int): Role ID

**Returns:** Array with role data

---

### getRolePermissions($roleId)
Get permissions for a role.

**Parameters:**
- `$roleId` (int): Role ID

**Returns:** MySQLi Result Object

---

## Authentication Methods (`config/auth.php`)

### Auth::login($email, $password)
Authenticate user.

**Parameters:**
- `$email` (string): User email
- `$password` (string): User password (plain text)

**Returns:** Boolean

**Example:**
```php
if (Auth::login('manager@mess.com', 'password123')) {
    // Login successful
    $user = Auth::getUser();
}
```

---

### Auth::logout()
Terminate user session.

**Returns:** void

---

### Auth::isLoggedIn()
Check if user is authenticated.

**Returns:** Boolean

---

### Auth::getUser()
Get current logged-in user data.

**Returns:** Array with user info or null

---

### Auth::hashPassword($password)
Hash a password securely.

**Parameters:**
- `$password` (string): Plain password

**Returns:** String (hashed password)

---

### Auth::getUserRole()
Get role of current user.

**Returns:** String (role name) or null

---

## Database Helper Functions (`config/db.php`)

### query($sql)
Execute raw SQL query.

**Parameters:**
- `$sql` (string): SQL query

**Returns:** MySQLi Result Object

**Example:**
```php
$result = query("SELECT * FROM Member WHERE id = 5");
$row = $result->fetch_assoc();
```

---

### escape($string)
Sanitize string for SQL (prevents injection).

**Parameters:**
- `$string` (string): String to escape

**Returns:** String (escaped)

---

### prepare($sql)
Create prepared statement.

**Parameters:**
- `$sql` (string): SQL with ? placeholders

**Returns:** MySQLi Prepared Statement

---

## Middleware Functions (`config/middleware.php`)

### Middleware::requireLogin()
Redirect to login if not authenticated.

**Example:**
```php
Middleware::requireLogin();
// Code below only executes if user is logged in
```

---

### Middleware::requireRole($roles)
Redirect to forbidden page if user role not allowed.

**Parameters:**
- `$roles` (array): Allowed role IDs or names

**Example:**
```php
Middleware::requireRole(['Manager']);
// Only managers can access code below
```

---

### Middleware::requireManagerOrAssistant()
Check if user is Manager or Assistant Manager.

---

### Middleware::requireMember()
Check if user is regular Member.

---

## Error Handling

All methods return consistent response format:

```php
[
    'success' => true/false,
    'message' => 'Human readable message',
    'data' => [...] // Optional additional data
]
```

---

## Example Usage

### Complete Flow: Add Member and Assign Seat

```php
<?php
require_once 'config/db.php';
require_once 'controllers/member.php';
require_once 'controllers/seat.php';
require_once 'controllers/seat_assign.php';

// 1. Create member
$memberResult = MemberController::createMember([
    'name' => 'Alice Cooper',
    'email' => 'alice@example.com',
    'phone' => '9876543210',
    'role_id' => 3,
    'password' => 'securepass'
]);

if (!$memberResult['success']) {
    die('Failed to create member: ' . $memberResult['message']);
}

// 2. Get member ID
$members = MemberController::getAllMembers();
$memberId = null;
while ($row = $members->fetch_assoc()) {
    if ($row['email'] === 'alice@example.com') {
        $memberId = $row['id'];
        break;
    }
}

// 3. Get available seat
$availableSeats = SeatController::getAvailableSeats();
$seatId = $availableSeats->fetch_assoc()['id'];

// 4. Assign seat
$assignResult = SeatAssignmentController::assignSeat([
    'member_id' => $memberId,
    'seat_id' => $seatId,
    'start_date' => date('Y-m-d'),
    'end_date' => date('Y-m-d', strtotime('+1 year'))
]);

if ($assignResult['success']) {
    echo "Member added and seat assigned successfully!";
}
?>
```

---

## Notes

- All date parameters should be in `YYYY-MM-DD` format
- All amounts are in the default currency (₹ Rupees)
- Member IDs, Room IDs, Cycle IDs are auto-incremented
- Passwords are never returned by any function
- All queries are run as the database user defined in config/db.php

