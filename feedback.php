<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feedback_text = trim($_POST['feedback_text']);

    if (empty($feedback_text)) {
        $message = "Feedback cannot be empty.";
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (student_id, feedback_text) VALUES (?, ?)");
        $stmt->bind_param("is", $student_id, $feedback_text);
        if ($stmt->execute()) {
            $message = "Thank you for your feedback!";
        } else {
            $message = "Error submitting feedback.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 40px;
        }

        .container {
            width: 50%;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            margin: auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            resize: vertical;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 10px 20px;
            margin-top: 15px;
            background-color: #4c6ef5;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .message {
            margin-top: 20px;
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
        }

        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #4c6ef5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Submit Feedback</h2>
        <form method="POST" action="">
            <label for="feedback_text">Your Feedback:</label><br>
            <textarea name="feedback_text" id="feedback_text" required></textarea><br>
            <button type="submit">Submit</button>
        </form>
        <?php if ($message): ?>
            <p class="message <?= strpos($message, 'Error') !== false ? 'error' : '' ?>"><?= $message ?></p>
        <?php endif; ?>
        <a class="back" href="student_dashboard.php">← Back to Dashboard</a>
    </div>
</body>
</html>
