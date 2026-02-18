<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1) Connect to MySQL
    $conn = new mysqli('localhost', 'root', '', 'placement_cell');

    // 2) Check connection
    if ($conn->connect_error) {
        error_log("DB Error: " . $conn->connect_error);
        die("Database connection failed. Please try again later.");
    }

    // 3) Resume upload
    $resume_path = "";
    if (!empty($_FILES['resume']['name'])) {
        $targetDir = "uploads/";

        // Create uploads folder if not exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Check file type is PDF
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $_FILES['resume']['tmp_name']);
        finfo_close($finfo);

        if ($file_type !== 'application/pdf') {
            echo "<script>alert('Only PDF files are allowed for resume.');</script>";
            exit;
        }

        $filename = basename($_FILES['resume']['name']);
        $resume_path = $targetDir . uniqid() . "_" . $filename;

        if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path)) {
            echo "<script>alert('Resume upload failed. Please try again.');</script>";
            exit;
        }
    }

    // 4) Get and sanitize form data
    $first_name      = $_POST['first_name'] ?? '';
    $last_name       = $_POST['last_name'] ?? '';
    $email           = $_POST['email'] ?? '';
    $password    = $_POST['password'] ?? '';
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $address         = $_POST['address'] ?? '';
    $city            = $_POST['city'] ?? '';
    $state           = $_POST['state'] ?? '';
    $contact_number  = $_POST['contact_number'] ?? '';
    $qualification   = $_POST['qualification'] ?? '';
    $stream          = $_POST['stream'] ?? '';
    $passing_year    = $_POST['passing_year'] ?? '';
    $dob             = $_POST['dob'] ?? '';
    $age             = $_POST['age'] ?? '';
    $designation     = $_POST['designation'] ?? '';
    $skill           = $_POST['skill'] ?? '';
    $about_me         = $_POST['aboutme'] ?? '';
    $hobby           = $_POST['hobby'] ?? '';
    $ug_marks        = $_POST['ug_marks'] ?? 0;
    $pg_marks        = $_POST['pg_marks'] ?? 0;

    // 5) Check if email already exists
    $check_sql = "SELECT email FROM registration_table WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Registration failed: This email is already registered.');</script>";
    } else {
        // 6) Insert new user
        $insert_sql = "INSERT INTO registration_table 
        (first_name, last_name, email, address, city, state, contact_number, qualification, stream, passing_year, dob, age, designation, resume_path, skill, about_me, hobby, UG_marks, PG_marks, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param(
            "ssssssssssssssssssss", 
            $first_name, $last_name, $email, $address, $city, $state, $contact_number,
            $qualification, $stream, $passing_year, $dob, $age, $designation,
            $resume_path, $skill, $about_me, $hobby, $ug_marks, $pg_marks, $password_hashed
        );

        if ($stmt->execute()) {
            echo "<script>
                alert('Registration successful!');
                window.location.href = 'placementcell.html';
            </script>";
        } else {
            echo "<script>alert('Registration failed. Please try again.');</script>";
        }

        $stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>BHANDARKARS ARTS AND SCIENCE PLACEMENT CELL</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
        form {
            max-width: 600px;
            margin: 30px auto;
            text-align: left;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
        }
        label {
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            margin: 5px 0 15px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .btn {
            background: #00bcd4;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
            cursor: pointer;
        }
         footer {
             background-color: #34424b;
             color: white;
             padding: 20px;
             display: flex;
             justify-content: space-between;
             align-items: center;
             flex-wrap: wrap;
        }

        footer .social-icons a {
            color: blue;
            margin: 0 8px;
            text-decoration: none;
            margin: 0 5px;
            transition: color 0.3s;
        }

        footer .social-icons i {
            font-size: 20px;
        }
        .social-icons a:hover {
           color: #00aaff; 
        }
    </style>
</head>
<body>
<!--<div class="navbar">
    <div class="navbar-left">
        <img src="img/JF3OUvgk_400x400.jpg" alt="BHANDARKARS PLACEMENT CELL" style="height: 80px;">
    </div>-->
   
<div style="background-color: white; padding: 20px 0; text-align: center; color: white; font-size: 24px;">
    <!--<span style="float: left; margin-left: 20px; font-weight: bold;">Placement Portal</span>-->
	<img src="img/JF3OUvgk_400x400.jpg" alt="BHANDARKARS PLACEMENT CELL" style="height: 50px; margin-left: 20px; float: left; ">
    <div style="float: right; margin-right: 30px;">
        <a href="placementcell.html" style="color: black; margin-right: 20px; text-decoration: none; font-size: 16px;">Home</a>
        <a href="placementcell.html" style="color: black; margin-right: 20px; text-decoration: none;  font-size: 16px;">Login</a>
        <a href="contact.html" style="color: black; text-decoration: none;  font-size: 16px;">Contact</a>
		<a href="faq.html" style="color: white; background-color: #00a8c8; padding: 10px 15px;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
           box-shadow: 0px 3px 6px rgba(0,0,0,0.15);
           transition: background-color 0.3s;  font-size: 16px; ">FAQ</a>
    </div>
    <div style="clear: both;"></div>
</div>
<h2>Student Registration</h2>
<form action="student_register.php" method="POST" enctype="multipart/form-data">
    <label>First Name:</label>
    <input type="text" name="first_name" required>

    <label>Last Name:</label>
    <input type="text" name="last_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Address:</label>
    <textarea name="address" required></textarea>

    <label>City:</label>
    <input type="text" name="city" required>

    <label>State:</label>
    <input type="text" name="state" required>

    <label>Contact Number:</label>
    <input type="text" name="contact_number" required>

    <label>Qualification:</label>
    <input type="text" name="qualification" required>

    <label>Stream:</label>
    <input type="text" name="stream" required>

    <label>Passing Year:</label>
    <input type="number" name="passing_year" required>

    <label>Date of Birth:</label>
    <input type="date" name="dob" required>

    <label>Age:</label>
    <input type="number" name="age" required>

    <label>Designation:</label>
    <input type="text" name="designation" required>

    <label>Resume (PDF only):</label>
    <input type="file" name="resume" accept=".pdf" required>

    <label>Skill:</label>
    <input type="text" name="skill" required>

    <label>About Me:</label>
    <textarea name="aboutme" required></textarea>

    <label>Hobby:</label>
    <input type="text" name="hobby" required>

    <label>UG Marks (%):</label>
    <input type="number" name="ug_marks" step="0.01" required>

    <label>PG Marks (%):</label>
    <input type="number" name="pg_marks" step="0.01">

    <button type="submit" class="btn">Register</button>
</form>
<footer>
    <p>© Copyright Code Empire. All rights reserved.</p>
   <div class="social-icons">
    <a href="student_register.php"><i class="fab fa-facebook-square"></i></a>
    <a href="student_register.php"><i class="fab fa-twitter-square"></i></a>
    <a href="student_register.php"><i class="fab fa-instagram-square"></i></a>
    <a href="student_register.php"><i class="fab fa-linkedin"></i></a>
  </div>
</footer>

</body>
</html>
