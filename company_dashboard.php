<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['company_username'])) {
    header("Location: company_login.php");
    exit();
}

$username = $_SESSION['company_username'];

// Fetch company info based on session username (email)
$query = mysqli_query($conn, "SELECT * FROM company_table WHERE email='$username'");
$user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #edf0f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #1c1c1c;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar {
            width: 230px;
            background-color: #fff;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #5a2bb7;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #f2f2f2;
        }
        .main {
            margin-left: 230px;
            padding: 30px;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 25px;
            margin-bottom: 20px;
        }
        .card h3 {
            margin-top: 0;
        }
        footer {
            text-align: center;
            padding: 10px;
            background-color: #1c1c1c;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Placement Portal</h2>
        <div>
            <a href="company_dashboard.php" style="color:white; margin-right: 20px;">Dashboard</a>
            <a href="post_drive.php" style="color:white; margin-right: 20px;">Post Drive</a>
            <a href="logout.php" style="color:white;">Log Out</a>
        </div>
    </div>

    <div class="sidebar">
        <h3 style="padding: 0 20px;">Welcome <b><?php echo strtoupper($user['designation'] ?? 'Recruiter'); ?></b></h3>
        <a href="company_profile.php">Recruiter's Profile Management</a>
        <a href="job_posting_manage.php">Job Posting Management</a>
        <a href="resume_access.php">Resume Access</a>
        <a href="company_logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="card">
            <h3>Overview</h3>
            <p>In this dashboard, you can update your company profile, post and manage jobs, and access student resumes.</p>
            <div style="display: flex; gap: 30px;">
                <div style="background: #ffeaea; padding: 20px; border-radius: 10px;">
                    <h4>Jobs Posted</h4>
                    <p>
                        <?php
                        $jobs = mysqli_query($conn, "SELECT COUNT(*) AS total_jobs FROM job_postings WHERE company_email='$username'");
                        $data = mysqli_fetch_assoc($jobs);
                        echo $data['totals'] ?? 0;
                        ?>
                    </p>
                </div>
                <div style="background: #eaffea; padding: 20px; border-radius: 10px;">
                    <h4>Applications Received</h4>
                    <p>
                        <?php
                        $apps = mysqli_query($conn, "SELECT COUNT(*) AS total FROM job_applications WHERE student_id='$username'");
                        $data = mysqli_fetch_assoc($apps);
                        echo $data['total'] ?? 0;
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?php echo date("Y"); ?> Placement Portal. All rights reserved.
    </footer>
</body>
</html>
