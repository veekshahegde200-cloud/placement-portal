<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'placement_cell');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if company is logged in
if (!isset($_SESSION['company_email'])) {
    die("Invalid request. Company email not provided.");
}

$company_email = $_SESSION['company_email'];  // Get the logged-in company's email

// Fetch company profile data from the database
$sql = "SELECT * FROM company_table WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $company_email);
$stmt->execute();
$result = $stmt->get_result();
$company_data = $result->fetch_assoc();

if (!$company_data) {
    die("Company profile not found.");
}

// Handle form submission for updating profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $designation = $_POST['designation'];
    $phone_number = $_POST['phone_number'];
    $website = $_POST['website'];
    $roles_responsibility = $_POST['roles_responsibility'];
    $country = $_POST['country'];
    $profile_picture = $_FILES['profile_picture']['name'];

    // Handle profile picture upload
    if ($profile_picture) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($profile_picture);
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
    } else {
        $target_file = $company_data['profile_picture'];  // Keep existing profile picture if not updated
    }

    // Update the company profile data in the database
    $update_sql = "UPDATE company_table SET 
                    full_name=?, designation=?, phone_number=?, website=?, 
                    roles_responsibility=?, country=?, profile_picture=? 
                    WHERE email=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssssss", $full_name, $designation, $phone_number, $website, 
                     $roles_responsibility, $country, $target_file, $company_email);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully.'); window.location.href='company_dashboard.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Company Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"], input[type="file"], textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #5a2bb7;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #4a1d91;
        }

        .error {
            color: red;
            text-align: center;
        }

    </style>
</head>
<body>

<div class="header">
    <h1>Company Profile Management</h1>
</div>

<div class="container">
    <h2>Manage Your Profile</h2>

    <!-- Profile update form -->
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" value="<?= htmlspecialchars($company_data['full_name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="designation">Designation:</label>
            <input type="text" name="designation" id="designation" value="<?= htmlspecialchars($company_data['designation']) ?>" required>
        </div>

        <div class="form-group">
            <label for="phone_number">Phone Number:</label>
            <input type="text" name="phone_number" id="phone_number" value="<?= htmlspecialchars($company_data['phone_number']) ?>" required>
        </div>

        <div class="form-group">
            <label for="website">Website:</label>
            <input type="text" name="website" id="website" value="<?= htmlspecialchars($company_data['website']) ?>" required>
        </div>

        <div class="form-group">
            <label for="roles_responsibility">Roles & Responsibilities:</label>
            <textarea name="roles_responsibility" id="roles_responsibility" required><?= htmlspecialchars($company_data['roles_responsibility']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="country">Country:</label>
            <input type="text" name="country" id="country" value="<?= htmlspecialchars($company_data['country']) ?>" required>
        </div>

        <div class="form-group">
            <label for="profile_picture">Profile Picture (optional):</label>
            <input type="file" name="profile_picture" id="profile_picture">
        </div>

        <button type="submit">Update Profile</button>
    </form>
</div>

<div class="footer">
    <p>&copy; 2025 BHANDARKARS Arts and Science College - Placement Portal</p>
</div>

</body>
</html>
