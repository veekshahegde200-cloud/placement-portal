<?php
session_start();
include("db_connection.php");

$error = ''; // Variable to store error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs to prevent SQL Injection
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $company_password = $_POST['company_password'];

    // Query to fetch the company based on email
    $query = "SELECT * FROM company_table WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify the password using password_verify function for secure password checking
        if (password_verify($company_password, $row['company_password'])) {
            // Set session variables on successful login
            $_SESSION['company_username'] = $row['username'];
            $_SESSION['company_email'] = $row['email']; // Store email in session as well

            // Redirect to the company dashboard
            header("Location: company_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password!"; // Password mismatch
        }
    } else {
        $error = "Company not found!"; // No company found with the provided email
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Login</title>
    <style>
        body {
            background-color: #f2f4f8;
            font-family: Arial, sans-serif;
        }
        .header, .footer {
            background-color: #1c1c1c;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .login-container {
            width: 400px;
            margin: 70px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            padding: 30px;
        }
        .login-container h2 {
            text-align: center;
            color: #333;
        }
        .login-container input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .login-container button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #5a2bb7;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .error {
            color: red;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Placement Portal - Company Login</h1>
</div>

<div class="login-container">
    <h2>Login</h2>
    <form method="POST" action="company_login.php">
        <input type="email" name="email" placeholder="Company Email" required>
        <input type="password" name="company_password" placeholder="Company Password" required>
        <button type="submit">Login</button>

        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
    </form>
</div>

<div class="footer">
    <p>&copy; 2025 BHANDARKARS Arts and Science College - Placement Portal</p>
</div>

</body>
</html>
