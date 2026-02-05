# Mess Management System

A complete web-based management system for hostel/mess operations with role-based access control, built with PHP, MySQL, HTML5, CSS3, and vanilla JavaScript.

## Features

### 🎯 Core Modules
- **Member Management**: CRUD operations for members with role-based access
- **Meal Management**: Track daily meal counts per member and cycle
- **Expense Management**: Record and categorize mess expenses
- **Billing System**: Automatic bill generation with meal rate calculation
- **Deposit Management**: Track member deposits and payments
- **Seat Management**: Manage seat assignments across rooms
- **Room Management**: Create and maintain room information
- **Cycle Management**: Manage billing cycles for accurate accounting

### 👥 Role-Based Access Control
- **Manager**: Full access to all features
- **Assistant Manager**: Limited management access (add meals/expenses, view bills)
- **Member**: View own data only (meals, bills, deposits, seat assignment, profile)

### 🔐 Security Features
- Password hashing using PHP's password_hash() with BCRYPT
- Session-based authentication
- Role-based access middleware
- Input sanitization and validation
- SQL injection prevention

### 🎨 User Interface
- Responsive design with mobile-first approach
- Modern dashboard with analytics cards
- Intuitive navigation with sidebar menu
- Modal forms for add/edit operations
- Data tables with search and filtering
- Toast notifications for user feedback

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server**: Apache (XAMPP)
- **Authentication**: Session-based with password hashing

## 📋 Prerequisites

- XAMPP (or any PHP 7.4+ with Apache and MySQL)
- Web browser with JavaScript enabled
- Basic knowledge of PHP and MySQL

## 🚀 Installation & Setup

### Step 1: Prepare the Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `mess_management`
3. Import the SQL schema from `Mass2.0.sql`

### Step 2: Clone/Download Project
1. Extract files to `C:\xampp\htdocs\mess-management\`
2. Ensure folder structure matches:
   ```
   mess-management/
   ├── config/
   │   ├── db.php
   │   ├── auth.php
   │   └── middleware.php
   ├── controllers/
   │   ├── member.php
   │   ├── role.php
   │   ├── expense.php
   │   ├── meal.php
   │   ├── cycle.php
   │   ├── bill.php
   │   ├── deposit.php
   │   ├── seat.php
   │   ├── room.php
   │   └── seat_assign.php
   ├── views/
   │   ├── manager/
   │   ├── assistant_manager/
   │   ├── member/
   │   ├── forbidden.php
   │   └── logout.php
   ├── assets/
   │   ├── css/
   │   │   ├── style.css
   │   │   ├── layout.css
   │   │   └── dashboard.css
   │   └── js/
   │       ├── main.js
   │       ├── form_validation.js
   │       └── dashboard.js
   ├── index.php
   ├── init_db.php
   └── logout.php
   ```

### Step 3: Configure Database Connection
Update `config/db.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mess_management');
```

### Step 4: Initialize Demo Data
1. Start XAMPP (Apache & MySQL)
2. Visit: `http://localhost/mess-management/init_db.php`
3. Wait for initialization to complete

### Step 5: Login
Visit: `http://localhost/mess-management/`

## 📝 Demo Credentials

After initialization, use these credentials to login:

| Role | Email | Password |
|------|-------|----------|
| Manager | manager@mess.com | password123 |
| Assistant Manager | assistant@mess.com | password123 |
| Member | member@mess.com | password123 |

## 📁 Project Structure

### Config Files
- **db.php**: Database connection and query helpers
- **auth.php**: Authentication and password hashing
- **middleware.php**: Role-based access control

### Controllers
- **member.php**: Member CRUD and statistics
- **role.php**: Role management
- **expense.php**: Expense tracking
- **meal.php**: Meal management
- **cycle.php**: Billing cycle management
- **bill.php**: Bill generation and settlement
- **deposit.php**: Deposit tracking
- **seat.php**: Seat availability
- **room.php**: Room information
- **seat_assign.php**: Seat assignments

### Views
- **index.php**: Login page
- **manager/**: Full-featured dashboard and management pages
- **assistant_manager/**: Limited management dashboard
- **member/**: Member personal dashboard and data views
- **logout.php**: Session termination
- **forbidden.php**: 403 error page

### Assets
- **css/**: Responsive stylesheets
- **js/**: Form validation, UI interactions, dashboard utilities

## 🎮 Usage Guide

### For Manager
1. **Dashboard**: View key metrics (members, meals, bills, seats)
2. **Members**: Add, edit, deactivate members with role assignment
3. **Meals**: Log and manage meal counts
4. **Expenses**: Record mess expenses by category
5. **Bills**: Generate and manage billing cycles
6. **Deposits**: Record and track member deposits
7. **Seats**: Manage room seats and availability
8. **Rooms**: Create and maintain room records
9. **Assignments**: Assign seats to members

### For Assistant Manager
- Similar to Manager but with read-only access to:
  - Bills (view only)
  - Seat Assignments (view only)
  - Cycles (view only)
- Can add Meals and Expenses
- Cannot delete or modify sensitive data

### For Member
- **Dashboard**: View today's meals, pending bills, total deposits
- **My Meals**: View personal meal history
- **My Bills**: Track personal bills and balances
- **My Deposits**: View deposit history
- **My Seat**: View current seat assignment
- **Profile**: Edit personal information

## 🔧 API Endpoints (Controllers)

### Member Controller
```php
MemberController::getAllMembers()
MemberController::getMemberById($id)
MemberController::createMember($data)
MemberController::updateMember($id, $data)
MemberController::deleteMember($id)
MemberController::deactivateMember($id)
```

### Meal Controller
```php
MealController::getAllMeals()
MealController::getMealsByMember($memberId)
MealController::getMealsByCycle($cycleId)
MealController::addMeal($data)
MealController::updateMeal($id, $data)
MealController::deleteMeal($id)
```

### Bill Controller
```php
BillController::getAllBills()
BillController::getBillsByMember($memberId)
BillController::getBillsByCycle($cycleId)
BillController::generateBills($cycleId)
BillController::markSettled($billId)
```

And more... (See respective controller files for full documentation)

## 🐛 Troubleshooting

### Issue: "Database connection failed"
**Solution**: Check DB_HOST, DB_USER, DB_PASS, DB_NAME in config/db.php

### Issue: "Page not found" after login
**Solution**: Verify all view files exist in correct directories

### Issue: "Session not working"
**Solution**: Ensure session_start() is called in config/auth.php

### Issue: "Forms not submitting"
**Solution**: Check browser console for JS errors, verify form IDs match validation functions

## 📊 Database Schema

The system uses the following main tables:
- **Role**: User roles and permissions
- **Member**: User accounts and profiles
- **Room**: Hostel rooms
- **Seat**: Individual seats in rooms
- **SeatAssignment**: Member seat allocations
- **Cycle**: Billing periods
- **Meal**: Meal records
- **Expense**: Expense entries
- **Bill**: Generated bills
- **Deposit**: Payment deposits

## 🔒 Security Notes

1. **Password Storage**: All passwords are hashed using PHP's password_hash()
2. **Session Management**: Sessions are used for authentication state
3. **Input Validation**: All user inputs are escaped to prevent SQL injection
4. **Access Control**: Middleware enforces role-based access restrictions
5. **HTTPS**: Recommended for production deployments

## 📝 Future Enhancements

- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] Report generation (PDF)
- [ ] Data export (CSV, Excel)
- [ ] User profile pictures
- [ ] Advanced analytics
- [ ] Mobile app
- [ ] Two-factor authentication

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review error messages in the browser console
3. Check PHP error logs in XAMPP

## 📄 License

This project is provided as-is for educational purposes.

## 👨‍💻 Development Notes

### Code Style
- PSR-4 Autoloading (namespaces optional)
- Class-based controllers with static methods
- Procedural database layer for simplicity
- CSS Grid and Flexbox for layout
- Vanilla JavaScript (no external dependencies)

### Best Practices
- Use prepared statements for new code
- Validate all user inputs on both client and server
- Use meaningful variable names
- Comment complex logic
- Test across different browsers

### Performance Tips
- Index frequently queried columns
- Cache cycle calculations
- Use pagination for large datasets
- Minimize CSS and JS in production

---

**Version**: 1.0.0  
**Last Updated**: 2024  
**Status**: Production Ready
