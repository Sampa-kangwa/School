<?php
require_once "config.php";
$database = new Database();
$db = $database->getConnection();

// Check if user is logged in
$current_user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$current_school = isset($_SESSION['school']) ? $_SESSION['school'] : null;

// Initialize default data if needed
initializeDefaultData($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zambia School Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Same CSS as provided in the original code */
        :root {
            --primary: #3f51b5;
            --secondary: #7986cb;
            --accent: #ff4081;
            --light: #f5f5f5;
            --dark: #333;
            --success: #4caf50;
            --warning: #ffc107;
            --danger: #f44336;
            --info: #2196f3;
            --zambia-green: rgb(0, 151, 13);
            --zambia-red: #ce1126;
            --zambia-black: #000000;
            --zambia-orange: #ef6000;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            color: var(--dark);
            line-height: 1.6;
            position: relative;
            min-height: 100vh;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--zambia-green), var(--zambia-green));
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .coat-of-arms {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--zambia-black);
            padding: 5px;
        }
        
        .coat-of-arms img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 50%;
        }
        
        header h1 {
            font-size: 1.8rem;
            color: white;
        }
        
        .ministry-label {
            font-size: 0.9rem;
            color: white;
            margin-top: 5px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        nav {
            background-color: var(--zambia-orange);
            padding: 0.5rem 0;
        }
        
        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            flex-wrap: wrap;
        }
        
        nav ul li {
            margin: 0 10px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        nav ul li a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        .section {
            display: none;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 25px 0;
        }
        
        .active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        h2 {
            color: var(--zambia-green);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--zambia-orange);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: var(--zambia-green);
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 151, 57, 0.2);
        }
        
        button {
            background: linear-gradient(135deg, var(--zambia-green), var(--zambia-orange));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #e91e63);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), #4caf50);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning), #ff9800);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        table th, table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        table th {
            background-color: var(--zambia-green);
            color: white;
            font-weight: 600;
        }
        
        table tr:last-child td {
            border-bottom: none;
        }
        
        table tr:hover {
            background-color: #f9f9f9;
        }
        
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .card-header {
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--zambia-green);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .badge-pass {
            background-color: var(--success);
            color: white;
        }
        
        .badge-credit {
            background-color: var(--info);
            color: white;
        }
        
        .badge-merit {
            background-color: var(--primary);
            color: white;
        }
        
        .badge-distinction {
            background-color: var(--accent);
            color: white;
        }
        
        .student-id {
            font-family: monospace;
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            padding: 15px;
            border: 2px dashed #ccc;
            margin: 15px 0;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-radius: 8px;
        }
        
        .share-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .share-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .whatsapp-btn {
            background-color: #25D366;
        }
        
        .email-btn {
            background-color: #ea4335;
        }
        
        .print-btn {
            background-color: #6c757d;
        }
        
        .sms-btn {
            background-color: #6f42c1;
        }
        
        .share-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: relative;
        }
        
        .login-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--zambia-green);
        }
        
        .subject-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .subject-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            background: white;
            transition: all 0.3s;
        }
        
        .subject-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--zambia-green), var(--zambia-orange));
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .image-upload {
            border: 2px dashed #ccc;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 15px 0;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .image-upload:hover {
            border-color: var(--zambia-green);
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 4px;
            display: none;
        }
        
        .school-badge {
            display: inline-block;
            padding: 5px 10px;
            background: var(--zambia-green);
            color: white;
            border-radius: 4px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .student-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .student-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--zambia-green);
        }
        
        .student-info {
            flex: 1;
        }
        
        .student-name {
            font-weight: bold;
            font-size: 18px;
        }
        
        .student-details {
            color: #666;
            font-size: 14px;
        }
        
        .term-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .term-btn {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .term-btn.active {
            background: var(--zambia-green);
            color: white;
            border-color: var(--zambia-green);
        }
        
        .term-btn:hover {
            background: var(--zambia-orange);
            color: white;
            border-color: var(--zambia-orange);
        }
        
        .student-portal {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        
        .camera-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            position: relative;
        }
        
        #camera-video {
            width: 100%;
            border-radius: 8px;
            border: 2px solid #ddd;
        }
        
        #capture-btn {
            margin-top: 15px;
            width: 100%;
        }
        
        #camera-capture {
            display: none;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .action-btn {
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        
        .developer-info {
            position: fixed;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 151, 57, 0.9);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 12px;
            text-align: right;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        
        .developer-info a {
            color: white;
            text-decoration: none;
        }
        
        .developer-info a:hover {
            text-decoration: underline;
        }
        
        .grading-option {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid var(--zambia-green);
        }
        
        .grading-option label {
            display: inline-block;
            margin-right: 15px;
            cursor: pointer;
        }
        
        .grading-option input[type="radio"] {
            width: auto;
            margin-right: 5px;
        }
        
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            nav ul li {
                margin: 5px 0;
                width: 100%;
                text-align: center;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .subject-grid {
                grid-template-columns: 1fr;
            }
            
            .share-buttons {
                flex-direction: column;
            }
            
            .student-card {
                flex-direction: column;
                text-align: center;
            }
            
            .term-selector {
                flex-wrap: wrap;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .developer-info {
                position: static;
                margin-top: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Developer Information -->
    <div class="developer-info">
        <strong>Developed by Sampa Kangwa</strong><br>
        <i class="fas fa-phone"></i> <a href="tel:0964054325">0964054325</a><br>
        <i class="fas fa-envelope"></i> <a href="mailto:sampakangwa13@gmail.com">sampakangwa13@gmail.com</a>
        <p>&copy; 2025 Umbrella ⛱ corporation. All rights reserved</p>
    </div>

    <?php if (!$current_user): ?>
    <!-- Login Section -->
    <section id="login-section" class="section active">
        <div class="login-container">
            <div class="logo-container" style="justify-content: center; margin-bottom: 20px;">
                <div class="coat-of-arms">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjMDA5NzM5Ii8+CjxyZWN0IHg9IjIwIiB5PSIyMCIgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjRkZGRkZGIi8+CjxwYXRoIGQ9Ik01MCAzMEw2MCA0MEw1MCA1MEw0MCA0MEw1MCAzMFoiIGZpbGw9IiNFRjYwMDAiLz4KPHN2Zz4K" alt="Zambian Coat of Arms">
                </div>
                <div>
                    <h2>Zambia Ministry of Education</h2>
                    <p class="ministry-label">School Management System</p>
                </div>
            </div>
            
            <form method="POST" action="auth.php">
                <div class="form-group">
                    <label for="login-username">Username:</label>
                    <input type="text" id="login-username" name="username" placeholder="Enter username" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password:</label>
                    <input type="password" id="login-password" name="password" placeholder="Enter password" required>
                </div>
                <div class="form-group">
                    <label for="login-school">School (Optional for Super Admin):</label>
                    <select id="login-school" name="school_id">
                        <option value="">Select School</option>
                        <?php
                        $stmt = $db->prepare("SELECT * FROM schools");
                        $stmt->execute();
                        while ($school = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='{$school['id']}'>{$school['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
            
            <div class="student-portal">
                <h3><i class="fas fa-user-graduate"></i> Student Portal</h3>
                <p>Students can check their results using their Student ID</p>
                <form method="POST" action="student_results.php" target="_blank">
                    <div class="form-group">
                        <input type="text" name="student_id" placeholder="Enter Student ID" required>
                    </div>
                    <button type="submit"><i class="fas fa-search"></i> Check Results</button>
                </form>
            </div>
            
            <div style="margin-top: 20px; text-align: center;">
                <p>Demo School Admin: username: <code>admin</code> password: <code>admin123</code></p>
                <p>Demo Teacher: username: <code>teacher</code> password: <code>teacher123</code></p>
                <p>Super Admin: username: <code>superadmin</code> password: <code>232700</code></p>
            </div>
        </div>
    </section>
    <?php else: ?>
    <div id="main-system">
        <header>
            <div class="container header-content">
                <div class="logo-container">
                    <div class="coat-of-arms">
                        <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjMDA5NzM5Ii8+CjxyZWN0IHg9IjIwIiB5PSIyMCIgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjRkZGRkZGIi8+CjxwYXRoIGQ9Ik01MCAzMEw2MCA0MEw1MCA1MEw0MCA0MEw1MCAzMFoiIGZpbGw9IiNFRjYwMDAiLz4KPHN2Zz4K" alt="Zambian Coat of Arms">
                    </div>
                    <div>
                        <h1 id="header-school-name"><?php echo $current_school ? $current_school['name'] : 'Zambia Ministry of Education'; ?></h1>
                        <div class="ministry-label">Ministry of Education</div>
                    </div>
                </div>
                <div class="user-info">
                    <span id="logged-in-user"><?php echo $current_user['username']; ?></span>
                    <span id="logged-in-role" class="school-badge"><?php echo ucfirst($current_user['role']); ?></span>
                    <a href="logout.php" style="text-decoration: none;"><button><i class="fas fa-sign-out-alt"></i> Logout</button></a>
                </div>
            </div>
        </header>
        
        <nav>
            <div class="container">
                <ul>
                    <li><a href="#" onclick="showSection('dashboard-section')"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <?php if ($current_user['role'] == 'admin' || $current_user['role'] == 'superadmin'): ?>
                    <li><a href="#" onclick="showSection('user-section')"><i class="fas fa-users"></i> User Accounts</a></li>
                    <?php endif; ?>
                    <?php if ($current_user['role'] == 'superadmin'): ?>
                    <li><a href="#" onclick="showSection('school-section')"><i class="fas fa-school"></i> Schools</a></li>
                    <?php endif; ?>
                    <li><a href="#" onclick="showSection('student-section')"><i class="fas fa-user-graduate"></i> Student Registration</a></li>
                    <li><a href="#" onclick="showSection('results-section')"><i class="fas fa-chart-bar"></i> Results Analysis</a></li>
                    <li><a href="#" onclick="showSection('share-section')"><i class="fas fa-share-alt"></i> Share Results</a></li>
                    <li><a href="#" onclick="showSection('transfer-section')"><i class="fas fa-exchange-alt"></i> Student Transfer</a></li>
                    <li><a href="#" onclick="showSection('promotion-section')"><i class="fas fa-graduation-cap"></i> Year Promotion</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="container">
            <!-- Dashboard Section -->
            <section id="dashboard-section" class="section active">
                <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
                
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-value" id="stat-students"><?php echo getStudentCount($db, $current_user, $current_school); ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="stat-passrate"><?php echo getPassRate($db, $current_user, $current_school); ?>%</div>
                        <div class="stat-label">Overall Pass Rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="stat-distinctions"><?php echo getDistinctionCount($db, $current_user, $current_school); ?></div>
                        <div class="stat-label">Distinctions</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="stat-teachers"><?php echo getTeacherCount($db, $current_user, $current_school); ?></div>
                        <div class="stat-label">Teachers</div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-bell"></i> Recent Activities</div>
                    <ul id="recent-activities" style="list-style: none;">
                        <li style="padding: 10px; border-bottom: 1px solid #eee;"><i class="fas fa-info-circle text-info"></i> Welcome to the School Management System</li>
                        <?php echo getRecentActivities($db, $current_user, $current_school); ?>
                    </ul>
                </div>
            </section>
            
            <?php if ($current_user['role'] == 'superadmin'): ?>
            <!-- School Management Section (Super Admin only) -->
            <section id="school-section" class="section">
                <h2><i class="fas fa-school"></i> School Management</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-plus-circle"></i> Register New School</div>
                    <form method="POST" action="manage_school.php">
                        <div class="form-group">
                            <label for="school-name">School Name:</label>
                            <input type="text" id="school-name" name="name" placeholder="Enter school name" required>
                        </div>
                        <div class="form-group">
                            <label for="school-location">Location:</label>
                            <input type="text" id="school-location" name="location" placeholder="Enter school location" required>
                        </div>
                        <div class="form-group">
                            <label for="school-logo">School Logo URL:</label>
                            <input type="text" id="school-logo" name="logo" placeholder="Enter logo URL (optional)">
                        </div>
                        <div class="form-group">
                            <label for="school-admin">Admin Username:</label>
                            <input type="text" id="school-admin" name="admin_username" placeholder="Enter admin username" required>
                        </div>
                        <div class="form-group">
                            <label for="school-admin-password">Admin Password:</label>
                            <input type="password" id="school-admin-password" name="admin_password" placeholder="Enter admin password" required>
                        </div>
                        <div class="form-group">
                            <label for="school-admin-email">Admin Email:</label>
                            <input type="email" id="school-admin-email" name="admin_email" placeholder="Enter admin email" required>
                        </div>
                        <div class="form-group">
                            <label for="sms-api-key">SMS API Key (optional):</label>
                            <input type="text" id="sms-api-key" name="sms_api_key" placeholder="Enter SMS API key">
                        </div>
                        <button type="submit"><i class="fas fa-plus-circle"></i> Register School</button>
                    </form>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> Registered Schools</div>
                    <table>
                        <thead>
                            <tr>
                                <th>School Name</th>
                                <th>Location</th>
                                <th>Admin</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $db->prepare("SELECT s.*, u.username as admin_username FROM schools s LEFT JOIN users u ON s.id = u.school_id AND u.role = 'admin'");
                            $stmt->execute();
                            while ($school = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>
                                    <td>{$school['name']}</td>
                                    <td>{$school['location']}</td>
                                    <td>{$school['admin_username']}</td>
                                    <td>
                                        <button class='btn-danger' onclick=\"deleteSchool({$school['id']})\"><i class='fas fa-trash'></i> Remove</button>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>
            
            <?php if ($current_user['role'] == 'admin' || $current_user['role'] == 'superadmin'): ?>
            <!-- User Account Section -->
            <section id="user-section" class="section">
                <h2><i class="fas fa-users"></i> User Account Management</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-user-plus"></i> Create New User</div>
                    <form method="POST" action="manage_user.php">
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username" placeholder="Enter username" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" placeholder="Enter email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" placeholder="Enter password" required>
                        </div>
                        <div class="form-group">
                            <label for="role">Role:</label>
                            <select id="role" name="role" required>
                                <option value="teacher">Teacher</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                        <button type="submit"><i class="fas fa-plus-circle"></i> Create User</button>
                    </form>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> Existing Users</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM users WHERE school_id = ?";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([$current_school['id']]);
                            while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>
                                    <td>{$user['username']}</td>
                                    <td>{$user['email']}</td>
                                    <td>" . ucfirst($user['role']) . "</td>
                                    <td>";
                                if ($user['role'] != 'admin') {
                                    echo "<button class='btn-danger' onclick=\"deleteUser({$user['id']})\"><i class='fas fa-trash'></i> Remove</button>";
                                } else {
                                    echo "<button class='btn-danger' disabled><i class='fas fa-trash'></i> Remove</button>";
                                }
                                echo "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- Student Registration Section -->
            <section id="student-section" class="section">
                <h2><i class="fas fa-user-graduate"></i> Student Registration</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-user-plus"></i> Register New Student</div>
                    <form method="POST" action="manage_student.php" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="student-name">Full Name:</label>
                            <input type="text" id="student-name" name="name" placeholder="Enter student's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="student-dob">Date of Birth:</label>
                            <input type="date" id="student-dob" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label for="student-grade">Grade/Class:</label>
                            <select id="student-grade" name="grade" required>
                                <optgroup label="CHOOSE GRADE OF THE PUPIL YOU ARE REGISTERING">
                                    <option value="BABY CLASS">BABY CLASS</option>
                                    <option value="PRESCHOOL">PRESCHOOL</option>
                                    <option value="Grade 1">Grade 1</option>
                                    <option value="Grade 2">Grade 2</option>
                                    <option value="Grade 3">Grade 3</option>
                                    <option value="Grade 4">Grade 4</option>
                                    <option value="Grade 5">Grade 5</option>
                                    <option value="Grade 6">Grade 6</option>
                                    <option value="Grade 7">Grade 7</option>
                                    <option value="Form 1">Form 1</option>
                                    <option value="Form 2">Form 2</option>
                                    <option value="Form 3">Form 3</option>
                                    <option value="Form 4">Form 4</option>
                                    <option value="STANDARD 1 /FORM 5">STANDARD 1 / FORM 5</option>
                                    <option value="STANDARD 2/FORM 6">STANDARD 2 / FORM 6</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="parent-name">Parent/Guardian Name:</label>
                            <input type="text" id="parent-name" name="parent_name" placeholder="Enter parent/guardian name" required>
                        </div>
                        <div class="form-group">
                            <label for="parent-phone">Parent/Guardian Phone:</label>
                            <input type="tel" id="parent-phone" name="parent_phone" placeholder="Enter phone number" required>
                        </div>
                        <div class="form-group">
                            <label for="parent-email">Parent/Guardian Email:</label>
                            <input type="email" id="parent-email" name="parent_email" placeholder="Enter email address">
                        </div>
                        
                        <div class="form-group">
                            <label>Student Photo:</label>
                            <div class="image-upload" onclick="document.getElementById('student-photo').click()">
                                <i class="fas fa-cloud-upload-alt" style="font-size: 24px;"></i>
                                <p>Click to upload student photo</p>
                                <input type="file" id="student-photo" name="photo" accept="image/*" style="display: none;" onchange="previewImage(event)">
                                <img id="preview-img" class="preview-image" src="" alt="Preview">
                            </div>
                        </div>
                        
                        <button type="submit"><i class="fas fa-user-plus"></i> Register Student</button>
                    </form>
                    
                    <?php if (isset($_SESSION['student_id'])): ?>
                    <div id="student-id-display" class="student-id">
                        <div>Student ID: <?php echo $_SESSION['student_id']; ?></div>
                        <div>Student Name: <?php echo $_SESSION['student_name']; ?></div>
                        <div>Class: <?php echo $_SESSION['student_grade']; ?></div>
                        <button onclick="printStudentID('<?php echo $_SESSION['student_id']; ?>')" class="btn-success" style="margin-top: 10px;">
                            <i class="fas fa-print"></i> Print Student ID
                        </button>
                    </div>
                    <?php 
                        unset($_SESSION['student_id']);
                        unset($_SESSION['student_name']);
                        unset($_SESSION['student_grade']);
                    endif; ?>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> Registered Students</div>
                    <div id="students-list">
                        <?php
                        $sql = "SELECT * FROM students WHERE school_id = ? ORDER BY registered_at DESC";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([$current_school['id']]);
                        
                        if ($stmt->rowCount() == 0) {
                            echo "<p>No students registered yet.</p>";
                        } else {
                            while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<div class='student-card'>
                                    <div class='student-avatar' style='background: #ccc; display: flex; align-items: center; justify-content: center;'>
                                        <i class='fas fa-user' style='font-size: 24px; color: #666;'></i>
                                    </div>
                                    <div class='student-info'>
                                        <div class='student-name'>{$student['name']} <span class='school-badge'>{$student['grade']}</span></div>
                                        <div class='student-details'>
                                            <div>ID: {$student['student_id']}</div>
                                            <div>Parent: {$student['parent_name']} • {$student['parent_phone']}</div>
                                            <div>School: {$current_school['name']}</div>
                                        </div>
                                        <div class='action-buttons'>
                                            <button class='action-btn btn-warning' onclick=\"editStudent({$student['id']})\"><i class='fas fa-edit'></i> Edit</button>
                                            <button class='action-btn btn-success' onclick=\"initiateTransfer({$student['id']})\"><i class='fas fa-exchange-alt'></i> Transfer</button>
                                            <button class='action-btn btn-danger' onclick=\"deleteStudent({$student['id']})\"><i class='fas fa-trash'></i> Delete</button>
                                        </div>
                                    </div>
                                </div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </section>
            
            <!-- Results Analysis Section -->
            <section id="results-section" class="section">
                <h2><i class="fas fa-chart-bar"></i> Results Analysis</h2>
                
                <!-- Grading System Option for Teachers -->
                <div id="grading-option-section" style="display: <?php echo ($current_user['role'] == 'teacher') ? 'block' : 'none'; ?>;">
                    <div class="grading-option">
                        <h4><i class="fas fa-calculator"></i> Grading System Selection</h4>
                        <p>Choose how to handle tied scores when calculating class positions:</p>
                        <label>
                            <input type="radio" name="grading-system" value="normal" checked> 
                            Normal System (If two students have same score, next position skips by 2)
                        </label>
                        <label>
                            <input type="radio" name="grading-system" value="skip"> 
                            Skip System (If two students have same score, next position skips the tied count)
                        </label>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-calculator"></i> Enter Results</div>
                    <form method="POST" action="manage_results.php">
                        <div class="form-group">
                            <label for="result-student">Select Student:</label>
                            <select id="result-student" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php
                                $sql = "SELECT * FROM students WHERE school_id = ? ORDER BY name";
                                $stmt = $db->prepare($sql);
                                $stmt->execute([$current_school['id']]);
                                while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$student['id']}'>{$student['name']} ({$student['student_id']}) - {$student['grade']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="result-term">Select Term:</label>
                            <select id="result-term" name="term" required>
                                <option value="Term 1">Term 1</option>
                                <option value="Term 2">Term 2</option>
                                <option value="Term 3">Term 3</option>
                                <option value="Mid-Term">Mid-Term Test</option>
                            </select>
                        </div>
                        
                        <div id="subject-inputs" class="subject-grid">
                            <!-- Subject inputs will be generated here -->
                        </div>
                        
                        <button type="submit"><i class="fas fa-calculator"></i> Analyze Results</button>
                    </form>
                </div>
                
                <?php if (isset($_SESSION['results_analysis'])): ?>
                <div id="results-analysis">
                    <?php echo $_SESSION['results_analysis']; ?>
                </div>
                <?php unset($_SESSION['results_analysis']); endif; ?>
            </section>
            
            <!-- Share Results Section -->
            <section id="share-section" class="section">
                <h2><i class="fas fa-share-alt"></i> Share Results</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-paper-plane"></i> Select Student to Share Results</div>
                    <form method="POST" action="share_results.php">
                        <div class="form-group">
                            <label for="share-student">Select Student:</label>
                            <select id="share-student" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php
                                $sql = "SELECT * FROM students WHERE school_id = ? ORDER BY name";
                                $stmt = $db->prepare($sql);
                                $stmt->execute([$current_school['id']]);
                                while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$student['id']}'>{$student['name']} ({$student['student_id']}) - {$student['grade']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="share-term">Select Term:</label>
                            <select id="share-term" name="term" required>
                                <option value="Term 1">Term 1</option>
                                <option value="Term 2">Term 2</option>
                                <option value="Term 3">Term 3</option>
                                <option value="Mid-Term">Mid-Term Test</option>
                                <option value="All">All Terms</option>
                            </select>
                        </div>
                        
                        <button type="submit"><i class="fas fa-share-alt"></i> Generate Share Links</button>
                    </form>
                    
                    <?php if (isset($_SESSION['share_results'])): ?>
                    <div id="share-result-display">
                        <?php echo $_SESSION['share_results']; ?>
                    </div>
                    <?php unset($_SESSION['share_results']); endif; ?>
                </div>
            </section>
            
            <!-- Student Transfer Section -->
            <section id="transfer-section" class="section">
                <h2><i class="fas fa-exchange-alt"></i> Student Transfer</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-user-graduate"></i> Transfer Student</div>
                    <form method="POST" action="manage_transfer.php">
                        <div class="form-group">
                            <label for="transfer-student">Select Student:</label>
                            <select id="transfer-student" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php
                                $sql = "SELECT * FROM students WHERE school_id = ? ORDER BY name";
                                $stmt = $db->prepare($sql);
                                $stmt->execute([$current_school['id']]);
                                while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$student['id']}'>{$student['name']} ({$student['student_id']}) - {$student['grade']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="transfer-school">Select Target School:</label>
                            <select id="transfer-school" name="target_school_id" required>
                                <option value="">Select School</option>
                                <?php
                                $stmt = $db->prepare("SELECT * FROM schools WHERE id != ?");
                                $stmt->execute([$current_school['id']]);
                                while ($school = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$school['id']}'>{$school['name']} - {$school['location']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="transfer-reason">Reason for Transfer:</label>
                            <textarea id="transfer-reason" name="reason" placeholder="Enter reason for transfer" required></textarea>
                        </div>
                        
                        <button type="submit"><i class="fas fa-exchange-alt"></i> Transfer Student</button>
                    </form>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-history"></i> Transfer History</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>From School</th>
                                <th>To School</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT t.*, s.name as student_name, f.name as from_school, to_s.name as to_school 
                                    FROM transfers t 
                                    JOIN students s ON t.student_id = s.id 
                                    JOIN schools f ON t.from_school_id = f.id 
                                    JOIN schools to_s ON t.to_school_id = to_s.id 
                                    WHERE t.from_school_id = ? OR t.to_school_id = ? 
                                    ORDER BY t.created_at DESC";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([$current_school['id'], $current_school['id']]);
                            
                            if ($stmt->rowCount() == 0) {
                                echo "<tr><td colspan='5'>No transfer history found</td></tr>";
                            } else {
                                while ($transfer = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                        <td>" . date('Y-m-d', strtotime($transfer['created_at'])) . "</td>
                                        <td>{$transfer['student_name']}</td>
                                        <td>{$transfer['from_school']}</td>
                                        <td>{$transfer['to_school']}</td>
                                        <td>{$transfer['reason']}</td>
                                    </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <!-- Year Promotion Section -->
            <section id="promotion-section" class="section">
                <h2><i class="fas fa-graduation-cap"></i> Year Promotion</h2>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-user-graduate"></i> Promote Students to Next Year</div>
                    <p>This function will promote all students to the next grade level. For example, Form 1 students will become Form 2 students.</p>
                    <p><strong>Note:</strong> This action should only be performed at the end of the academic year.</p>
                    
                    <form method="POST" action="manage_promotion.php">
                        <div class="form-group">
                            <label for="promotion-year">Academic Year:</label>
                            <input type="number" id="promotion-year" name="academic_year" min="2023" max="2030" value="<?php echo date('Y'); ?>" required>
                        </div>
                        
                        <button type="submit" class="btn-success"><i class="fas fa-graduation-cap"></i> Promote Students</button>
                    </form>
                    
                    <form method="POST" action="manage_repeat.php" style="margin-top: 20px;">
                        <div class="form-group">
                            <label for="repeat-student">Select Student to Repeat Grade:</label>
                            <select id="repeat-student" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php
                                $sql = "SELECT * FROM students WHERE school_id = ? ORDER BY name";
                                $stmt = $db->prepare($sql);
                                $stmt->execute([$current_school['id']]);
                                while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$student['id']}'>{$student['name']} ({$student['student_id']}) - {$student['grade']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn-warning"><i class="fas fa-redo"></i> Repeat Grade</button>
                    </form>
                </div>
                
                <div class="card">
                    <div class="card-header"><i class="fas fa-list"></i> Promotion History</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Academic Year</th>
                                <th>Students Promoted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM promotions WHERE school_id = ? ORDER BY created_at DESC";
                            $stmt = $db->prepare($sql);
                            $stmt->execute([$current_school['id']]);
                            
                            if ($stmt->rowCount() == 0) {
                                echo "<tr><td colspan='3'>No promotion history found</td></tr>";
                            } else {
                                while ($promotion = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                        <td>" . date('Y-m-d', strtotime($promotion['created_at'])) . "</td>
                                        <td>{$promotion['academic_year']}</td>
                                        <td>{$promotion['students_promoted']}</td>
                                    </tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <?php endif; ?>
    
    <script>
        // Show the selected section
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show the selected section
            document.getElementById(sectionId).classList.add('active');
        }
        
        // Preview uploaded image
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview-img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Generate subject inputs based on grade level
        function generateSubjectInputs() {
            const grade = document.getElementById('student-grade').value;
            const subjectInputs = document.getElementById('subject-inputs');
            
            // Define subjects for different levels
            const lowerPrimarySubjects = ['Mathematics and Science', 'Creative Technology Studies', 'Zambian Language', 'English'];
            const upperPrimarySubjects = ['Integrated Science', 'Social Studies', 'English', 'Creative Technology Studies', 'Special Paper 1', 'Special Paper 2'];
            const secondarySubjects = [
                'Mathematics', 'English', 'Science', 'Biology', 'Physics', 'Chemistry',
                'Art', 'Music', 'Additional Mathematics', 'Geometric Drawing', 'Woodwork',
                'Home Economics', 'Food and Nutrition', 'Literature', 'Civic Education',
                'History', 'French', 'Zambian Language'
            ];
            
            let subjects = [];
            let maxScore = 100;
            
            if (grade.includes('Grade 1') || grade.includes('Grade 2') || grade.includes('Grade 3')) {
                subjects = lowerPrimarySubjects;
                maxScore = 30;
            } else if (grade.includes('Grade 4') || grade.includes('Grade 5') || grade.includes('Grade 6') || grade.includes('Grade 7')) {
                subjects = upperPrimarySubjects;
                maxScore = 60;
            } else {
                subjects = secondarySubjects;
                maxScore = 100;
            }
            
            subjectInputs.innerHTML = '';
            subjects.forEach(subject => {
                const subjectCard = document.createElement('div');
                subjectCard.className = 'subject-card';
                subjectCard.innerHTML = `
                    <label for="score-${subject.toLowerCase().replace(/\s+/g, '-')}">${subject}:</label>
                    <input type="number" id="score-${subject.toLowerCase().replace(/\s+/g, '-')}" name="scores[${subject}]" min="0" max="${maxScore}" placeholder="Enter score (0-${maxScore})" required>
                `;
                subjectInputs.appendChild(subjectCard);
            });
        }
        
        // Initialize subject inputs when grade changes
        document.getElementById('student-grade').addEventListener('change', generateSubjectInputs);
        
        // Initialize subject inputs on page load
        window.onload = function() {
            generateSubjectInputs();
        };
        
        // Print Student ID function
        function printStudentID(studentId) {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Student ID - ${studentId}</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
                        .id-card { border: 2px solid #009739; padding: 20px; border-radius: 10px; max-width: 400px; margin: 0 auto; }
                        .header { color: #009739; margin-bottom: 20px; }
                        .student-photo { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 10px auto; border: 2px solid #ef6000; }
                        .student-info { text-align: left; margin: 20px 0; }
                        .barcode { margin-top: 20px; }
                    </style>
                </head>
                <body>
                    <div class="id-card">
                        <div class="header">
                            <h2>Ministry of Education</h2>
                            <h3>Republic of Zambia</h3>
                            <h4>${document.getElementById('header-school-name').textContent}</h4>
                        </div>
                        <div class="student-photo" style="background: #ccc; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="font-size: 40px; color: #666;"></i>
                        </div>
                        <div class="student-info">
                            <p><strong>Student ID:</strong> ${studentId}</p>
                            <p><strong>Name:</strong> ${document.querySelector('#student-id-display div:nth-child(2)').textContent.replace('Student Name: ', '')}</p>
                            <p><strong>Class:</strong> ${document.querySelector('#student-id-display div:nth-child(3)').textContent.replace('Class: ', '')}</p>
                            <p><strong>Valid Until:</strong> ${new Date().getFullYear() + 1}-12-31</p>
                        </div>
                        <div class="barcode">
                            <small>ID: ${studentId}</small>
                        </div>
                    </div>
                    <script>
                        window.onload = function() {
                            window.print();
                        };
                    <\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }
        
        // AJAX functions for delete operations
        function deleteSchool(schoolId) {
            if (confirm('Are you sure you want to delete this school? This will also delete all associated data.')) {
                fetch('manage_school.php?action=delete&id=' + schoolId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('School deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting school: ' + data.message);
                        }
                    });
            }
        }
        
        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch('manage_user.php?action=delete&id=' + userId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('User deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting user: ' + data.message);
                        }
                    });
            }
        }
        
        function deleteStudent(studentId) {
            if (confirm('Are you sure you want to delete this student?')) {
                fetch('manage_student.php?action=delete&id=' + studentId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Student deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting student: ' + data.message);
                        }
                    });
            }
        }
        
        function editStudent(studentId) {
            // This would open a modal or redirect to an edit page
            alert('Edit functionality for student ID: ' + studentId + ' would open here');
            // In a full implementation, this would load the student data into a form for editing
        }
        
        function initiateTransfer(studentId) {
            document.getElementById('transfer-student').value = studentId;
            showSection('transfer-section');
        }
    </script>
</body>
</html>

<?php
// PHP Helper Functions
function initializeDefaultData($db) {
    // Check if default data exists, if not, create it
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM schools");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] == 0) {
        // Insert default schools and users (already in SQL file)
    }
}

function getStudentCount($db, $user, $school) {
    if ($user['role'] == 'superadmin') {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM students");
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM students WHERE school_id = ?");
        $stmt->execute([$school['id']]);
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

function getTeacherCount($db, $user, $school) {
    if ($user['role'] == 'superadmin') {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE role IN ('teacher', 'staff')");
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE school_id = ? AND role IN ('teacher', 'staff')");
        $stmt->execute([$school['id']]);
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

function getPassRate($db, $user, $school) {
    if ($user['role'] == 'superadmin') {
        $stmt = $db->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN score >= 40 THEN 1 ELSE 0 END) as passed FROM results");
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN score >= 40 THEN 1 ELSE 0 END) as passed FROM results WHERE school_id = ?");
        $stmt->execute([$school['id']]);
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['total'] > 0) {
        return round(($result['passed'] / $result['total']) * 100, 2);
    }
    return 0;
}

function getDistinctionCount($db, $user, $school) {
    if ($user['role'] == 'superadmin') {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM results WHERE score >= 70");
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM results WHERE school_id = ? AND score >= 70");
        $stmt->execute([$school['id']]);
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

function getRecentActivities($db, $user, $school) {
    $activities = '';
    
    if ($user['role'] != 'superadmin') {
        // Get recent student registrations
        $stmt = $db->prepare("SELECT name, registered_at FROM students WHERE school_id = ? ORDER BY registered_at DESC LIMIT 3");
        $stmt->execute([$school['id']]);
        
        while ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activities .= "<li style='padding: 10px; border-bottom: 1px solid #eee;'><i class='fas fa-user-plus text-success'></i> New student registered: {$student['name']} - " . date('M j, Y', strtotime($student['registered_at'])) . "</li>";
        }
        
        // Get recent results
        $stmt = $db->prepare("SELECT s.name, r.created_at FROM results r JOIN students s ON r.student_id = s.id WHERE r.school_id = ? ORDER BY r.created_at DESC LIMIT 2");
        $stmt->execute([$school['id']]);
        
        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $activities .= "<li style='padding: 10px; border-bottom: 1px solid #eee;'><i class='fas fa-chart-bar text-info'></i> Results updated for: {$result['name']} - " . date('M j, Y', strtotime($result['created_at'])) . "</li>";
        }
    }
    
    return $activities;
}
?>
