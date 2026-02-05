CREATE TABLE Role (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(100) NOT NULL
);

CREATE TABLE Permission (
    permission_id INT AUTO_INCREMENT PRIMARY KEY,
    permission_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE role_permission (
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES Role(role_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES Permission(permission_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Room (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    total_seats INT NOT NULL
);


CREATE TABLE Seat (
    seat_id INT AUTO_INCREMENT PRIMARY KEY,
    seat_number INT NOT NULL,
    is_available BOOLEAN NOT NULL DEFAULT TRUE,
    room_id INT NOT NULL,
    FOREIGN KEY (room_id) REFERENCES Room(room_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Member (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    join_date DATE NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    exit_date DATE NULL,
    role_id INT NOT NULL,

    FOREIGN KEY (role_id) REFERENCES Role(role_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);


CREATE TABLE Deposit (
    deposit_id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    member_id INT NOT NULL,
    FOREIGN KEY (member_id) REFERENCES Member(member_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE MessCycle (
    cycle_id INT AUTO_INCREMENT PRIMARY KEY,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_expense DECIMAL(10,2) NOT NULL,
    calculated_rate DECIMAL(10,2) NOT NULL,
    closing_balance DECIMAL(10,2) NOT NULL,

    CHECK (start_date < end_date)
);


CREATE TABLE Expense_Category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);


CREATE TABLE Expense (
    expense_id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    cycle_id INT NOT NULL,

    FOREIGN KEY (category_id) REFERENCES Expense_Category(category_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    FOREIGN KEY (cycle_id) REFERENCES MessCycle(cycle_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Meal (
    meal_id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    meal_count INT NOT NULL,
    member_id INT NULL,
    cycle_id INT NOT NULL,

    FOREIGN KEY (member_id) REFERENCES Member(member_id)
        ON DELETE SET NULL ON UPDATE CASCADE,

    FOREIGN KEY (cycle_id) REFERENCES MessCycle(cycle_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE Seat_Assignment (
    assign_id INT AUTO_INCREMENT PRIMARY KEY,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    member_id INT NOT NULL,
    seat_id INT NOT NULL,

    FOREIGN KEY (member_id) REFERENCES Member(member_id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    FOREIGN KEY (seat_id) REFERENCES Seat(seat_id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CHECK (start_date <= end_date)
);


CREATE TABLE Bill (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    total_meal_charge DECIMAL(10,2) NOT NULL,
    closing_balance DECIMAL(10,2) NOT NULL,
    is_settled BOOLEAN NOT NULL DEFAULT FALSE,
    date DATE NOT NULL,
    meal_rate DECIMAL(6,2) NOT NULL,
    member_id INT NOT NULL,
    cycle_id INT NOT NULL,

    FOREIGN KEY (member_id) REFERENCES Member(member_id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    FOREIGN KEY (cycle_id) REFERENCES MessCycle(cycle_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);
