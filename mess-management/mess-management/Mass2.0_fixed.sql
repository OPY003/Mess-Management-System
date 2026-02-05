CREATE TABLE Role
(
  Role_id INT NOT NULL AUTO_INCREMENT,
  Role_name VARCHAR(100) NOT NULL,
  PRIMARY KEY (Role_id)
);

CREATE TABLE Room
(
  room_id INT NOT NULL AUTO_INCREMENT,
  room_number VARCHAR(20) NOT NULL,
  total_seats INT NOT NULL,
  PRIMARY KEY (room_id)
);

CREATE TABLE Seat
(
  seat_id INT NOT NULL AUTO_INCREMENT,
  seat_number INT NOT NULL,
  is_available  BOOLEAN NOT NULL,
  room_id INT NOT NULL,
  PRIMARY KEY (seat_id),
  FOREIGN KEY (room_id) REFERENCES Room(room_id)
);

CREATE TABLE Permission
(
  Permission_id INT NOT NULL AUTO_INCREMENT,
  Permission_name VARCHAR(100) NOT NULL,
  PRIMARY KEY (Permission_id),
  UNIQUE (Permission_name)
);

CREATE TABLE MessCycle
(
  Cycle_id INT NOT NULL AUTO_INCREMENT,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_expense_ NUMERIC(10,2) NOT NULL,
  calculated_rate_ NUMERIC(10,2) NOT NULL,
  closing_balance NUMERIC(10,2) NOT NULL,
  PRIMARY KEY (Cycle_id)
);

CREATE TABLE Expense_Category
(
  category_id INT NOT NULL AUTO_INCREMENT,
  category_name_ VARCHAR(100) NOT NULL,
  PRIMARY KEY (category_id)
);

CREATE TABLE role_permission
(
  Role_id INT NOT NULL,
  Permission_id INT NOT NULL,
  PRIMARY KEY (Role_id, Permission_id),
  FOREIGN KEY (Role_id) REFERENCES Role(Role_id),
  FOREIGN KEY (Permission_id) REFERENCES Permission(Permission_id)
);

CREATE TABLE Member
(
  member_id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  join_date DATE NOT NULL,
  is_active  BOOLEAN NOT NULL,
  exit_date DATE NOT NULL,
  Role_id INT NOT NULL,
  PRIMARY KEY (member_id),
  FOREIGN KEY (Role_id) REFERENCES Role(Role_id)
);

CREATE TABLE Expense
(
  expense_id INT NOT NULL AUTO_INCREMENT,
  date DATE NOT NULL,
  amount NUMERIC(10,2) NOT NULL,
  description VARCHAR(255) NOT NULL,
  category_id INT NOT NULL,
  Cycle_id INT NOT NULL,
  PRIMARY KEY (expense_id),
  FOREIGN KEY (category_id) REFERENCES Expense_Category(category_id),
  FOREIGN KEY (Cycle_id) REFERENCES MessCycle(Cycle_id)
);

CREATE TABLE Meal
(
  meal_id INT NOT NULL AUTO_INCREMENT,
  date DATE NOT NULL,
  meal_count INT NOT NULL,
  member_id INT,
  Cycle_id INT NOT NULL,
  PRIMARY KEY (meal_id),
  FOREIGN KEY (member_id) REFERENCES Member(member_id),
  FOREIGN KEY (Cycle_id) REFERENCES MessCycle(Cycle_id)
);

CREATE TABLE Deposit
(
  deposit_id INT NOT NULL AUTO_INCREMENT,
  date DATE NOT NULL,
  amount NUMERIC(10,2) NOT NULL,
  payment_method VARCHAR(50) NOT NULL,
  member_id INT NOT NULL,
  PRIMARY KEY (deposit_id),
  FOREIGN KEY (member_id) REFERENCES Member(member_id)
);

CREATE TABLE Seat_Assignment
(
  assign_id INT NOT NULL AUTO_INCREMENT,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  member_id INT NOT NULL,
  seat_id INT NOT NULL,
  PRIMARY KEY (assign_id),
  FOREIGN KEY (member_id) REFERENCES Member(member_id),
  FOREIGN KEY (seat_id) REFERENCES Seat(seat_id)
);

CREATE TABLE Bill
(
  bill_id INT NOT NULL AUTO_INCREMENT,
  total_meal_charge_ NUMERIC(10,2) NOT NULL,
  Closing_balance NUMERIC(10,2) NOT NULL,
  is_settled_ BOOLEAN NOT NULL,
  date DATE NOT NULL,
  meal_rate NUMERIC(6,2) NOT NULL,
  member_id INT NOT NULL,
  Cycle_id INT NOT NULL,
  PRIMARY KEY (bill_id),
  FOREIGN KEY (member_id) REFERENCES Member(member_id),
  FOREIGN KEY (Cycle_id) REFERENCES MessCycle(Cycle_id)
);

