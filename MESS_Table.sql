CREATE TABLE Role (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO Role (role_name) VALUES
('Manager'),
('Assistant Manager'),
('Member');

CREATE TABLE Expense (
    expense_id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    utility DECIMAL(10,2),
    food DECIMAL(10,2),
    market DECIMAL(10,2),
    amount DECIMAL(12,2),
    description TEXT
);

INSERT INTO Expense (date, utility, food, market, amount, description) VALUES
('2025-01-05', 1200, 3500, 900, 5600, 'January utilities + food'),
('2025-01-10', 900, 2000, 500, 3400, 'Second week expenses');

CREATE TABLE Deposit (
    deposit_id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    amount DECIMAL(12,2) NOT NULL
);

INSERT INTO Deposit (date, amount) VALUES
('2025-01-02', 2000),
('2025-01-03', 2500);

CREATE TABLE Member (
    member_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(200) NOT NULL,
    phone VARCHAR(20),
    join_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,

    role_id INT,
    expense_id INT,
    deposit_id INT,

    FOREIGN KEY (role_id) REFERENCES Role(role_id),
    FOREIGN KEY (expense_id) REFERENCES Expense(expense_id),
    FOREIGN KEY (deposit_id) REFERENCES Deposit(deposit_id)
);

INSERT INTO Member (name, email, password, phone, join_date, role_id, expense_id, deposit_id)
VALUES
('Rahim Uddin', 'rahim@gmail.com', 'pass123', '017xxxxxxxx', '2025-01-01', 1, 1, 1),
('Karim Ahmed', 'karim@gmail.com', 'pass123', '018xxxxxxxx', '2025-01-02', 2, 2, 2),
('Jamal Hossain', 'jamal@gmail.com', 'pass123', '019xxxxxxxx', '2025-01-05', 3, NULL, NULL);

CREATE TABLE Meal (
    meal_id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    meal_count INT NOT NULL,
    member_id INT,

    FOREIGN KEY (member_id) REFERENCES Member(member_id)
);

INSERT INTO Meal (date, meal_count, member_id) VALUES
('2025-01-05', 3, 1),
('2025-01-05', 2, 2),
('2025-01-05', 2, 3);

CREATE TABLE Seat (
    seat_id INT PRIMARY KEY AUTO_INCREMENT,
    seat_number INT NOT NULL,
    is_available BOOLEAN DEFAULT TRUE
);

INSERT INTO Seat (seat_number, is_available) VALUES
(101, TRUE),
(102, TRUE),
(103, TRUE);

CREATE TABLE Room (
    room_id INT PRIMARY KEY AUTO_INCREMENT,
    room_number INT NOT NULL,
    total_seats INT NOT NULL,
    seat_id INT,

    FOREIGN KEY (seat_id) REFERENCES Seat(seat_id)
);

INSERT INTO Room (room_number, total_seats, seat_id) VALUES
(1, 3, 1),
(2, 3, 2);

CREATE TABLE Assign (
    assign_id INT PRIMARY KEY AUTO_INCREMENT,
    member_id INT,
    start_date DATE NOT NULL,
    end_date DATE,

    FOREIGN KEY (member_id) REFERENCES Member(member_id)
);

INSERT INTO Assign (member_id, start_date) VALUES
(1, '2025-01-01'),
(2, '2025-01-02'),
(3, '2025-01-03');

CREATE TABLE Room_Assign (
    room_id INT,
    assign_id INT,
    PRIMARY KEY (room_id, assign_id),

    FOREIGN KEY (room_id) REFERENCES Room(room_id),
    FOREIGN KEY (assign_id) REFERENCES Assign(assign_id)
);

INSERT INTO Room_Assign (room_id, assign_id) VALUES
(1, 1),
(1, 2),
(2, 3);