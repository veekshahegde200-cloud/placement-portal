<?php
session_start();

// Admin credentials
$predefined_username = "admin";
$predefined_password = "admin123";

// DB connection
$conn = new mysqli("localhost", "root", "", "placement_cell");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Logout
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Login check
if (isset($_POST['login'])) {
    if ($_POST['username'] === $predefined_username && $_POST['password'] === $predefined_password) {
        $_SESSION['username'] = $_POST['username'];
        header("Location: admin.php");
        exit();
    } else {
        $error_message = "Invalid Username or Password.";
    }
}

// Stats queries
$pending_recruiters = $conn->query("SELECT COUNT(*) as count FROM company_table WHERE status='pending'")->fetch_assoc()['count'];
$pending_jobs = $conn->query("SELECT COUNT(*) as count FROM job_postings WHERE status='pending'")->fetch_assoc()['count'];
$feedback_count = $conn->query("SELECT COUNT(*) as count FROM feedback")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Placement Portal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f8; }

        .header {
            background-color: #2c3e50;
            padding: 30px;
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
        }
		header {
    display: flex;
    justify-content: space-between; /* Distribute items across the header */
    align-items: center;
    padding: 10px 30px;
    background-color: #333;
	color: white;
}

 header .nav {
    font-size: 24px;
    color: white;
}

header nav ul {
    display: flex;
    list-style: none;
	color:white;
}

header nav ul li {
    margin-right: 20px;
	color:white;
}

header .admin-login a {
    color: white;
    font-size: 16px;
    text-decoration: none;
	color:white;
}


        .nav {
            background-color: #34495e;
            color: blue;
            width: 220px;
            min-height: calc(100vh - 80px);
            float: left;
			font-size:16px;
        }

        .nav a {
            display: block;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            border-bottom: 1px solid #2c3e50;
        }

        .nav a:hover {
            background-color: #1abc9c;
        }

        .nav form {
            text-align: center;
            margin-top: 20px;
        }

        .nav input[type="submit"] {
            background-color: #e74c3c;
            border: none;
            color: white;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: bold;
            border-radius: 4px;
        }

        .main-content {
            margin-left: 220px;
            padding: 30px;
        }

        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 6px solid #2980b9;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #333;
        }

        .footer {
            clear: both;
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        /* Login style (only for when admin not logged in) */
        .login-container {
            display: flex;
            height: 100vh;
        }

        .login-left {
            width: 50%;
            background-color: #34495e;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            font-weight: bold;
        }

        .login-right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f9f9f9;
        }

        .login-box {
            width: 80%;
            max-width: 400px;
            padding: 30px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .login-box input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-box input[type="submit"]:hover {
            background-color: #1abc9c;
        }

        .error-message {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['username'])): ?>
    <!-- Admin Login Page -->
    <div class="login-container">
        <div class="login-left">
            Admin Panel Login
        </div>
        <div class="login-right">
            <div class="login-box">
                <h2>Admin Login</h2>
                <?php if (isset($error_message)) echo "<div class='error-message'>$error_message</div>"; ?>
                <form method="post" action="">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="submit" name="login" value="Login">
                </form>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Admin Dashboard -->
    <!--<div class="header">Placement Portal - Admin Dashboard</div>-->
    <header>
	<p><b> Placment Portal-Admin Dashboard</b></p>
    <nav>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact</a></li>
            <!-- Other links -->
        </ul>
    </nav>
    <!--<div class="admin-login">
        <a href="admin_login.php">Admin Login</a>
    </div> -->
</header>
    <div class="nav">
        <a href="user_approval.php">Recruiter Registration Approval</a>
        <a href="#">Job Posting Approval</a>
        <a href="#">Feedback</a>
        <form method="post">
            <input type="submit" name="logout" value="Logout">
        </form>
    </div>

    <div class="main-content">
        <h2>Placement Cell Statistics</h2>

        <div class="card">
            <h3>Pending Recruiter Approvals: <?php echo $pending_recruiters; ?></h3>
        </div>

        <div class="card">
            <h3>Pending Job Postings: <?php echo $pending_jobs; ?></h3>
        </div>

        <div class="card">
            <h3>Total Feedback Received: <?php echo $feedback_count; ?></h3>
        </div>
    </div>

    <div class="footer">
        &copy; <?php echo date("Y"); ?> BHANDARKARS' Arts and Science College - Placement Portal. All rights reserved.
    </div>
<?php endif; ?>

</body>
</html>
