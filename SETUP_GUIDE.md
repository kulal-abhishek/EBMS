# Employee Management & Billing System — PHP + SQLite Setup Guide (XAMPP)

---

## PROJECT FOLDER STRUCTURE

```
htdocs/
└── embs/
    ├── index.php          ← Main app (all HTML/CSS/JS)
    ├── db/
    │   ├── init.php       ← SQLite connection + table creation
    │   └── embs.db        ← Auto-created on first run (do NOT create manually)
    └── api/
        ├── auth.php       ← Login / logout
        ├── employees.php  ← Employee CRUD
        ├── machines.php   ← Machine CRUD
        ├── daily_entries.php ← Daily entry save/read
        ├── customers.php  ← Customer CRUD
        └── reports.php    ← Profit/Loss, Monthly Summary, Search
```

---

## STEP-BY-STEP SETUP

---

### STEP 1 — Install XAMPP

1. Download XAMPP from: https://www.apachefriends.org
2. Install it (default path: `C:\xampp` on Windows).
3. Open the **XAMPP Control Panel**.
4. Start **Apache** by clicking the Start button next to it.
   - You do NOT need MySQL — this project uses SQLite instead.

---

### STEP 2 — Enable PHP SQLite Extension

1. In XAMPP Control Panel, click **Config** next to Apache → open **php.ini**.
2. Search for `extension=pdo_sqlite` (use Ctrl+F).
3. If the line has a semicolon at the start, remove it:
   - Change: `;extension=pdo_sqlite`
   - To:     `extension=pdo_sqlite`
4. Also check for `extension=sqlite3` and uncomment it the same way.
5. Save the file.
6. **Restart Apache** in the XAMPP Control Panel.

---

### STEP 3 — Copy Project Files

1. Open your file explorer and go to: `C:\xampp\htdocs\`
2. Create a new folder named `embs`
3. Copy all project files into it, keeping the folder structure exactly as shown above:
   ```
   C:\xampp\htdocs\embs\index.php
   C:\xampp\htdocs\embs\db\init.php
   C:\xampp\htdocs\embs\api\auth.php
   C:\xampp\htdocs\embs\api\employees.php
   C:\xampp\htdocs\embs\api\machines.php
   C:\xampp\htdocs\embs\api\daily_entries.php
   C:\xampp\htdocs\embs\api\customers.php
   C:\xampp\htdocs\embs\api\reports.php
   ```
   **Do NOT create the `db/embs.db` file — it is created automatically.**

---

### STEP 4 — Set Folder Permissions (Windows)

1. Right-click the `C:\xampp\htdocs\embs\db\` folder.
2. Go to **Properties → Security → Edit**.
3. Make sure the user `Everyone` (or `IUSR`) has **Write** permission.
   - This allows PHP to create the `embs.db` file automatically.

On Linux/Mac (if using XAMPP for Linux):
```bash
chmod 775 /opt/lampp/htdocs/embs/db/
```

---

### STEP 5 — Run the Application

1. Open your browser.
2. Go to: **http://localhost/embs/**
3. The database (`embs.db`) is created automatically on first load.
4. The login screen will appear.

---

### STEP 6 — Login

**Admin login:**
- Username: `admin`
- Password: `admin123`

**Employee login:**
- First add employees via Admin → Settings.
- Then use the Employee tab on the login screen, select the employee name, and enter their password.

---

### STEP 7 — First Use (Add Employees & Machines)

1. Login as Admin.
2. Go to **Settings** from the sidebar or dashboard.
3. Under **Manage Employees**: enter name, default wage, password → click **Add Employee**.
4. Under **Manage Machines**: enter machine number, description → click **Add Machine**.
5. Now go to **Daily Entry** and start recording attendance.

---

## IMPORTANT NOTES

| Topic | Details |
|-------|---------|
| Database file | Auto-created at `db/embs.db` on first visit |
| Admin credentials | Username: `admin` / Password: `admin123` (hardcoded in `api/auth.php` — change if needed) |
| Sessions | PHP sessions are used for login state. They reset when the browser is closed. |
| Backup | The Backup button exports all data as a JSON file — keep this for manual backups |
| No MySQL needed | This project uses SQLite only — no database setup in phpMyAdmin required |
| Port conflict | If port 80 is in use, change Apache port in XAMPP config (e.g. to 8080), then access via `http://localhost:8080/embs/` |

---

## CHANGING ADMIN PASSWORD

Open `api/auth.php` and find this line:

```php
if ($user === 'admin' && $pwd === 'admin123') {
```

Change `admin123` to your desired password and save the file.

---

## TROUBLESHOOTING

**Blank page or 500 error:**
- Check that Apache is running in XAMPP.
- Open `C:\xampp\apache\logs\error.log` to see the exact PHP error.

**"could not find driver" error:**
- The PDO SQLite extension is not enabled. Repeat Step 2.

**Database not created / permission denied:**
- The `db/` folder needs write permission. Repeat Step 4.

**Login not working:**
- Make sure PHP sessions work. Ensure `session_start()` is not blocked (no output before the PHP session call).
- Clear browser cookies and try again.

**Changes not saving:**
- Check browser console (F12) for network errors on the API calls.
- All API files are in the `api/` folder — make sure all 6 files are present.
