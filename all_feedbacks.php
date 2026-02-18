<?php
include("db_connection.php");

$result = $conn->query("SELECT * FROM feedback");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Feedback</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f9f9f9;
        }
		 header {
            background-color: #2c3e50;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #2f3640;
            color: white;
        }
        a.view-btn {
            padding: 6px 12px;
            background-color: #4c6ef5;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.view-btn:hover {
            background-color: #44bd32;
        }
		.footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<header>
    <h1>Placement Portal - Feedback Details</h1>
    <nav>
        <a href="admin.php">Home</a>
        <a href="admin.php">Dashboard</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<h2 style="text-align:center;">All Student Feedbacks</h2>

<table>
    <tr>
        <th>Feedback ID</th>
        <th>Student ID</th>
        <th>Submitted At</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo $row['submitted_at']; ?></td>
            <td>
              <!--  <a class="view-btn" href="view_feedback.php?id=">View Feedback</a>-->
			  <a href="view_feedback.php?id=<?= $row['id'] ?>">View Feedback</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<div class="footer">
    &copy; <?= date("Y") ?> BHANDARKARS' Arts and Science College - Placement Portal. All rights reserved.
</div>

</body>
</html>
