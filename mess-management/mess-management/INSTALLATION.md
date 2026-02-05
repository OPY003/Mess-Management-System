# Installation & Setup Guide

## Quick Start (5 minutes)

### 1. Database Setup
```sql
-- Open phpMyAdmin at http://localhost/phpmyadmin
-- Create database
CREATE DATABASE mess_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Then import Mass2.0.sql file through phpMyAdmin UI
```

### 2. Project Placement
- Extract all files to: `C:\xampp\htdocs\mess-management\`

### 3. Configure Database
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // XAMPP default
define('DB_PASS', '');             // XAMPP default - empty
define('DB_NAME', 'mess_management');
```

### 4. Initialize Data
1. Start XAMPP (Apache + MySQL)
2. Open browser: `http://localhost/mess-management/init_db.php`
3. Wait for "Database initialization completed successfully!" message

### 5. Access Application
- Open: `http://localhost/mess-management/`
- Login with demo credentials

---

## Detailed Setup Instructions

### XAMPP Installation (If needed)

1. Download XAMPP from https://www.apachefriends.org/
2. Install to default location
3. Start Control Panel
4. Click "Start" for Apache and MySQL
5. Open browser: `http://localhost` (you should see XAMPP dashboard)

### Database Import

**Method 1: Using phpMyAdmin (Easiest)**
1. Open http://localhost/phpmyadmin
2. Click "New" → Enter "mess_management" → Click Create
3. Select database → Click Import tab
4. Choose file → Upload Mass2.0.sql
5. Click Go

**Method 2: Using Command Line**
```bash
cd C:\xampp\mysql\bin
mysql -u root -p mess_management < C:\path\to\Mass2.0.sql
```
(Leave password empty when prompted for XAMPP default)

### Verify Installation

Check these points:
- [ ] Database created in phpMyAdmin
- [ ] All tables visible (Member, Role, Meal, etc.)
- [ ] Project files in `C:\xampp\htdocs\mess-management\`
- [ ] Apache and MySQL running in XAMPP Control Panel

### Run Initialization Script

1. Start XAMPP services
2. Visit: http://localhost/mess-management/init_db.php
3. Wait for completion message
4. Verify demo data:
   - Open phpMyAdmin
   - Check Member table has 3 demo users
   - Check Cycle table has current cycle

### First Login

1. Go to: http://localhost/mess-management/
2. Try each demo account:
   - manager@mess.com / password123
   - assistant@mess.com / password123
   - member@mess.com / password123

---

## Troubleshooting

### Error: "Cannot connect to database"
**Cause**: Incorrect credentials or MySQL not running
**Fix**:
1. Check config/db.php credentials
2. Open XAMPP Control Panel → Start MySQL
3. Verify in phpMyAdmin at http://localhost/phpmyadmin

### Error: "Database doesn't exist"
**Cause**: Database not created
**Fix**:
1. Open phpMyAdmin
2. Create new database "mess_management"
3. Import Mass2.0.sql through Import tab

### Error: "Table doesn't exist: member"
**Cause**: SQL import failed
**Fix**:
1. Open phpMyAdmin
2. Drop all tables in database
3. Re-import Mass2.0.sql carefully
4. Watch for import errors

### Error: "No input file specified"
**Cause**: Wrong URL or file path
**Fix**:
- Use: http://localhost/mess-management/
- NOT: http://localhost/mess-management
- Make sure files are in htdocs folder

### Error: "Class not found: MemberController"
**Cause**: Incorrect include path or file not created
**Fix**:
1. Check all controller files exist in /controllers/
2. Verify include paths use correct relative paths
3. Check file names match exactly (case-sensitive)

### Login Page Shows But Login Fails
**Cause**: Demo data not initialized or wrong credentials
**Fix**:
1. Visit init_db.php to create demo users
2. Use exact credentials: manager@mess.com / password123
3. Check Member table in phpMyAdmin

### Dashboard Shows No Data
**Cause**: Queries returning empty results
**Fix**:
1. Check database connection in config/db.php
2. Verify member is logged in with correct role
3. Add test data through forms or manually in phpMyAdmin

### CSS/JS Not Loading (Site Looks Plain)
**Cause**: Incorrect asset paths
**Fix**:
1. Check file structure matches documentation
2. Verify CSS files in assets/css/
3. Verify JS files in assets/js/
4. Check browser console for 404 errors
5. Ensure proper relative paths in HTML

---

## File Permissions (Windows)

Usually not needed on Windows, but if you get permission errors:

1. Right-click mess-management folder
2. Properties → Security → Edit
3. Select your user → Full Control → Apply
4. Click OK

---

## Starting Fresh (Reset Everything)

If you need to start over:

```bash
# 1. Stop XAMPP services
# 2. Delete database through phpMyAdmin or command line
# 3. Re-import Mass2.0.sql
# 4. Run init_db.php again
```

---

## Testing Checklist

- [ ] Login page loads
- [ ] Login with manager@mess.com works
- [ ] Dashboard shows 4 stat cards
- [ ] Can navigate sidebar menu
- [ ] Manager can see Members list
- [ ] Manager can see Meals page
- [ ] Can logout and return to login
- [ ] Member account shows member-specific pages
- [ ] Assistant manager account shows limited features

---

## Performance Notes

### For Development
- Pages load instantly (XAMPP local)
- Database queries are instant
- No minification needed

### For Production
- Enable HTTPS
- Minify CSS/JS files
- Enable query caching in MySQL
- Use connection pooling
- Consider CDN for assets

---

## Next Steps After Installation

1. **Explore Manager Features**: 
   - Add members manually
   - Create expenses
   - Generate bills
   - Create cycles

2. **Test User Flows**:
   - Login as each role
   - Verify page access restrictions
   - Test form submissions

3. **Customize**:
   - Change colors in CSS files
   - Add company logo
   - Modify text/labels
   - Add additional fields

4. **Deploy**:
   - Move to web hosting
   - Update database credentials
   - Configure HTTPS
   - Set up backups

---

## Support Resources

- **XAMPP**: https://www.apachefriends.org/
- **phpMyAdmin Help**: https://www.phpmyadmin.net/
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **PHP Documentation**: https://www.php.net/docs.php

---

## Contact & Issues

If you encounter issues not covered here:
1. Check error logs in XAMPP
2. Verify all files are in correct locations
3. Check MySQL is running
4. Try clearing browser cache
5. Review console errors (F12 in browser)

---

**Setup Time**: ~10 minutes
**Difficulty**: Beginner-Friendly
**Requirements**: XAMPP, Web Browser, Mass2.0.sql file
