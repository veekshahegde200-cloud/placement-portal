<?php
include("db_connection.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $designation = trim($_POST['designation']);
    $website = trim($_POST['website']);
    $email = trim($_POST['email']);
    $raw_password = $_POST['company_password'];
    $confirm_password = $_POST['confirm_password'];
    $phone_number = trim($_POST['phone_number']);
    $country = trim($_POST['country']);
    $roles = trim($_POST['roles_responsibility']);
    $status = 'Pending';
    $company_password = password_hash($raw_password, PASSWORD_BCRYPT);
    $registration_date = date("Y-m-d H:i:s");

    // Password match check
    if ($raw_password !== $confirm_password) {
        $message = "❌ Passwords do not match.";
    }
    // Phone number validation
    elseif (!is_numeric($phone_number)) {
        $message = "❌ Phone number must be numeric.";
    }
    // Profile picture validation
    else {
        $target_dir = "uploads/company/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $profile_pic_name = basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . time() . "_" . $profile_pic_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
            $message = "❌ Only JPG, JPEG, PNG files are allowed.";
        } elseif ($_FILES["profile_picture"]["size"] > 2 * 1024 * 1024) {
            $message = "❌ Profile picture must be less than 2MB.";
        } elseif (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {

            // Check for existing email
            $check = $conn->prepare("SELECT id FROM company_table WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $message = "❌ This email is already registered.";
            } else {
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO company_table 
                    (full_name, designation, website, email, company_password, phone_number, country, roles_responsibility, profile_picture, status, registration_date) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssssss", $full_name, $designation, $website, $email, $company_password, $phone_number, $country, $roles, $target_file, $status, $registration_date);

                if ($stmt->execute()) {
                    $message = "✅ Company registered successfully. Awaiting admin approval.";
                } else {
                    $message = "❌ Error registering company.";
                }
            }
        } else {
            $message = "❌ Error uploading profile picture.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Company Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #007bff;
            padding: 15px;
            text-align: center;
        }

        .navbar a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 700px;
            background: white;
            margin: 40px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #007bff;
        }

        form label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        form textarea {
            resize: vertical;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }

        .message {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
            color: green;
        }

        .error {
            color: red;
        }

        footer {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="company_dashboard.php">Dashboard</a>
    <a href="contact.php">Contact</a>
</div>

<div class="container">
    <h2>Company Registration</h2>

    <form method="POST" action="" enctype="multipart/form-data">
        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Designation</label>
        <input type="text" name="designation" required>

        <label>Company Website</label>
        <input type="url" name="website" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="company_password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <label>Phone Number</label>
        <input type="text" name="phone_number" required>

        <label>Country</label>
        <input type="text" name="country" required>

        <label>Roles and Responsibilities</label>
        <textarea name="roles_responsibility" rows="4" required></textarea>

        <label>Upload Profile Picture</label>
        <input type="file" name="profile_picture" accept="image/*" required>

        <button type="submit">Register</button>
    </form>

    <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
</div>

<footer>
    &copy; <?= date("Y") ?> BHANDARKARS Placement Portal | All rights reserved.
</footer>

</body>
</html>
