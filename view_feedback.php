<?php
session_start();
include("db_connection.php");

if (!isset($_GET['id'])) {
    echo "No feedback ID provided";
    exit();
}

$feedback_id = intval($_GET['id']); // Sanitize the ID

// Fetch feedback along with student name
$sql = "SELECT f.feedback_text, f.submitted_at, s.first_name, s.last_name 
        FROM feedback f 
        JOIN registration_table s ON f.student_id = s.id 
        WHERE f.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $feedback_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Feedback not found.";
    exit();
}

$feedback = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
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

        .container {
            max-width: 800px;
            background: white;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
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

        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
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

<div class="container">
    <h2>Feedback from <?= htmlspecialchars($feedback['first_name'] . ' ' . $feedback['last_name']) ?></h2>
    <p><strong>Submitted on:</strong> <?= htmlspecialchars($feedback['submitted_at']) ?></p>
    <p><?= nl2br(htmlspecialchars($feedback['feedback_text'])) ?></p>
    <a class="back" href="all_feedbacks.php">← Back to All Feedbacks</a>
</div>

<div class="footer">
    &copy; <?= date("Y") ?> BHANDARKARS' Arts and Science College - Placement Portal. All rights reserved.
</div>

</body>
</html>
