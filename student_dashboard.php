<?php
session_start();
include("db_connection.php"); // Make sure this file contains correct DB connection

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$query = "SELECT * FROM registration_table WHERE id = '$student_id'";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

// Fetch available jobs
$jobs = mysqli_query($conn, "SELECT * FROM job_postings WHERE status = 'approved'");

// Fetch applied jobs
$applications = mysqli_query($conn, "SELECT jp.*, a.applied_at FROM job_postings jp JOIN job_applications a ON jp.id = a.job_id WHERE a.student_id = '$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - Placement Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f2f5fa;
            color: #333;
        }

        header {
            background-color: #1d2939;
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin-left: 20px;
        }

        nav a {
            color: #9ec2ff;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 500;
        }

        nav a:hover {
            color: #fff;
        }

        aside {
            width: 250px;
            background-color: #fff;
            padding: 20px;
            float: left;
            height: 100vh;
            border-right: 1px solid #ddd;
        }

        aside h3 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        aside ul {
            list-style-type: none;
        }

        aside ul li {
            margin: 15px 0;
        }

        aside ul li a {
            text-decoration: none;
            color: #6b1ea3;
            font-weight: 500;
        }

        aside ul li a:hover {
            color: #9d39e0;
        }

        main {
            margin-left: 270px;
            padding: 30px;
        }

        main section {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        h3 {
            margin-bottom: 15px;
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #eaf3ff;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        button {
            padding: 8px 15px;
            background-color: #4c6ef5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #3b5bdb;
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: #fff;
            border-top: 1px solid #ddd;
            position: relative;
            clear: both;
        }
    </style>
</head>
<body>
    <header>
        <h2>Placement Portal</h2>
        <nav>
            <a href="#">Dashboard</a>
            <a href="upload_resume.php">Upload Resume</a>
            <a href="feedback.php">Feedback</a>
            <a href="student_login.php">Logout</a>
        </nav>
    </header>

    <aside>
        <h3>Welcome <?= ucfirst($student['first_name']) . " " . ucfirst($student['last_name']); ?></h3>
        <ul>
            <li><a href="edit_profile.php">Edit Profile</a></li>
            <li><a href="#jobs">Job Search</a></li>
            <li><a href="#applied">My Applications</a></li>
            <li><a href="feedback.php">Submit Feedback</a></li>
        </ul>
    </aside>

    <main>
        <section id="jobs">
            <h3>Available Jobs</h3>
            <table>
                <tr><th>Company</th><th>Role</th><th>Location</th><th>Action</th></tr>
                <?php if (mysqli_num_rows($jobs) > 0): ?>
                    <?php while ($job = mysqli_fetch_assoc($jobs)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($job['company_name']) ?></td>
                            <td><?= htmlspecialchars($job['job_role']) ?></td>
                            <td><?= htmlspecialchars($job['location']) ?></td>
                            <td>
                                <form method="post" action="apply_job.php">
                                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                    <button type="submit">Apply</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                <?php else: ?>
                    <tr><td colspan="4">No job postings available at the moment.</td></tr>
                <?php endif; ?>
            </table>
        </section>

        <section id="applied">
            <h3>Applied Jobs</h3>
            <table>
                <tr><th>Company</th><th>Role</th><th>Applied On</th></tr>
                <?php if (mysqli_num_rows($applications) > 0): ?>
                    <?php while ($app = mysqli_fetch_assoc($applications)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($app['company_name']) ?></td>
                            <td><?= htmlspecialchars($app['job_role']) ?></td>
                            <td><?= htmlspecialchars($app['applied_at']) ?></td>
                        </tr>
                    <?php } ?>
                <?php else: ?>
                    <tr><td colspan="3">You haven’t applied to any jobs yet.</td></tr>
                <?php endif; ?>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Placement Portal</p>
    </footer>
</body>
</html>
