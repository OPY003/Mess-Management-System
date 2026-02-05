# Quick Reference Guide

## 🚀 Start Using the System (Right Now)

### 1. Prerequisites Check
- [ ] XAMPP installed and running (Apache + MySQL)
- [ ] Mass2.0.sql file available
- [ ] All project files extracted to `C:\xampp\htdocs\mess-management\`

### 2. Database Setup (2 minutes)
```
1. Open http://localhost/phpmyadmin
2. Click "New" database
3. Type: mess_management
4. Click Create
5. Select database → Import tab
6. Choose Mass2.0.sql → Go
```

### 3. Initialize Data (1 minute)
```
1. Visit http://localhost/mess-management/init_db.php
2. Wait for completion message
3. Done!
```

### 4. First Login
```
URL: http://localhost/mess-management/
Email: manager@mess.com
Password: password123
```

---

## 📋 Keyboard Shortcuts

| Action | Keys |
|--------|------|
| Toggle Sidebar | Click ☰ button |
| Search Table | Ctrl+F (browser) |
| Add New Record | Click "Add" button or + icon |
| Close Modal | Press Esc |
| Submit Form | Ctrl+Enter |
| Logout | Click dropdown → Logout |

---

## 🎯 Common Tasks

### Add a New Member
```
1. Go to Members page
2. Click "Add Member" button
3. Fill form (name, email, phone, role)
4. Click "Save"
```

### Log a Meal
```
1. Go to Meals page
2. Click "Add Meal"
3. Select member, date, count
4. Click "Save"
```

### Record an Expense
```
1. Go to Expenses page
2. Click "Add Expense"
3. Select category, enter amount
4. Click "Save"
```

### Generate Bills
```
1. Go to Bills page
2. Click "Generate Bills"
3. Select cycle
4. Click "Generate"
```

### Assign a Seat
```
1. Go to Seat Assignments
2. Click "Assign Seat"
3. Select member, seat, dates
4. Click "Assign"
```

---

## 📊 Dashboard Cards Explained

### Manager Dashboard
| Card | Shows | From |
|------|-------|------|
| Active Members | Count of active members | Member table (WHERE exit_date IS NULL) |
| Total Members | Lifetime members | COUNT of all members |
| Today's Meals | Meals logged today | Meal table (WHERE date = TODAY) |
| Pending Bills | Unsettled bills | Bill table (WHERE is_settled = 0) |
| Available Seats | Empty seats | Seat table (WHERE is_available = 1) |

### Member Dashboard
| Card | Shows | From |
|------|-------|------|
| Today's Meals | Personal meals today | Meal table filtered by member + today |
| Total Deposits | Account credit | SUM of Deposit table |
| Pending Bill | Outstanding amount | Latest unsettled Bill for member |
| Balance | Current balance | (Deposits - Meal Charges) |

---

## 🔑 User Roles & Access

### Manager
```
Can: Create, Read, Update, Delete everything
Cannot: None (full access)
Pages: All manager/* pages
```

### Assistant Manager
```
Can: 
  - Add meals & expenses
  - View bills, cycles, assignments
Cannot: 
  - Delete/Edit bills
  - Close cycles
  - Create members
Pages: Limited assistant_manager/* pages
```

### Member
```
Can: 
  - View own meals
  - View own bills
  - View own deposits
  - View own seat
  - Edit profile
Cannot: 
  - Access other members' data
  - Modify anything except profile
Pages: member/* pages only
```

---

## 🐞 Quick Troubleshooting

### Site Won't Load
```
✓ Check: http://localhost/mess-management/
✓ Apache running? (XAMPP Control Panel)
✓ Files in right folder? (C:\xampp\htdocs\mess-management\)
```

### Login Fails
```
✓ Did you run init_db.php? (setup creates users)
✓ Email is correct? (manager@mess.com)
✓ Password is correct? (password123)
✓ Check phpMyAdmin → Member table
```

### Dashboard is Blank
```
✓ Check: Browser console (F12) for errors
✓ Check: XAMPP error logs
✓ Try: Refresh page (Ctrl+R)
✓ Try: Clear browser cache (Ctrl+Shift+Delete)
```

### CSS/JS Not Loading (Plain Site)
```
✓ Check: Browser Network tab (F12)
✓ Check: File paths in HTML
✓ Check: Assets folder structure correct
✓ Try: Hard refresh (Ctrl+Shift+R)
```

---

## 💾 Database Tables

```
Role              - User roles (Manager, Assistant, Member)
Member            - User accounts
Room              - Hostel rooms
Seat              - Individual seats in rooms
SeatAssignment    - Member seat allocations
Cycle             - Billing periods
Meal              - Meal records
Expense           - Expense entries
Bill              - Generated bills
Deposit           - Payment deposits
```

---

## 📁 File Organization Quick Map

```
config/
  ├─ db.php (Database connection)
  ├─ auth.php (Login/authentication)
  └─ middleware.php (Permission control)

controllers/
  ├─ member.php (User management)
  ├─ meal.php (Meal tracking)
  ├─ expense.php (Expense tracking)
  ├─ bill.php (Billing)
  ├─ cycle.php (Billing periods)
  ├─ deposit.php (Payments)
  ├─ seat.php (Seat management)
  ├─ room.php (Room management)
  ├─ seat_assign.php (Assignments)
  └─ role.php (Role management)

views/
  ├─ manager/ (Full access dashboards)
  ├─ assistant_manager/ (Limited access)
  ├─ member/ (Personal data only)
  └─ forbidden.php (Permission error)

assets/
  ├─ css/ (3 style files)
  └─ js/ (3 functionality files)
```

---

## 🔐 Remember

- **Never share passwords** - Even in demo system
- **Always backup database** before major changes
- **Test forms** before going live
- **Check user permissions** after role assignment
- **Save work** frequently (data loss is possible)

---

## 📞 Quick Help

### I need to...

**Add Another Manager**
→ Go to Members → Add Member → Select "Manager" role

**Reset Member Password**
→ Delete member and recreate with new password

**View All Expenses This Month**
→ Go to Expenses → Table shows all expenses

**Check How Much a Member Owes**
→ Go to Bills → Search member name → Check balance

**Add a New Room**
→ Go to Rooms → Click "Add Room" → Enter room number & capacity

**See Which Seats Are Empty**
→ Go to Seats → Check "is_available" column (1 = empty, 0 = occupied)

**End a Member's Seat Assignment**
→ Go to Seat Assignments → Click assignment → Edit end_date → Save

**Create a New Billing Cycle**
→ Go to Cycles → Click "Create New Cycle" → Set dates → Create

---

## 🎓 Learning Path

### New Users
1. Login as Manager
2. Explore Dashboard (2 min)
3. Visit Members page, add one member (3 min)
4. Visit Meals page, log some meals (2 min)
5. Visit Expenses page, add an expense (2 min)
6. Visit Seats page, explore room/seat structure (2 min)
7. Visit Bills page, generate bills (3 min)
8. Logout and login as Member (2 min)
9. Explore Member dashboard and my_* pages (5 min)

**Total Learning Time**: ~20 minutes

### Power Users
- Study API.md for all available methods
- Read README.md for architecture overview
- Examine controller files for business logic
- Customize CSS files for branding
- Extend with additional features

---

## ✅ Verification Checklist

After first login, verify:

- [ ] Dashboard loads with 4-5 stat cards
- [ ] Sidebar menu shows all items
- [ ] Can click "Add" buttons in different pages
- [ ] Modals pop up and can be closed
- [ ] Tables show data (or "no data" message)
- [ ] Search boxes work in tables
- [ ] Can logout successfully
- [ ] Login page appears after logout

---

## 🚀 Next Steps

1. **Explore Each Module**
   - Spend 5 min on each page
   - Understand what data each stores
   - Try adding sample data

2. **Test Different Roles**
   - Try as Manager (full access)
   - Try as Assistant (limited access)
   - Try as Member (view only)

3. **Check Database**
   - Open phpMyAdmin
   - Look at Member table
   - Look at Meal table
   - Verify your added data exists

4. **Customize** (Optional)
   - Change colors in assets/css/style.css
   - Add your organization name
   - Adjust form fields as needed

5. **Deploy** (When Ready)
   - Follow INSTALLATION.md
   - Update database credentials
   - Move to web hosting
   - Enable HTTPS

---

## 📊 Data Flow Examples

### How Bills Are Generated
```
Cycle Created (e.g., Jan 1 - Jan 31)
    ↓
Meals Logged (Members eat each day)
    ↓
Expenses Recorded (Food, utilities, etc.)
    ↓
Bill Generation Triggered
    ↓
System Calculates:
    - Meal Rate = Total Expenses / Total Meals
    - Member Charge = Member's Meals × Meal Rate
    - Balance = Previous Balance + Charge - Deposits
    ↓
Bill Records Created (one per member per cycle)
    ↓
Manager Views Bills → Marks as Settled
    ↓
Cycle Status Updates
```

### How Seat Assignment Works
```
Room Created (e.g., Room 101, Capacity 4)
    ↓
Seats Created (Seat 1, 2, 3, 4 in Room 101)
    ↓
Member Joins
    ↓
Manager Assigns Seat (e.g., Member A → Room 101, Seat 1)
    ↓
Start Date & End Date Set
    ↓
Member Views "My Seat" (sees assignment details)
    ↓
Assignment End Date Reached
    ↓
Manager Updates End Date or Creates New Assignment
```

---

## 💡 Pro Tips

1. **Bulk Operations**
   - Add multiple members at once using separate forms
   - Log meals for multiple members on same day
   - Generate bills once per cycle (saves time)

2. **Data Integrity**
   - Always set correct cycle before logging meals
   - Don't delete active members, deactivate instead
   - Verify deposits before marking bills settled

3. **Performance**
   - Use search feature in large tables
   - Archive old cycles regularly
   - Keep member count under 500 for best performance

4. **Organization**
   - Name rooms clearly (e.g., "Block A - Floor 1")
   - Use consistent date formats
   - Keep seat numbering logical

---

## 📱 Responsive Design

Works great on:
- ✅ Desktop (1200px+)
- ✅ Tablet (768px - 1199px)
- ✅ Mobile (< 768px)

On mobile:
- Sidebar collapses
- Tables scroll horizontally
- Forms stack vertically
- Touch-friendly buttons

---

**More Help?** See README.md, INSTALLATION.md, or API.md

---

*Last Updated: 2024*  
*Version: 1.0 Production Ready*
