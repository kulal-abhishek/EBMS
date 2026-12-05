<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management and Billing System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ========== GLOBAL STYLES (unchanged) ========== */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', Roboto, sans-serif; }
        body { background: linear-gradient(145deg, #0f172a 0%, #1e293b 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { width: 100%; max-width: 1600px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 32px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); overflow: hidden; display: flex; min-height: 800px; transition: all 0.3s ease; }
        .sidebar { width: 280px; background: linear-gradient(195deg, #1e293b 0%, #0f172a 100%); color: #f1f5f9; padding: 28px 0; display: flex; flex-direction: column; box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        .sidebar-header { padding: 0 24px 28px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 24px; }
        .sidebar-header h2 { display: flex; align-items: center; gap: 12px; font-size: 1.5rem; font-weight: 600; letter-spacing: -0.5px; }
        .sidebar-header i { font-size: 2rem; background: linear-gradient(135deg, #38bdf8, #818cf8); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-menu { list-style: none; flex-grow: 1; }
        .sidebar-menu li { margin-bottom: 6px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 14px; padding: 14px 24px; color: #cbd5e1; text-decoration: none; font-weight: 500; transition: all 0.25s ease; border-left: 4px solid transparent; border-radius: 0 20px 20px 0; margin-right: 12px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.08); border-left-color: #38bdf8; color: #ffffff; transform: translateX(4px); }
        .sidebar-menu i { width: 24px; font-size: 1.3rem; color: #94a3b8; }
        .sidebar-menu a:hover i, .sidebar-menu a.active i { color: #38bdf8; }
        .sidebar-footer { padding: 24px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: auto; }
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: auto; background: #f8fafc; }
        .login-container { padding: 60px 40px; text-align: center; animation: fadeSlideUp 0.8s ease; width: 100%; max-width: 500px; margin: 0 auto; }
        .logo { font-size: 4.5rem; background: linear-gradient(135deg, #3b82f6, #8b5cf6); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 24px; animation: pulse 2.5s infinite; }
        .login-form { background: white; padding: 40px; border-radius: 32px; box-shadow: 0 20px 35px -8px rgba(0,0,0,0.2); }
        .login-tabs { display: flex; gap: 10px; margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .login-tab { flex: 1; padding: 12px; cursor: pointer; font-weight: 600; border-radius: 40px; transition: 0.2s; background: #f1f5f9; }
        .login-tab.active { background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: rgba(255,255,255,0); }
        .login-form h2 { margin-bottom: 32px; color: #0f172a; font-size: 1.8rem; font-weight: 700; letter-spacing: -0.5px; }
        .form-group { margin-bottom: 24px; text-align: left; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; color: #334155; font-size: 0.95rem; }
        .form-group input, .form-group select { width: 100%; padding: 14px 18px; border: 2px solid #e2e8f0; border-radius: 16px; font-size: 1rem; transition: all 0.2s; background: #f8fafc; }
        .form-group input:focus, .form-group select:focus { border-color: #3b82f6; outline: none; background: white; box-shadow: 0 0 0 4px rgba(59,130,246,0.1); }
        .btn { padding: 14px 28px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; border: none; border-radius: 40px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.25s; box-shadow: 0 8px 18px rgba(59,130,246,0.3); display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(59,130,246,0.4); }
        .btn-secondary { background: linear-gradient(135deg, #475569, #334155); box-shadow: 0 8px 18px rgba(0,0,0,0.15); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 8px 18px rgba(16,185,129,0.3); }
        .btn-danger { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 8px 18px rgba(239,68,68,0.3); }
        .error-message { color: #ef4444; margin: 16px 0; font-weight: 500; background: #fee2e2; padding: 12px; border-radius: 40px; }
        .dashboard { display: none; flex-direction: column; flex: 1; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; padding: 28px 32px; background: white; border-bottom: 1px solid #e2e8f0; flex-wrap: wrap; gap: 20px; }
        .dashboard-header h1 { font-size: 1.8rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 15px; }
        .date-selector { margin: 30px 32px 20px; display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .date-selector label { font-weight: 600; color: #334155; }
        .date-selector input { padding: 12px 18px; border: 2px solid #e2e8f0; border-radius: 30px; font-size: 1rem; transition: 0.2s; }
        .date-selector input:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .dashboard-content { padding: 0 32px 32px; flex: 1; overflow-y: auto; }
        .storage-status { background: #dbeafe; padding: 16px 24px; border-radius: 40px; margin: 20px 0 30px; color: #1e40af; font-weight: 500; display: inline-block; box-shadow: 0 4px 6px -2px rgba(0,0,0,0.05); }
        .modules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px; margin-bottom: 40px; }
        .module-box { background: white; padding: 32px 24px; border-radius: 30px; text-align: center; cursor: pointer; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); box-shadow: 0 8px 20px -6px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.5); backdrop-filter: blur(4px); }
        .module-box:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 25px 30px -12px #3b82f6; border-color: #3b82f6; }
        .module-icon { font-size: 3.2rem; margin-bottom: 20px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .module-box h3 { font-size: 1.5rem; margin-bottom: 12px; color: #0f172a; }
        .module-box p { color: #64748b; font-size: 0.95rem; }
        .employee-dashboard { display: none; flex-direction: column; flex: 1; padding: 28px 32px; animation: fadeIn 0.5s ease; }
        .employee-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; padding-bottom: 18px; border-bottom: 2px solid #e2e8f0; flex-wrap: wrap; gap: 15px; }
        .employee-header h2 { font-size: 2rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 12px; }
        .employee-summary { background: white; padding: 24px; border-radius: 30px; box-shadow: 0 10px 25px -8px rgba(0,0,0,0.1); margin-bottom: 30px; display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px; }
        .summary-card { text-align: center; min-width: 150px; }
        .summary-card h3 { font-size: 1.1rem; color: #64748b; margin-bottom: 10px; }
        .summary-card .value { font-size: 2rem; font-weight: 700; color: #0f172a; }
        .module-page { display: none; flex-direction: column; flex: 1; padding: 28px 32px; overflow-y: auto; animation: fadeIn 0.5s ease; }
        .module-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; padding-bottom: 18px; border-bottom: 2px solid #e2e8f0; flex-wrap: wrap; gap: 15px; }
        .module-header h2 { font-size: 2rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 12px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 25px -8px rgba(0,0,0,0.1); }
        .data-table thead tr { background: linear-gradient(145deg, #1e293b, #0f172a); }
        .data-table thead th { padding: 16px 20px; text-align: left; color: #e2e8f0; font-weight: 600; white-space: nowrap; }
        .data-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.2s; }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td { padding: 14px 20px; color: #334155; }
        .data-table input[type="number"], .data-table input[type="text"], .data-table select { padding: 8px 14px; border: 2px solid #e2e8f0; border-radius: 20px; font-size: 0.9rem; width: 100%; min-width: 80px; transition: 0.2s; }
        .data-table input:focus, .data-table select:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .form-container { background: white; padding: 28px; border-radius: 30px; box-shadow: 0 10px 25px -8px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-container h3 { margin-bottom: 24px; color: #0f172a; font-size: 1.5rem; }
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
        .form-row input, .form-row select { flex: 1; min-width: 200px; padding: 14px 18px; border: 2px solid #e2e8f0; border-radius: 30px; font-size: 1rem; transition: 0.2s; }
        .form-row input:focus, .form-row select:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .action-buttons { display: flex; justify-content: flex-end; gap: 20px; margin-top: 30px; flex-wrap: wrap; }
        .filter-dropdown { position: relative; display: inline-block; min-width: 240px; }
        .filter-dropdown-btn { width: 100%; background: white; border: 2px solid #e2e8f0; border-radius: 40px; padding: 14px 20px; text-align: left; cursor: pointer; font-size: 1rem; display: flex; justify-content: space-between; align-items: center; transition: 0.2s; }
        .filter-dropdown-btn:hover { border-color: #3b82f6; }
        .filter-dropdown-menu { position: absolute; top: 110%; left: 0; width: 100%; background: white; border: 1px solid #e2e8f0; border-radius: 24px; box-shadow: 0 20px 30px -10px rgba(0,0,0,0.2); display: none; z-index: 1000; overflow: visible; }
        .filter-dropdown-menu.show { display: block; }
        .filter-dropdown-item { position: relative; padding: 14px 20px; cursor: pointer; border-bottom: 1px solid #f1f5f9; transition: background 0.2s; font-weight: 500; }
        .filter-dropdown-item:hover { background-color: #f1f5f9; }
        .filter-submenu { position: absolute; top: 0; left: 100%; background: white; border: 1px solid #e2e8f0; border-radius: 20px; min-width: 220px; box-shadow: 0 15px 25px -8px rgba(0,0,0,0.15); display: none; z-index: 1100; }
        .filter-submenu.show { display: block; }
        .filter-submenu-item { padding: 12px 20px; cursor: pointer; border-bottom: 1px solid #f1f5f9; transition: background 0.2s; }
        .filter-submenu-item:hover { background-color: #e2e8f0; }
        .spinner { display: inline-block; width: 14px; height: 14px; border: 2px solid rgba(0,0,0,0.15); border-top-color: rgba(0,0,0,0.45); border-radius: 50%; animation: spin 0.8s linear infinite; vertical-align: middle; margin-right: 8px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .btn[disabled] { opacity: 0.7; cursor: progress; }
        input:disabled, select:disabled { background: #f1f5f9 !important; color: #94a3b8 !important; cursor: not-allowed !important; border-color: #e2e8f0 !important; }
        .search-results { transition: opacity 0.18s ease; }
        .search-section { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; margin-top: 25px; }
        .search-results { margin-top: 30px; overflow-x: auto; }
        .pl-section { background: white; padding: 28px; border-radius: 30px; box-shadow: 0 10px 25px -8px rgba(0,0,0,0.1); margin-bottom: 25px; }
        .pl-item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #e2e8f0; font-size: 1.1rem; }
        .pl-total { font-weight: 700; font-size: 1.3rem; color: #1e293b; margin-top: 15px; padding-top: 15px; border-top: 3px solid #3b82f6; }
        .summary-table { width: 100%; border-collapse: collapse; background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 25px -8px rgba(0,0,0,0.1); }
        .summary-table th, .summary-table td { padding: 16px 20px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .summary-table th { background: #f1f5f9; color: #0f172a; font-weight: 600; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.03); } }
        @media (max-width: 1200px) { .modules-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 992px) { .container { flex-direction: column; } .sidebar { width: 100%; padding: 20px 0; } .sidebar-menu { display: flex; flex-wrap: wrap; justify-content: center; } .sidebar-menu li { margin: 5px; } .sidebar-menu a { border-left: none; border-bottom: 4px solid transparent; border-radius: 0; margin-right: 0; padding: 12px 18px; } .sidebar-menu a:hover, .sidebar-menu a.active { border-left-color: transparent; border-bottom-color: #38bdf8; transform: translateY(-2px); } }
        @media (max-width: 768px) { .modules-grid { grid-template-columns: 1fr; } .form-row { flex-direction: column; } .action-buttons { flex-direction: column; } .dashboard-header { flex-direction: column; text-align: center; } .search-section { flex-direction: column; align-items: stretch; } .filter-dropdown { width: 100%; } }
        @media print { body * { visibility: hidden; } #profit-loss, #profit-loss * { visibility: visible; } #profit-loss { position: absolute; left: 0; top: 0; width: 100%; } .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="container">
    <!-- Sidebar (admin only) -->
    <div class="sidebar" id="sidebar" style="display:none;">
        <div class="sidebar-header">
            <h2><i class="fas fa-calculator"></i> Employee Management and Billing System</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" data-target="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="#" data-target="daily-entry"><i class="fas fa-calendar-day"></i> Daily Entry</a></li>
            <li><a href="#" data-target="employee-attendance"><i class="fas fa-users"></i> Employees</a></li>
            <li><a href="#" data-target="machine-page"><i class="fas fa-cogs"></i> Machines</a></li>
            <li><a href="#" data-target="customer-details"><i class="fas fa-user-tie"></i> Customers</a></li>
            <li><a href="#" data-target="profit-loss"><i class="fas fa-chart-line"></i> Profit &amp; Loss</a></li>
            <li><a href="#" data-target="monthly-summary"><i class="fas fa-chart-bar"></i> Monthly Summary</a></li>
            <li><a href="#" data-target="settings"><i class="fas fa-cog"></i> Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <button id="sidebar-logout-btn" class="btn btn-danger" style="width:100%"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Login Page -->
        <div id="login-page" class="login-container">
            <div class="logo"><i class="fas fa-calculator"></i></div>
            <div class="login-form">
                <div class="login-tabs">
                    <div class="login-tab active" id="admin-tab">Admin</div>
                    <div class="login-tab" id="employee-tab">Employee</div>
                </div>
                <h2 id="login-title">Admin Login</h2>
                <div id="login-error" class="error-message" style="display:none;"></div>
                <div id="admin-login-fields">
                    <div class="form-group"><label>Username</label><input type="text" id="username" placeholder="Enter your username" autocomplete="off"></div>
                    <div class="form-group"><label>Password</label><input type="password" id="password" placeholder="Enter your password" autocomplete="off"></div>
                </div>
                <div id="employee-login-fields" style="display:none;">
                    <div class="form-group"><label>Select Employee</label><select id="employee-select"><option value="">-- Select Employee --</option></select></div>
                    <div class="form-group"><label>Password</label><input type="password" id="employee-password" placeholder="Enter your password"></div>
                </div>
                <button id="login-btn" class="btn">Login</button>
            </div>
        </div>

        <!-- Admin Dashboard -->
        <div id="dashboard" class="dashboard">
            <div class="dashboard-header">
                <h1><i class="fas fa-calculator"></i> Employee Management and Billing System</h1>
                <div>
                    <button id="backup-btn" class="btn btn-secondary">Backup Data</button>
                    <button id="logout-btn" class="btn btn-danger">Logout</button>
                </div>
            </div>
            <div class="dashboard-content">
                <div class="date-selector">
                    <label>Select Date: </label>
                    <input type="date" id="date-picker" value="">
                </div>
                <div class="storage-status" id="storage-status">
                    <p><i class="fas fa-database"></i> Connected to SQLite database via PHP</p>
                </div>
                <div class="modules-grid">
                    <div class="module-box" data-module="daily-entry"><div class="module-icon"><i class="fas fa-calendar-day"></i></div><h3>Daily Entry</h3><p>Enter all daily data in one place</p></div>
                    <div class="module-box" data-module="employee-attendance"><div class="module-icon"><i class="fas fa-users"></i></div><h3>Employee Attendance</h3><p>Manage employee attendance and work details</p></div>
                    <div class="module-box" data-module="machine-page"><div class="module-icon"><i class="fas fa-cogs"></i></div><h3>Machine Page</h3><p>Track machine usage and costs</p></div>
                    <div class="module-box" data-module="customer-details"><div class="module-icon"><i class="fas fa-user-tie"></i></div><h3>Customer Details</h3><p>Manage customer transactions</p></div>
                    <div class="module-box" data-module="profit-loss"><div class="module-icon"><i class="fas fa-chart-line"></i></div><h3>Profit &amp; Loss Account</h3><p>View financial performance</p></div>
                    <div class="module-box" data-module="monthly-summary"><div class="module-icon"><i class="fas fa-chart-bar"></i></div><h3>Monthly Summary</h3><p>View monthly reports</p></div>
                    <div class="module-box" data-module="settings"><div class="module-icon"><i class="fas fa-cog"></i></div><h3>Settings</h3><p>Manage employees and machines</p></div>
                </div>
                <!-- Search -->
                <div class="form-container" style="margin-top:40px;">
                    <h3>Search Transactions by Date &amp; Filter</h3>
                    <div class="search-section">
                        <input type="date" id="search-from-date" placeholder="From Date">
                        <input type="date" id="search-to-date" placeholder="To Date">
                        <div class="filter-dropdown" id="filterDropdown">
                            <button class="filter-dropdown-btn" id="filterDropdownBtn" type="button">
                                <span id="selectedFilterText">Select filter</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="filter-dropdown-menu" id="filterMenu">
                                <div class="filter-dropdown-item" data-category="employee">Employee <i class="fas fa-chevron-right" style="float:right;"></i><div class="filter-submenu" id="employeeSubmenu"></div></div>
                                <div class="filter-dropdown-item" data-category="machine">Machine <i class="fas fa-chevron-right" style="float:right;"></i><div class="filter-submenu" id="machineSubmenu"></div></div>
                                <div class="filter-dropdown-item" data-category="customer">Customer <i class="fas fa-chevron-right" style="float:right;"></i><div class="filter-submenu" id="customerSubmenu"></div></div>
                            </div>
                        </div>
                        <button class="btn" id="search-btn">Search</button>
                    </div>
                    <div class="search-results" id="search-results"></div>
                </div>
            </div>
        </div>

        <!-- Employee Dashboard -->
        <div id="employee-dashboard" class="employee-dashboard">
            <div class="employee-header">
                <h2><i class="fas fa-user-circle"></i> <span id="emp-dash-name">Employee Name</span></h2>
                <button id="emp-logout-btn" class="btn btn-danger">Logout</button>
            </div>
            <!-- Summary cards -->
            <div class="employee-summary">
                <div class="summary-card"><h3>This Month's Wages</h3><div class="value" id="emp-month-wage">₹0</div></div>
                <div class="summary-card"><h3>Total Days Present</h3><div class="value" id="emp-month-days">0</div></div>
            </div>

            <!-- Date range selector -->
            <div style="background:white;border-radius:20px;padding:18px 24px;margin:0 0 20px;box-shadow:0 4px 15px rgba(0,0,0,0.07);display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                <span style="font-weight:600;color:#334155;"><i class="fas fa-calendar-alt" style="color:#6366f1;margin-right:6px;"></i>Wage by Date Range:</span>
                <label style="font-size:0.88rem;color:#64748b;margin:0;">From</label>
                <input type="date" id="emp-dash-from" style="border:2px solid #e2e8f0;border-radius:12px;padding:8px 14px;font-size:0.95rem;outline:none;">
                <label style="font-size:0.88rem;color:#64748b;margin:0;">To</label>
                <input type="date" id="emp-dash-to" style="border:2px solid #e2e8f0;border-radius:12px;padding:8px 14px;font-size:0.95rem;outline:none;">
                <button id="emp-dash-range-btn" class="btn" style="padding:8px 22px;font-size:0.95rem;"><i class="fas fa-calculator"></i> Calculate</button>
            </div>

            <!-- Range results table (shown after Calculate) -->
            <div id="emp-range-section" style="display:none;">
                <h3 style="font-size:1.1rem;font-weight:600;color:#334155;margin-bottom:12px;"><i class="fas fa-list" style="color:#6366f1;margin-right:6px;"></i>Entries for Selected Range</h3>
                <table class="data-table">
                    <thead><tr><th>Date</th><th>Attendance</th><th>Machine</th><th>Workhour</th><th>Expenses (₹)</th><th>Wage (₹)</th><th>Description</th></tr></thead>
                    <tbody id="emp-range-table-body"></tbody>
                </table>
                <!-- Total bar -->
                <div style="display:flex;justify-content:flex-end;gap:32px;background:#eef2ff;border-radius:0 0 16px 16px;padding:14px 28px;font-weight:700;font-size:1rem;color:#3730a3;border-top:2px solid #a5b4fc;">
                    <span>Days Present: <span id="emp-range-total-days" style="color:#6366f1;">0</span></span>
                    <span>Total Workhours: <span id="emp-range-total-hours" style="color:#6366f1;">0</span></span>
                    <span>Total Expenses: <span id="emp-range-total-exp" style="color:#e11d48;">₹0</span></span>
                    <span>Total Wage: <span id="emp-range-total-wage" style="color:#16a34a;font-size:1.15rem;">₹0</span></span>
                </div>
            </div>

            <!-- Single date view -->
            <div class="date-selector" style="margin-top:24px;">
                <label>View Single Date: </label>
                <input type="date" id="emp-dash-date" value="">
            </div>
            <table class="data-table">
                <thead><tr><th>Date</th><th>Attendance</th><th>Machine</th><th>Workhour</th><th>Expenses (₹)</th><th>Wage (₹)</th><th>Description</th></tr></thead>
                <tbody id="emp-dash-table-body"></tbody>
            </table>
        </div>

        <!-- Daily Entry -->
        <div id="daily-entry" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-calendar-day"></i> Daily Entry</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Date: </label><input type="date" id="daily-entry-date" value=""></div>
            <table class="data-table">
                <thead><tr><th>S.No</th><th>Employee Name</th><th>Attendance</th><th>Machine</th><th>Machine Workhour</th><th>Machine Expenses (₹)</th><th>Emp Wage (₹)</th><th>Description</th></tr></thead>
                <tbody id="daily-entry-table-body"></tbody>
            </table>
            <div class="action-buttons">
                <button id="save-daily-entry-btn" class="btn btn-success">Save All Changes</button>
                <button id="reset-daily-entry-btn" class="btn btn-danger">Reset Form</button>
            </div>
            <p><small>Note: If attendance is unchecked, the wage will NOT be counted in Profit/Loss or Monthly Summary.</small></p>
        </div>

        <!-- Employee Attendance -->
        <div id="employee-attendance" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-users"></i> Employee Attendance</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Date: </label><input type="date" id="employee-date" value=""></div>
            <table class="data-table">
                <thead><tr><th>S.No</th><th>Employee Name</th><th>Attendance</th><th>Machine No</th><th>Wage (₹)</th></tr></thead>
                <tbody id="employee-table-body"></tbody>
            </table>
        </div>

        <!-- Machine Page -->
        <div id="machine-page" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-cogs"></i> Machine Page</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Date: </label><input type="date" id="machine-date" value=""></div>
            <table class="data-table">
                <thead><tr><th>S.No</th><th>Machine No</th><th>Employee</th><th>Workhour</th><th>Expenses (₹)</th></tr></thead>
                <tbody id="machine-table-body"></tbody>
            </table>
        </div>

        <!-- Customer Details -->
        <div id="customer-details" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-user-tie"></i> Customer Details</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Date: </label><input type="date" id="customer-date" value=""></div>
            <table class="data-table">
                <thead><tr><th>S.No</th><th>Date</th><th>Customer Name</th><th>Phone No</th><th>Work in Day</th><th>Payment Method</th><th>Amount</th><th>Discount</th><th>Total Amount</th><th>Actions</th></tr></thead>
                <tbody id="customer-table-body"></tbody>
            </table>
            <div class="form-container">
                <h3>Add New Customer Entry</h3>
                <div class="form-row">
                    <input type="text" id="new-customer-name" placeholder="Customer Name" oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">
                    <input type="text" id="new-customer-phone" placeholder="Phone No" maxlength="10" oninput="this.value=this.value.replace(/\D/g,'')">
                    <input type="number" id="new-customer-work-day" placeholder="Work in Day" step="1" min="0">
                </div>
                <div class="form-row">
                    <select id="new-customer-payment-method"><option value="">Select Payment Method</option><option value="Online">Online</option><option value="Offline">Offline</option></select>
                    <input type="number" id="new-customer-amount" placeholder="Amount" step="1" min="0" oninput="calculateCustomerTotal()">
                    <input type="number" id="new-customer-discount" placeholder="Discount" step="1" min="0" oninput="calculateCustomerTotal()">
                </div>
                <div class="form-row"><input type="number" id="new-customer-total-amount" placeholder="Total Amount" readonly></div>
                <div class="form-row"><button id="add-customer-btn" class="btn">Add Customer</button></div>
            </div>
            <div class="action-buttons">
                <button id="reset-customer-btn" class="btn btn-danger">Reset Form</button>
            </div>
        </div>

        <!-- Profit & Loss -->
        <div id="profit-loss" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-chart-line"></i> Profit &amp; Loss Account</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Month: </label><input type="month" id="pl-date" value=""></div>
            <div class="pl-section">
                <h3>Income</h3>
                <div class="pl-item"><span>Customer Sales</span><span id="customer-sales-total">₹0.00</span></div>
                <div class="pl-total"><span>Total Income</span><span id="total-income">₹0.00</span></div>
            </div>
            <div class="pl-section">
                <h3>Expenses</h3>
                <div class="pl-item"><span>Employee Wages</span><span id="employee-wages-total">₹0.00</span></div>
                <div class="pl-item"><span>Machine Expenses</span><span id="machine-expenses-total">₹0.00</span></div>
                <div class="pl-total"><span>Total Expenses</span><span id="total-expenses">₹0.00</span></div>
            </div>
            <div class="pl-section">
                <h3>Profit/Loss</h3>
                <div class="pl-total" id="profit-loss-total"><span>Net Profit/Loss</span><span>₹0.00</span></div>
            </div>
            <div class="action-buttons">
                <button id="calculate-pl-btn" class="btn btn-success">Calculate</button>
                <button id="print-pl-btn" class="btn btn-secondary">Print Report</button>
            </div>
        </div>

        <!-- Monthly Summary -->
        <div id="monthly-summary" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-chart-bar"></i> Monthly Summary</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="date-selector"><label>Select Month: </label><input type="month" id="summary-month" value=""></div>
            <table class="summary-table">
                <thead><tr><th>Category</th><th>Total Amount</th></tr></thead>
                <tbody>
                    <tr><td>Employee Wages</td><td id="summary-employee">₹0.00</td></tr>
                    <tr><td>Customer Sales</td><td id="summary-customer">₹0.00</td></tr>
                    <tr><td><strong>Total Expenses</strong></td><td id="summary-total-expenses"><strong>₹0.00</strong></td></tr>
                    <tr><td><strong>Net Profit/Loss</strong></td><td id="summary-profit"><strong>₹0.00</strong></td></tr>
                </tbody>
            </table>
            <div class="action-buttons">
                <button id="calculate-summary-btn" class="btn btn-success">Calculate Summary</button>
                <button id="print-summary-btn" class="btn btn-secondary">Print Summary</button>
            </div>
        </div>

        <!-- Settings -->
        <div id="settings" class="module-page">
            <div class="module-header">
                <h2><i class="fas fa-cog"></i> Settings</h2>
                <button class="btn back-btn" data-back="dashboard">Back to Dashboard</button>
            </div>
            <div class="form-container">
                <h3>Manage Employees</h3>
                <div class="form-row">
                    <input type="text" id="new-emp-name" placeholder="Employee Name" oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">
                    <input type="number" id="new-emp-wage" placeholder="Default Wage" step="1" min="0">
                    <input type="text" id="new-emp-password" placeholder="Password" value="emp123">
                    <label><input type="checkbox" id="new-emp-enabled" checked> Enabled</label>
                </div>
                <div class="form-row"><button id="add-emp-btn" class="btn">Add Employee</button></div>
                <table class="data-table">
                    <thead><tr><th>S.No</th><th>Name</th><th>Default Wage</th><th>Password</th><th>Enabled</th><th>Actions</th></tr></thead>
                    <tbody id="settings-employees-tbody"></tbody>
                </table>
            </div>
            <div class="form-container">
                <h3>Manage Machines</h3>
                <div class="form-row">
                    <input type="text" id="new-machine-no" placeholder="Machine Number">
                    <input type="text" id="new-machine-desc" placeholder="Description">
                    <label><input type="checkbox" id="new-machine-enabled" checked> Enabled</label>
                </div>
                <div class="form-row"><button id="add-machine-btn" class="btn">Add Machine</button></div>
                <table class="data-table">
                    <thead><tr><th>S.No</th><th>Machine No</th><th>Description</th><th>Enabled</th><th>Actions</th></tr></thead>
                    <tbody id="settings-machines-tbody"></tbody>
                </table>
            </div>
        </div>
    </div><!-- end .main-content -->
</div><!-- end .container -->

<script>
// ============================================================
// GLOBAL STATE
// ============================================================
let currentDate     = new Date().toISOString().split('T')[0];
let currentPage     = 'login';
let currentUserRole = 'guest';
let currentEmployeeId   = null;
let currentEmployeeName = null;

// In-memory cache (loaded from DB via API)
let employees    = [];
let machines     = [];
let dailyEntries = [];
let customers    = [];

let selectedFilter = null;

// ============================================================
// API HELPERS
// ============================================================
async function apiGet(url) {
    const res = await fetch(url);
    if (!res.ok) throw new Error(await res.text());
    return res.json();
}
async function apiPost(url, body) {
    const res = await fetch(url, { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
    if (!res.ok) { const e = await res.json(); throw new Error(e.error || 'Error'); }
    return res.json();
}
async function apiDelete(url, body) {
    const res = await fetch(url, { method:'DELETE', headers:{'Content-Type':'application/json'}, body: JSON.stringify(body) });
    if (!res.ok) { const e = await res.json(); throw new Error(e.error || 'Error'); }
    return res.json();
}

// ============================================================
// LOAD DATA FROM DB
// ============================================================
async function loadAllData() {
    try {
        [employees, machines] = await Promise.all([
            apiGet('api/employees.php'),
            apiGet('api/machines.php')
        ]);
        const allEntries  = await apiGet('api/daily_entries.php');
        const allCustomers = await apiGet('api/customers.php');
        // Normalize field names for JS compatibility
        dailyEntries = allEntries.map(r => ({
            id: r.id, date: r.entry_date,
            employeeId: r.employee_id, employeeName: r.employee_name,
            attendance: !!r.attendance,
            machineId: r.machine_id, machineNo: r.machine_no,
            machineWorkhour: r.machine_workhour, machineExpenses: r.machine_expenses,
            empWage: r.emp_wage, description: r.description
        }));
        customers = allCustomers.map(r => ({
            id: r.id, date: r.customer_date, name: r.name, phoneNo: r.phone_no,
            workDay: r.work_day, paymentMethod: r.payment_method,
            amount: r.amount, discount: r.discount, totalAmount: r.total_amount
        }));
        renderAll();
        populateFilterDropdown();
        populateEmployeeSelect();
    } catch(e) {
        console.error('Load error', e);
    }
}

// ============================================================
// AUTH
// ============================================================
async function handleLogin() {
    const isAdmin = document.getElementById('admin-tab').classList.contains('active');
    const errEl   = document.getElementById('login-error');
    errEl.style.display = 'none';
    try {
        let result;
        if (isAdmin) {
            result = await apiPost('api/auth.php', {
                action: 'login_admin',
                username: document.getElementById('username').value,
                password: document.getElementById('password').value
            });
        } else {
            const empId = parseInt(document.getElementById('employee-select').value);
            if (!empId) { errEl.textContent = 'Please select an employee'; errEl.style.display = 'block'; return; }
            result = await apiPost('api/auth.php', {
                action: 'login_employee',
                employee_id: empId,
                password: document.getElementById('employee-password').value
            });
        }
        if (result.success) {
            currentUserRole     = result.role;
            currentEmployeeId   = result.employee_id || null;
            currentEmployeeName = result.employee_name || null;
            if (result.role === 'admin') {
                document.getElementById('sidebar').style.display = 'flex';
                showPage('dashboard');
            } else {
                document.getElementById('sidebar').style.display = 'none';
                document.getElementById('emp-dash-name').innerText = currentEmployeeName;
                showPage('employee-dashboard');
                renderEmployeeDashboard();
            }
        }
    } catch(e) {
        errEl.textContent = e.message;
        errEl.style.display = 'block';
    }
}

async function logout() {
    await apiPost('api/auth.php', { action: 'logout' });
    currentUserRole = 'guest';
    currentEmployeeId = null;
    currentEmployeeName = null;
    document.getElementById('sidebar').style.display = 'none';
    showPage('login');
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
    document.getElementById('employee-select').value = '';
    document.getElementById('employee-password').value = '';
    document.getElementById('admin-tab').click();
}

// ============================================================
// PAGE NAVIGATION
// ============================================================
const loginPage      = document.getElementById('login-page');
const dashboard      = document.getElementById('dashboard');
const employeeDashEl = document.getElementById('employee-dashboard');
const modulePages    = document.querySelectorAll('.module-page');
const sidebarLinks   = document.querySelectorAll('.sidebar-menu a');

function showPage(page) {
    loginPage.style.display      = 'none';
    dashboard.style.display      = 'none';
    employeeDashEl.style.display = 'none';
    modulePages.forEach(p => p.style.display = 'none');
    currentPage = page;
    if (page === 'login') {
        loginPage.style.display = 'block';
    } else if (page === 'dashboard') {
        dashboard.style.display = 'flex';
    } else if (page === 'employee-dashboard') {
        employeeDashEl.style.display = 'flex';
    } else {
        const el = document.getElementById(page);
        if (el) {
            el.style.display = 'flex';
            if (!['profit-loss','monthly-summary','settings'].includes(page)) {
                const df = document.getElementById(`${page}-date`);
                if (df) df.value = currentDate;
            }
            switch(page) {
                case 'daily-entry':         renderDailyEntries();      break;
                case 'employee-attendance': renderEmployees();         break;
                case 'machine-page':        renderMachines();          break;
                case 'customer-details':    renderCustomers();         break;
                case 'profit-loss':         calculateProfitLoss();     break;
                case 'monthly-summary':     calculateMonthlySummary(); break;
                case 'settings':            renderSettings();          break;
            }
        }
    }
}

// ============================================================
// DROPDOWN FILTER
// ============================================================
const filterDropdownBtn = document.getElementById('filterDropdownBtn');
const filterMenu        = document.getElementById('filterMenu');
const employeeSubmenu   = document.getElementById('employeeSubmenu');
const machineSubmenu    = document.getElementById('machineSubmenu');
const customerSubmenu   = document.getElementById('customerSubmenu');
const selectedFilterText= document.getElementById('selectedFilterText');

function closeAllMenus() {
    filterMenu.classList.remove('show');
    document.querySelectorAll('.filter-submenu').forEach(s => s.classList.remove('show'));
}
function populateFilterDropdown() {
    // Employees
    employeeSubmenu.innerHTML = '';
    employees.filter(e => e.enabled).forEach(emp => {
        const item = document.createElement('div');
        item.className = 'filter-submenu-item';
        item.textContent = emp.name;
        item.addEventListener('click', e => {
            e.stopPropagation();
            selectedFilter = { type:'employee', id: emp.id, name: emp.name };
            selectedFilterText.textContent = `Employee: ${emp.name}`;
            closeAllMenus();
        });
        employeeSubmenu.appendChild(item);
    });
    if (!employeeSubmenu.children.length) { const d = document.createElement('div'); d.className='filter-submenu-item'; d.textContent='No employees'; d.style.fontStyle='italic'; employeeSubmenu.appendChild(d); }

    // Machines
    machineSubmenu.innerHTML = '';
    machines.filter(m => m.enabled).forEach(mac => {
        const item = document.createElement('div');
        item.className = 'filter-submenu-item';
        item.textContent = mac.machine_no + (mac.description ? ' - '+mac.description : '');
        item.addEventListener('click', e => {
            e.stopPropagation();
            selectedFilter = { type:'machine', id: mac.id, name: mac.machine_no };
            selectedFilterText.textContent = `Machine: ${mac.machine_no}`;
            closeAllMenus();
        });
        machineSubmenu.appendChild(item);
    });
    if (!machineSubmenu.children.length) { const d = document.createElement('div'); d.className='filter-submenu-item'; d.textContent='No machines'; d.style.fontStyle='italic'; machineSubmenu.appendChild(d); }

    // Customers (unique by id)
    customerSubmenu.innerHTML = '';
    customers.forEach(cust => {
        const item = document.createElement('div');
        item.className = 'filter-submenu-item';
        item.textContent = cust.name + (cust.phoneNo ? ` (${cust.phoneNo})` : '');
        item.addEventListener('click', e => {
            e.stopPropagation();
            selectedFilter = { type:'customer', id: cust.id, name: cust.name };
            selectedFilterText.textContent = `Customer: ${cust.name}`;
            closeAllMenus();
        });
        customerSubmenu.appendChild(item);
    });
    if (!customerSubmenu.children.length) { const d = document.createElement('div'); d.className='filter-submenu-item'; d.textContent='No customers'; d.style.fontStyle='italic'; customerSubmenu.appendChild(d); }
}

filterDropdownBtn.addEventListener('click', e => {
    e.stopPropagation();
    const open = filterMenu.classList.contains('show');
    closeAllMenus();
    if (!open) filterMenu.classList.add('show');
});
document.querySelectorAll('.filter-dropdown-item').forEach(item => {
    item.addEventListener('click', e => {
        e.stopPropagation();
        const sub = item.querySelector('.filter-submenu');
        if (sub) {
            const open = sub.classList.contains('show');
            document.querySelectorAll('.filter-submenu').forEach(s => s.classList.remove('show'));
            if (!open) sub.classList.add('show');
        }
    });
});
document.addEventListener('click', e => {
    if (!filterDropdownBtn.contains(e.target) && !filterMenu.contains(e.target)) closeAllMenus();
});
filterMenu.addEventListener('click', e => e.stopPropagation());

// ============================================================
// EMPLOYEE SELECT (login dropdown)
// ============================================================
function populateEmployeeSelect() {
    const sel = document.getElementById('employee-select');
    sel.innerHTML = '<option value="">-- Select Employee --</option>';
    employees.filter(e => e.enabled).forEach(emp => {
        const o = document.createElement('option');
        o.value = emp.id;
        o.textContent = emp.name;
        sel.appendChild(o);
    });
}

// ============================================================
// DAILY ENTRY
// ============================================================
function enforceIntegerInputs() {
    const tbody = document.getElementById('daily-entry-table-body');
    if (!tbody) return;
    tbody.addEventListener('input', e => {
        const t = e.target;
        if (t.classList && (t.classList.contains('machine-workhour')||t.classList.contains('machine-expenses')||t.classList.contains('emp-wage'))) {
            let v = parseInt(t.value);
            if (isNaN(v)||v<0) v=0;
            if (t.value!=v) t.value=v;
        }
    });
}

function renderDailyEntries() {
    const date  = document.getElementById('daily-entry-date').value || currentDate;
    const tbody = document.getElementById('daily-entry-table-body');
    tbody.innerHTML = '';
    employees.filter(e => e.enabled).forEach((emp, idx) => {
        const existing      = dailyEntries.find(d => d.date===date && d.employeeId===emp.id);
        const attendance    = existing ? (existing.attendance ? 'checked' : '') : '';
        const machineId     = existing ? existing.machineId : '';
        const machineWorkhour= existing ? existing.machineWorkhour : 0;
        const machineExpenses= existing ? existing.machineExpenses : 0;
        const empWage       = existing ? existing.empWage : emp.default_wage;
        const description   = existing ? (existing.description||'') : '';
        let machineOptions  = '<option value="">None</option>';
        machines.filter(m => m.enabled).forEach(m => {
            const sel = (machineId && m.id===machineId) ? 'selected' : '';
            machineOptions += `<option value="${m.id}" ${sel}>${m.machine_no}</option>`;
        });
        const isPresent     = !!attendance;
        const hasMachine    = !!(machineId);
        const row = document.createElement('tr');
        row.setAttribute('data-employee-id', emp.id);
        row.innerHTML = `
            <td>${idx+1}</td>
            <td>${emp.name}</td>
            <td><input type="checkbox" class="attendance" ${attendance}></td>
            <td><select class="machine-select" ${!isPresent ? 'disabled' : ''}>${machineOptions}</select></td>
            <td><input type="number" class="machine-workhour" value="${machineWorkhour}" step="1" min="0" ${(!isPresent || !hasMachine) ? 'disabled' : ''}></td>
            <td><input type="number" class="machine-expenses" value="${machineExpenses}" step="1" min="0" ${(!isPresent || !hasMachine) ? 'disabled' : ''}></td>
            <td><input type="number" class="emp-wage" value="${empWage}" step="1" min="0" ${!isPresent ? 'disabled' : ''}></td>
            <td><input type="text" class="description" value="${description}" ${!isPresent ? 'disabled' : ''}></td>
        `;
        // Attendance checkbox toggle
        row.querySelector('.attendance').addEventListener('change', function() {
            const present = this.checked;
            const mSel = row.querySelector('.machine-select');
            const mWh  = row.querySelector('.machine-workhour');
            const mExp = row.querySelector('.machine-expenses');
            const wage = row.querySelector('.emp-wage');
            const desc = row.querySelector('.description');
            mSel.disabled = !present;
            wage.disabled = !present;
            desc.disabled = !present;
            if (!present) {
                mSel.value = '';
                mWh.value = 0;
                mExp.value = 0;
                mWh.disabled = true;
                mExp.disabled = true;
            } else {
                const hasMac = !!mSel.value;
                mWh.disabled  = !hasMac;
                mExp.disabled = !hasMac;
            }
        });
        // Machine select toggle workhour/expenses
        row.querySelector('.machine-select').addEventListener('change', function() {
            const hasMac = !!this.value;
            const mWh  = row.querySelector('.machine-workhour');
            const mExp = row.querySelector('.machine-expenses');
            mWh.disabled  = !hasMac;
            mExp.disabled = !hasMac;
            if (!hasMac) { mWh.value = 0; mExp.value = 0; }
        });
        tbody.appendChild(row);
    });
    enforceIntegerInputs();
}

async function saveDailyEntries() {
    const date    = document.getElementById('daily-entry-date').value || currentDate;
    const rows    = document.querySelectorAll('#daily-entry-table-body tr');
    const entries = [];
    rows.forEach(row => {
        const empId   = parseInt(row.getAttribute('data-employee-id'));
        const emp     = employees.find(e => e.id===empId);
        if (!emp) return;
        const attendance     = row.querySelector('.attendance').checked;
        const machineSelect  = row.querySelector('.machine-select');
        const machineId      = machineSelect.value ? parseInt(machineSelect.value) : null;
        const machine        = machines.find(m => m.id===machineId);
        const machineNo      = machine ? machine.machine_no : '';
        entries.push({
            employee_id:      emp.id,
            employee_name:    emp.name,
            attendance,
            machine_id:       machineId,
            machine_no:       machineNo,
            machine_workhour: parseInt(row.querySelector('.machine-workhour').value)||0,
            machine_expenses: parseInt(row.querySelector('.machine-expenses').value)||0,
            emp_wage:         parseInt(row.querySelector('.emp-wage').value)||0,
            description:      row.querySelector('.description').value
        });
    });
    try {
        await apiPost('api/daily_entries.php', { date, entries });
        await loadAllData();
        renderDailyEntries();
        alert('Daily entries saved.');
    } catch(e) { alert('Save failed: '+e.message); }
}

// ============================================================
// EMPLOYEE ATTENDANCE (read-only view)
// ============================================================
function renderEmployees() {
    const date  = document.getElementById('employee-date').value || currentDate;
    const tbody = document.getElementById('employee-table-body');
    tbody.innerHTML = '';
    employees.filter(e => e.enabled).forEach((emp, idx) => {
        const entry      = dailyEntries.find(d => d.date===date && d.employeeId===emp.id);
        const attendance = entry ? (entry.attendance ? 'Yes' : 'No') : 'No';
        const machineNo  = entry ? (entry.machineNo||'') : '';
        const wage       = (entry && entry.attendance) ? entry.empWage : '';
        const row        = document.createElement('tr');
        row.innerHTML    = `<td>${idx+1}</td><td>${emp.name}</td><td>${attendance}</td><td>${machineNo}</td><td>${wage ? '₹'+wage : ''}</td>`;
        tbody.appendChild(row);
    });
}

// ============================================================
// MACHINE PAGE (read-only view)
// ============================================================
function renderMachines() {
    const date   = document.getElementById('machine-date').value || currentDate;
    const tbody  = document.getElementById('machine-table-body');
    tbody.innerHTML = '';
    const entries = dailyEntries.filter(d => d.date===date && d.machineId && d.attendance===true);
    entries.forEach((entry, idx) => {
        const row = document.createElement('tr');
        row.innerHTML = `<td>${idx+1}</td><td>${entry.machineNo}</td><td>${entry.employeeName}</td><td>${entry.machineWorkhour}</td><td>₹${entry.machineExpenses}</td>`;
        tbody.appendChild(row);
    });
    if (!entries.length) tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No machine usage for this date.</td></tr>';
}

// ============================================================
// CUSTOMERS
// ============================================================
function renderCustomers() {
    const date   = document.getElementById('customer-date').value || currentDate;
    const tbody  = document.getElementById('customer-table-body');
    tbody.innerHTML = '';
    customers.filter(c => c.date===date).forEach((c, idx) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${idx+1}</td>
            <td>${c.date}</td>
            <td>${c.name}</td>
            <td>${c.phoneNo||''}</td>
            <td>${c.workDay||0}</td>
            <td>${c.paymentMethod||''}</td>
            <td>₹${c.amount||0}</td>
            <td>₹${c.discount||0}</td>
            <td>₹${c.totalAmount||0}</td>
            <td><button class="btn btn-danger" onclick="removeCustomer(${c.id})">Remove</button></td>
        `;
        tbody.appendChild(row);
    });
}

window.calculateCustomerTotal = function() {
    const amt  = parseFloat(document.getElementById('new-customer-amount').value)||0;
    const disc = parseFloat(document.getElementById('new-customer-discount').value)||0;
    document.getElementById('new-customer-total-amount').value = (amt-disc).toFixed(2);
};

async function addCustomer() {
    const date  = document.getElementById('customer-date').value || currentDate;
    const name  = document.getElementById('new-customer-name').value.trim();
    const phone = document.getElementById('new-customer-phone').value.trim();
    if (!name) { alert('Enter customer name'); return; }
    if (!/^[A-Za-z\s]+$/.test(name)) { alert('Customer name must contain only letters and spaces.'); return; }
    if (phone && !/^\d{10}$/.test(phone)) { alert('Phone number must be exactly 10 digits.'); return; }
    const amt  = parseFloat(document.getElementById('new-customer-amount').value)||0;
    const disc = parseFloat(document.getElementById('new-customer-discount').value)||0;
    try {
        await apiPost('api/customers.php', {
            customer_date:  date, name, phone_no: phone,
            work_day:       parseFloat(document.getElementById('new-customer-work-day').value)||0,
            payment_method: document.getElementById('new-customer-payment-method').value,
            amount: amt, discount: disc
        });
        await loadAllData();
        renderCustomers();
        resetCustomerForm();
    } catch(e) { alert('Error: '+e.message); }
}

window.removeCustomer = async function(id) {
    try {
        await apiDelete('api/customers.php', { id });
        await loadAllData();
        renderCustomers();
        populateFilterDropdown();
    } catch(e) { alert('Error: '+e.message); }
};

function resetCustomerForm() {
    ['new-customer-name','new-customer-phone','new-customer-work-day',
     'new-customer-payment-method','new-customer-amount','new-customer-discount','new-customer-total-amount']
    .forEach(id => { document.getElementById(id).value = ''; });
}

// ============================================================
// PROFIT & LOSS
// ============================================================
async function calculateProfitLoss() {
    const month = document.getElementById('pl-date').value || '';
    try {
        const data = await apiGet(`api/reports.php?type=profit_loss&month=${month}`);
        document.getElementById('employee-wages-total').innerText  = `₹${data.wages.toFixed(2)}`;
        document.getElementById('machine-expenses-total').innerText = `₹${data.machine_expenses.toFixed(2)}`;
        document.getElementById('customer-sales-total').innerText  = `₹${data.sales.toFixed(2)}`;
        document.getElementById('total-expenses').innerText        = `₹${data.total_expenses.toFixed(2)}`;
        document.getElementById('total-income').innerText          = `₹${data.sales.toFixed(2)}`;
        const plEl = document.getElementById('profit-loss-total');
        if (data.pl >= 0) plEl.innerHTML = `<span>Net Profit</span><span style="color:green;">₹${data.pl.toFixed(2)}</span>`;
        else              plEl.innerHTML = `<span>Net Loss</span><span style="color:red;">₹${Math.abs(data.pl).toFixed(2)}</span>`;
    } catch(e) { console.error(e); }
}

// ============================================================
// MONTHLY SUMMARY
// ============================================================
async function calculateMonthlySummary() {
    const month = document.getElementById('summary-month').value || '';
    try {
        const data = await apiGet(`api/reports.php?type=monthly_summary&month=${month}`);
        document.getElementById('summary-employee').innerText = `₹${data.wages.toFixed(2)}`;
        document.getElementById('summary-customer').innerText = `₹${data.sales.toFixed(2)}`;
        document.getElementById('summary-total-expenses').innerHTML = `<strong>₹${data.total_expenses.toFixed(2)}</strong>`;
        const plEl = document.getElementById('summary-profit');
        if (data.pl >= 0) plEl.innerHTML = `<strong style="color:green;">₹${data.pl.toFixed(2)}</strong>`;
        else              plEl.innerHTML = `<strong style="color:red;">-₹${Math.abs(data.pl).toFixed(2)}</strong>`;
    } catch(e) { console.error(e); }
}

// ============================================================
// EMPLOYEE DASHBOARD
// ============================================================
function renderEmployeeDashboard() {
    if (!currentEmployeeId) return;
    document.getElementById('emp-dash-name').innerText = currentEmployeeName;
    const date    = document.getElementById('emp-dash-date').value || currentDate;
    const entries = dailyEntries.filter(d => d.employeeId===currentEmployeeId && d.date===date);
    let html = '';
    entries.forEach(entry => {
        html += `<tr>
            <td>${entry.date}</td>
            <td>${entry.attendance ? 'Present' : 'Absent'}</td>
            <td>${entry.machineNo||'None'}</td>
            <td>${entry.machineWorkhour||0}</td>
            <td>₹${entry.machineExpenses||0}</td>
            <td>${entry.attendance ? '₹'+entry.empWage : '₹0'}</td>
            <td>${entry.description||''}</td>
        </tr>`;
    });
    if (!entries.length) html = '<tr><td colspan="7" style="text-align:center;">No entries for this date.</td></tr>';
    document.getElementById('emp-dash-table-body').innerHTML = html;
    const month       = date.slice(0,7);
    const monthEntries= dailyEntries.filter(d => d.employeeId===currentEmployeeId && d.date.startsWith(month) && d.attendance===true);
    const totalWage   = monthEntries.reduce((s,d) => s+(d.empWage||0), 0);
    document.getElementById('emp-month-wage').innerText = `₹${totalWage}`;
    document.getElementById('emp-month-days').innerText = monthEntries.length;
}

function calcEmpDashRangeWage() {
    const from  = document.getElementById('emp-dash-from').value;
    const to    = document.getElementById('emp-dash-to').value;
    if (!from || !to) { alert('Please select both From and To dates.'); return; }
    if (from > to)    { alert('From date must be on or before To date.'); return; }

    // All entries (present + absent) in range for this employee
    const filtered = dailyEntries.filter(d =>
        d.employeeId === currentEmployeeId &&
        d.date >= from &&
        d.date <= to
    );

    if (!filtered.length) {
        document.getElementById('emp-range-section').style.display = 'none';
        alert('No entries found for the selected date range.');
        return;
    }

    // Build table rows
    let html = '';
    filtered.forEach(entry => {
        html += `<tr>
            <td>${entry.date}</td>
            <td>${entry.attendance ? '<span style="color:#16a34a;font-weight:600;">Present</span>' : '<span style="color:#dc2626;">Absent</span>'}</td>
            <td>${entry.machineNo||'None'}</td>
            <td>${entry.machineWorkhour||0}</td>
            <td>₹${entry.machineExpenses||0}</td>
            <td>${entry.attendance ? '<strong>₹'+entry.empWage+'</strong>' : '—'}</td>
            <td>${entry.description||''}</td>
        </tr>`;
    });
    document.getElementById('emp-range-table-body').innerHTML = html;

    // Compute totals (only present days count for wage/workhour/expenses)
    const present  = filtered.filter(d => d.attendance === true);
    const totalWage  = present.reduce((s,d) => s+(d.empWage||0), 0);
    const totalHours = present.reduce((s,d) => s+(d.machineWorkhour||0), 0);
    const totalExp   = present.reduce((s,d) => s+(d.machineExpenses||0), 0);

    document.getElementById('emp-range-total-days').innerText  = present.length;
    document.getElementById('emp-range-total-hours').innerText = totalHours;
    document.getElementById('emp-range-total-exp').innerText   = '₹'+totalExp;
    document.getElementById('emp-range-total-wage').innerText  = '₹'+totalWage;

    document.getElementById('emp-range-section').style.display = 'block';
}

// ============================================================
// SEARCH
// ============================================================
async function performSearch() {
    if (!selectedFilter) { alert('Please select an employee, machine, or customer from the dropdown.'); return; }
    const btn    = document.getElementById('search-btn');
    const origBt = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>Searching...';
    const from  = document.getElementById('search-from-date').value;
    const to    = document.getElementById('search-to-date').value;
    const resEl = document.getElementById('search-results');
    try {
        const extraParam = selectedFilter.type === 'customer'
            ? `&filter_name=${encodeURIComponent(selectedFilter.name)}`
            : `&filter_id=${selectedFilter.id}`;
        const data = await apiGet(`api/reports.php?type=search&filter_type=${selectedFilter.type}${extraParam}&from=${from}&to=${to}`);
        const results = data.results;
        const type    = data.type;
        let html = '';
        if (!results.length) html = '<p>No results found.</p>';
        else {
            html = '<table class="data-table"><thead><tr>';
            if (type==='employee')  html += '<th>Date</th><th>Employee</th><th>Attendance</th><th>Machine</th><th>Wage (₹)</th><th>Workhour</th><th>Expenses (₹)</th>';
            else if (type==='machine') html += '<th>Date</th><th>Machine</th><th>User</th><th>Workhour</th><th>Expenses (₹)</th>';
            else if (type==='customer') html += '<th>Date</th><th>Name</th><th>Phone</th><th>Work Day</th><th>Payment</th><th>Amount (₹)</th><th>Discount (₹)</th><th>Total (₹)</th>';
            html += '</tr></thead><tbody>';
            results.forEach(r => {
                html += '<tr>';
                if (type==='employee')   html += `<td>${r.date}</td><td>${r.name}</td><td>${r.attendance}</td><td>${r.machine_no}</td><td>₹${r.wage}</td><td>${r.workhour}</td><td>₹${r.expenses}</td>`;
                else if (type==='machine')  html += `<td>${r.date}</td><td>${r.machine_no}</td><td>${r.user}</td><td>${r.workhour}</td><td>₹${r.expenses}</td>`;
                else if (type==='customer') html += `<td>${r.date}</td><td>${r.name}</td><td>${r.phone_no||''}</td><td>${r.work_day||0}</td><td>${r.payment_method||''}</td><td>₹${r.amount||0}</td><td>₹${r.discount||0}</td><td>₹${r.total_amount||0}</td>`;
                html += '</tr>';
            });
            // Totals row
            html += '<tr style="background:#eef2ff;font-weight:700;border-top:2px solid #6366f1;">';
            if (type==='employee') {
                const totalWage     = results.reduce((s,r)=>s+(parseFloat(r.wage)||0),0);
                const totalWorkhour = results.reduce((s,r)=>s+(parseFloat(r.workhour)||0),0);
                const totalExpenses = results.reduce((s,r)=>s+(parseFloat(r.expenses)||0),0);
                html += `<td colspan="4" style="text-align:right;">Total:</td><td>₹${totalWage}</td><td>${totalWorkhour} hrs</td><td>₹${totalExpenses}</td>`;
            } else if (type==='machine') {
                const totalWorkhour = results.reduce((s,r)=>s+(parseFloat(r.workhour)||0),0);
                const totalExpenses = results.reduce((s,r)=>s+(parseFloat(r.expenses)||0),0);
                html += `<td colspan="3" style="text-align:right;">Total:</td><td>${totalWorkhour} hrs</td><td>₹${totalExpenses}</td>`;
            } else if (type==='customer') {
                const totalAmount   = results.reduce((s,r)=>s+(parseFloat(r.amount)||0),0);
                const totalDiscount = results.reduce((s,r)=>s+(parseFloat(r.discount)||0),0);
                const totalFinal    = results.reduce((s,r)=>s+(parseFloat(r.total_amount)||0),0);
                html += `<td colspan="5" style="text-align:right;">Total:</td><td>₹${totalAmount.toFixed(2)}</td><td>₹${totalDiscount.toFixed(2)}</td><td>₹${totalFinal.toFixed(2)}</td>`;
            }
            html += '</tr>';
            html += '</tbody></table>';
        }
        resEl.style.opacity = '0';
        resEl.innerHTML = html;
        requestAnimationFrame(() => requestAnimationFrame(() => resEl.style.opacity = '1'));
    } catch(e) {
        resEl.innerHTML = '<p>Search error: '+e.message+'</p>';
    }
    btn.disabled = false;
    btn.innerHTML = origBt;
}

// ============================================================
// SETTINGS
// ============================================================
function renderSettings() {
    // Employees table
    const empTbody = document.getElementById('settings-employees-tbody');
    empTbody.innerHTML = '';
    employees.forEach((emp, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${idx+1}</td>
            <td>${emp.name}</td>
            <td>₹${emp.default_wage}</td>
            <td><input type="text" value="${emp.password||'emp123'}" onchange="updateEmployeePassword(${emp.id}, this.value)"></td>
            <td><input type="checkbox" ${emp.enabled ? 'checked' : ''} onchange="toggleEmployeeEnabled(${emp.id})"></td>
            <td><button class="btn btn-danger" onclick="removeEmployee(${emp.id})">Remove</button></td>
        `;
        empTbody.appendChild(tr);
    });
    // Machines table
    const macTbody = document.getElementById('settings-machines-tbody');
    macTbody.innerHTML = '';
    machines.forEach((mac, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${idx+1}</td>
            <td>${mac.machine_no}</td>
            <td>${mac.description||''}</td>
            <td><input type="checkbox" ${mac.enabled ? 'checked' : ''} onchange="toggleMachineEnabled(${mac.id})"></td>
            <td><button class="btn btn-danger" onclick="removeMachine(${mac.id})">Remove</button></td>
        `;
        macTbody.appendChild(tr);
    });
}

async function addEmployee() {
    const name    = document.getElementById('new-emp-name').value.trim();
    const wageVal = document.getElementById('new-emp-wage').value;
    const wage    = wageVal==='' ? 0 : parseFloat(wageVal);
    const pwd     = document.getElementById('new-emp-password').value.trim() || 'emp123';
    const enabled = document.getElementById('new-emp-enabled').checked;
    if (!name) { alert('Enter name'); return; }
    if (!/^[A-Za-z\s]+$/.test(name)) { alert('Employee name must contain only letters and spaces.'); return; }
    if (isNaN(wage)||wage<0) { alert('Default wage must be a non-negative number.'); return; }
    try {
        await apiPost('api/employees.php', { name, default_wage: wage, password: pwd, enabled });
        await loadAllData();
        renderSettings();
        document.getElementById('new-emp-name').value = '';
        document.getElementById('new-emp-wage').value = '';
        document.getElementById('new-emp-password').value = 'emp123';
    } catch(e) { alert('Error: '+e.message); }
}

window.updateEmployeePassword = async function(id, pwd) {
    try { await apiPost('api/employees.php?action=update_password', { id, password: pwd }); await loadAllData(); }
    catch(e) { alert('Error: '+e.message); }
};
window.removeEmployee = async function(id) {
    try { await apiDelete('api/employees.php', { id }); await loadAllData(); renderSettings(); }
    catch(e) { alert('Error: '+e.message); }
};
window.toggleEmployeeEnabled = async function(id) {
    try { await apiPost('api/employees.php?action=toggle_enabled', { id }); await loadAllData(); renderSettings(); }
    catch(e) { alert('Error: '+e.message); }
};

async function addMachine() {
    const no      = document.getElementById('new-machine-no').value.trim();
    const desc    = document.getElementById('new-machine-desc').value.trim();
    const enabled = document.getElementById('new-machine-enabled').checked;
    if (!no) { alert('Enter machine number'); return; }
    try {
        await apiPost('api/machines.php', { machine_no: no, description: desc, enabled });
        await loadAllData();
        renderSettings();
        document.getElementById('new-machine-no').value = '';
        document.getElementById('new-machine-desc').value = '';
    } catch(e) { alert('Error: '+e.message); }
}
window.removeMachine = async function(id) {
    try { await apiDelete('api/machines.php', { id }); await loadAllData(); renderSettings(); }
    catch(e) { alert('Error: '+e.message); }
};
window.toggleMachineEnabled = async function(id) {
    try { await apiPost('api/machines.php?action=toggle_enabled', { id }); await loadAllData(); renderSettings(); }
    catch(e) { alert('Error: '+e.message); }
};

// ============================================================
// BACKUP
// ============================================================
function backupData() {
    const data = { employees, machines, dailyEntries, customers, exportedAt: new Date().toISOString() };
    const uri  = 'data:application/json;charset=utf-8,'+encodeURIComponent(JSON.stringify(data));
    const a    = document.createElement('a');
    a.href = uri; a.download = `backup-${currentDate}.json`; a.click();
}

// ============================================================
// RENDER ALL
// ============================================================
function renderAll() {
    renderDailyEntries();
    renderEmployees();
    renderMachines();
    renderCustomers();
    renderSettings();
}

// ============================================================
// INIT
// ============================================================


document.addEventListener('DOMContentLoaded', () => {
    currentDate = new Date().toISOString().split('T')[0];
    const currentMonth = new Date().toISOString().slice(0,7);
    document.getElementById('date-picker').value      = currentDate;
    document.getElementById('daily-entry-date').value = currentDate;
    document.getElementById('employee-date').value    = currentDate;
    document.getElementById('machine-date').value     = currentDate;
    document.getElementById('customer-date').value    = currentDate;
    document.getElementById('emp-dash-date').value    = currentDate;
    document.getElementById('pl-date').value          = currentMonth;
    document.getElementById('summary-month').value    = currentMonth;

    // Login tabs
    document.getElementById('admin-tab').addEventListener('click', () => {
        document.getElementById('admin-tab').classList.add('active');
        document.getElementById('employee-tab').classList.remove('active');
        document.getElementById('admin-login-fields').style.display = 'block';
        document.getElementById('employee-login-fields').style.display = 'none';
        document.getElementById('login-title').innerText = 'Admin Login';
    });
    document.getElementById('employee-tab').addEventListener('click', () => {
        document.getElementById('employee-tab').classList.add('active');
        document.getElementById('admin-tab').classList.remove('active');
        document.getElementById('admin-login-fields').style.display = 'none';
        document.getElementById('employee-login-fields').style.display = 'block';
        document.getElementById('login-title').innerText = 'Employee Login';
        populateEmployeeSelect();
    });

    document.getElementById('login-btn').addEventListener('click', handleLogin);
    document.getElementById('logout-btn').addEventListener('click', logout);
    document.getElementById('sidebar-logout-btn').addEventListener('click', logout);
    document.getElementById('emp-logout-btn').addEventListener('click', logout);
    document.getElementById('backup-btn').addEventListener('click', backupData);

    sidebarLinks.forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            sidebarLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
            showPage(link.getAttribute('data-target'));
        });
    });

    document.getElementById('date-picker').addEventListener('change', e => {
        currentDate = e.target.value;
        loadAllData();
    });

    document.querySelectorAll('.module-box').forEach(box => {
        box.addEventListener('click', () => {
            showPage(box.dataset.module);
            sidebarLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('data-target')===box.dataset.module) l.classList.add('active');
            });
        });
    });

    document.querySelectorAll('.back-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            showPage(btn.dataset.back);
            sidebarLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('data-target')===btn.dataset.back) l.classList.add('active');
            });
        });
    });

    document.getElementById('save-daily-entry-btn').addEventListener('click', saveDailyEntries);
    document.getElementById('reset-daily-entry-btn').addEventListener('click', renderDailyEntries);
    document.getElementById('daily-entry-date').addEventListener('change', renderDailyEntries);
    document.getElementById('employee-date').addEventListener('change', renderEmployees);
    document.getElementById('machine-date').addEventListener('change', renderMachines);
    document.getElementById('add-customer-btn').addEventListener('click', addCustomer);
    document.getElementById('reset-customer-btn').addEventListener('click', resetCustomerForm);
    document.getElementById('customer-date').addEventListener('change', renderCustomers);
    document.getElementById('calculate-pl-btn').addEventListener('click', calculateProfitLoss);
    document.getElementById('print-pl-btn').addEventListener('click', () => window.print());
    document.getElementById('pl-date').addEventListener('change', calculateProfitLoss);
    document.getElementById('calculate-summary-btn').addEventListener('click', calculateMonthlySummary);
    document.getElementById('print-summary-btn').addEventListener('click', () => window.print());
    document.getElementById('summary-month').addEventListener('change', calculateMonthlySummary);
    document.getElementById('add-emp-btn').addEventListener('click', addEmployee);
    document.getElementById('add-machine-btn').addEventListener('click', addMachine);
    document.getElementById('search-btn').addEventListener('click', performSearch);
    document.getElementById('emp-dash-date').addEventListener('change', renderEmployeeDashboard);
    document.getElementById('emp-dash-range-btn').addEventListener('click', calcEmpDashRangeWage);

    // Load all data from DB on start
    loadAllData();
});
</script>
</body>
</html>
