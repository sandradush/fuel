# SPFuel Run Setup - TODO

## Status: ✅ In Progress

**Approved Plan Steps:**

### 1. Navigate and Start XAMPP (Apache + MySQL)
```
cd ../xampp
xampp-control.exe
```
- Start Apache and MySQL services via GUI.
- Verify: http://localhost (XAMPP dashboard), http://localhost/phpmyadmin.

### 2. Setup Database
- In phpMyAdmin: Create DB `spfuel` if missing.
- Import `Db/spfuel.sql`.
- Or CLI: `mysql -u root -p "" spfuel < ../spfuel/Db/spfuel.sql`

### 3. Access Project
- Browser: http://localhost/spfuel/index.html
- Test login: Manager/Supervisor/User (per spHundler.php handlers).

### 4. Verify & Test
```
# From spfuel dir:
php -l *.php manager/**/*.php supervisor/**/*.php user/**/*.php
```
- Check TODO.md fixes (spClass.php, spHundler.php).
- End-to-end: Login → add client → report.

### 5. [attempt_completion]

**Progress Tracking:** [x] TODO.md created. XAMPP start attempted (cmd syntax fixed below). PHP path issue noted. Next: Run adjusted XAMPP command.
