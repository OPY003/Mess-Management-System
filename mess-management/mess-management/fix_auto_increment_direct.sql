-- Direct SQL Fix for AUTO_INCREMENT
-- Run this in phpMyAdmin SQL tab to fix all tables immediately

-- Fix Meal table
ALTER TABLE Meal MODIFY meal_id INT NOT NULL AUTO_INCREMENT;

-- Fix Expense table
ALTER TABLE Expense MODIFY expense_id INT NOT NULL AUTO_INCREMENT;

-- Fix Deposit table
ALTER TABLE Deposit MODIFY deposit_id INT NOT NULL AUTO_INCREMENT;

-- Fix Bill table
ALTER TABLE Bill MODIFY bill_id INT NOT NULL AUTO_INCREMENT;

-- Fix Room table
ALTER TABLE Room MODIFY room_id INT NOT NULL AUTO_INCREMENT;

-- Fix Seat table
ALTER TABLE Seat MODIFY seat_id INT NOT NULL AUTO_INCREMENT;

-- Fix Seat_Assignment table
ALTER TABLE Seat_Assignment MODIFY assign_id INT NOT NULL AUTO_INCREMENT;

-- Fix Member table
ALTER TABLE Member MODIFY member_id INT NOT NULL AUTO_INCREMENT;

-- Fix MessCycle table
ALTER TABLE MessCycle MODIFY Cycle_id INT NOT NULL AUTO_INCREMENT;

-- Fix Expense_Category table
ALTER TABLE Expense_Category MODIFY category_id INT NOT NULL AUTO_INCREMENT;

-- Fix Role table
ALTER TABLE Role MODIFY Role_id INT NOT NULL AUTO_INCREMENT;

-- Fix Permission table
ALTER TABLE Permission MODIFY Permission_id INT NOT NULL AUTO_INCREMENT;

-- Now set AUTO_INCREMENT to the correct starting value based on existing data
SET @max_meal = (SELECT IFNULL(MAX(meal_id), 0) FROM Meal);
SET @sql_meal = CONCAT('ALTER TABLE Meal AUTO_INCREMENT = ', @max_meal + 1);
PREPARE stmt FROM @sql_meal;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_expense = (SELECT IFNULL(MAX(expense_id), 0) FROM Expense);
SET @sql_expense = CONCAT('ALTER TABLE Expense AUTO_INCREMENT = ', @max_expense + 1);
PREPARE stmt FROM @sql_expense;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_deposit = (SELECT IFNULL(MAX(deposit_id), 0) FROM Deposit);
SET @sql_deposit = CONCAT('ALTER TABLE Deposit AUTO_INCREMENT = ', @max_deposit + 1);
PREPARE stmt FROM @sql_deposit;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_bill = (SELECT IFNULL(MAX(bill_id), 0) FROM Bill);
SET @sql_bill = CONCAT('ALTER TABLE Bill AUTO_INCREMENT = ', @max_bill + 1);
PREPARE stmt FROM @sql_bill;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_room = (SELECT IFNULL(MAX(room_id), 0) FROM Room);
SET @sql_room = CONCAT('ALTER TABLE Room AUTO_INCREMENT = ', @max_room + 1);
PREPARE stmt FROM @sql_room;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_seat = (SELECT IFNULL(MAX(seat_id), 0) FROM Seat);
SET @sql_seat = CONCAT('ALTER TABLE Seat AUTO_INCREMENT = ', @max_seat + 1);
PREPARE stmt FROM @sql_seat;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_assign = (SELECT IFNULL(MAX(assign_id), 0) FROM Seat_Assignment);
SET @sql_assign = CONCAT('ALTER TABLE Seat_Assignment AUTO_INCREMENT = ', @max_assign + 1);
PREPARE stmt FROM @sql_assign;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_member = (SELECT IFNULL(MAX(member_id), 0) FROM Member);
SET @sql_member = CONCAT('ALTER TABLE Member AUTO_INCREMENT = ', @max_member + 1);
PREPARE stmt FROM @sql_member;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_cycle = (SELECT IFNULL(MAX(Cycle_id), 0) FROM MessCycle);
SET @sql_cycle = CONCAT('ALTER TABLE MessCycle AUTO_INCREMENT = ', @max_cycle + 1);
PREPARE stmt FROM @sql_cycle;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_category = (SELECT IFNULL(MAX(category_id), 0) FROM Expense_Category);
SET @sql_category = CONCAT('ALTER TABLE Expense_Category AUTO_INCREMENT = ', @max_category + 1);
PREPARE stmt FROM @sql_category;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_role = (SELECT IFNULL(MAX(Role_id), 0) FROM Role);
SET @sql_role = CONCAT('ALTER TABLE Role AUTO_INCREMENT = ', @max_role + 1);
PREPARE stmt FROM @sql_role;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @max_permission = (SELECT IFNULL(MAX(Permission_id), 0) FROM Permission);
SET @sql_permission = CONCAT('ALTER TABLE Permission AUTO_INCREMENT = ', @max_permission + 1);
PREPARE stmt FROM @sql_permission;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

