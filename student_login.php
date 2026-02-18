<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'placement_cell');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// When login form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Get student record by email
    $sql = "SELECT * FROM registration_table WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);

    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {
            $_SESSION['student_email'] = $email;
			$_SESSION['student_id'] = $row['id'];
            echo "<script>alert('Login successful!'); window.location.href='student_dashboard.php';</script>";
        } else {
            echo "<script>alert('Incorrect password.');</script>";
        }
    } else {
        echo "<script>alert('Student not found. Please register first.');</script>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: Arial;
            background-color: #e9f2f9;
            padding: 40px;
        }
        form {
            max-width: 400px;
            margin: auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 15px;
            padding: 12px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
        }
        footer {
			background-color: #34424b;
            text-align: center;
            margin-top: 455px;
            font-size: 15px;
            color: #777;
			padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
			width: 100%;
			position: absolute;
			left: 0;
			right: 10px;
        }
        footer .social-icons {
            margin-left: 20px;
			display: flex;
			justify-content: flex-start;
			
        }
        footer .social-icons a {
            margin: 0 5px;
            color: #0077cc;
            font-size: 15px;
            text-decoration: none;
			margin: 0 5px;
            transition: color 0.3s;
        }
        footer .social-icons a:hover {
            color: #005fa3;
        }
    </style>
</head>
<body>

<h2 style="text-align: center;">Student Login</h2>
<form method="POST" action="">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<footer>
    <p>&copy; 2025 Copyright Code Empire. All Rights Reserved.</p>
    <div class="social-icons">
        <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
        <a href="https://www.twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://www.linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
    </div>
</footer>

</body>
</html>
