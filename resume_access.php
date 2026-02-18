<?php
session_start();
include("db_connection.php");

// Fetch all student resumes
$sql = "SELECT first_name, email, resume_path FROM registration_table WHERE resume_path IS NOT NULL AND resume_path != ''";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resume Access</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .header, .footer {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            margin: 30px auto;
            width: 80%;
            background-color: white;
            padding: 20px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        a.download-btn {
            color: #fff;
            background-color: #3498db;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
        }
        a.download-btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Placement Portal - Resume Access</h1>
</div>

<div class="container">
    <h2>Student Resumes</h2>
    <table>
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Resume</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= htmlspecialchars($row['first_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <a class="download-btn" href="<?= htmlspecialchars($row['resume_path']) ?>" target="_blank">View</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<div class="footer">
    &copy; 2025 BHANDARKARS Arts and Science College - Placement Portal
</div>

</body>
</html>
