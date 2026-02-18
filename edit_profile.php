<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'placement_cell');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check session
if (!isset($_SESSION['student_email'])) {
    die("Invalid request. Email not provided.");
}
$email = $_SESSION['student_email'];

// Fetch student data
$sql = "SELECT * FROM registration_table WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Student not found.");
}

// If POST: Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check contact number length
    $contact = $_POST['contact_number'];
    if (!preg_match("/^[0-9]{10}$/", $contact)) {
        echo "<script>alert('Contact number must be exactly 10 digits.'); window.history.back();</script>";
        exit;
    }

    // Resume upload (mandatory)
    if (empty($_FILES['resume']['name'])) {
        echo "<script>alert('Resume is required. Please upload a PDF.'); window.history.back();</script>";
        exit;
    }

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $file_type = finfo_file($finfo, $_FILES['resume']['tmp_name']);
    finfo_close($finfo);

    if ($file_type !== 'application/pdf') {
        echo "<script>alert('Only PDF files are allowed for resume.'); window.history.back();</script>";
        exit;
    }

    $filename = basename($_FILES['resume']['name']);
    $resume_path = $targetDir . uniqid() . "_" . $filename;
    move_uploaded_file($_FILES['resume']['tmp_name'], $resume_path);

    // Sanitize input
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $address    = $_POST['address'];
    $city       = $_POST['city'];
    $state      = $_POST['state'];
	$contact_number  = $_POST['contact_number'];
    $qualification = $_POST['qualification'];
    $stream     = $_POST['stream'];
    $passing    = $_POST['passing_year'];
    $dob        = $_POST['dob'];
    $age        = $_POST['age'];
    $designation = $_POST['designation'];
    $skill      = $_POST['skill'];
    $aboutme    = $_POST['aboutme'];
    $hobby      = $_POST['hobby'];
    $ug_marks   = $_POST['ug_marks'];
    $pg_marks   = $_POST['pg_marks'];

    // Update DB
    $update_sql = "UPDATE registration_table SET 
        first_name=?, last_name=?, address=?, city=?, state=?, contact_number=?, 
        qualification=?, stream=?, passing_year=?, dob=?, age=?, designation=?, 
        resume_path=?, skill=?, about_me=?, hobby=?, UG_marks=?, PG_marks=? 
        WHERE email=?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssssssssssssssss", 
        $first_name, $last_name, $address, $city, $state, $contact_number, 
        $qualification, $stream, $passing, $dob, $age, $designation, 
        $resume_path, $skill, $aboutme, $hobby, $ug_marks, $pg_marks, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully.'); window.location.href='student_dashboard.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        form {
            max-width: 600px;
            margin: 30px auto;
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
            font-weight: bold;
            cursor: pointer;
        }
    </style>
    <script>
        function validateForm() {
            const contact = document.forms["editForm"]["contact_number"].value;
            if (!/^\d{10}$/.test(contact)) {
                alert("Contact number must be exactly 10 digits.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<h2 style="text-align:center;">Edit Profile</h2>
<form name="editForm" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($data['first_name']) ?>" required>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($data['last_name']) ?>" required>

    <label>Address:</label>
    <textarea name="address" required><?= htmlspecialchars($data['address']) ?></textarea>

    <label>City:</label>
    <input type="text" name="city" value="<?= htmlspecialchars($data['city']) ?>" required>

    <label>State:</label>
    <input type="text" name="state" value="<?= htmlspecialchars($data['state']) ?>" required>

    <label>Contact Number:</label>
    <input type="text" name="contact_number" value="<?= htmlspecialchars($data['contact_number']) ?>" maxlength="10" required>

    <label>Qualification:</label>
    <input type="text" name="qualification" value="<?= htmlspecialchars($data['qualification']) ?>" required>

    <label>Stream:</label>
    <input type="text" name="stream" value="<?= htmlspecialchars($data['stream']) ?>" required>

    <label>Passing Year:</label>
    <input type="number" name="passing_year" value="<?= htmlspecialchars($data['passing_year']) ?>" required>

    <label>Date of Birth:</label>
    <input type="date" name="dob" value="<?= htmlspecialchars($data['dob']) ?>" required>

    <label>Age:</label>
    <input type="number" name="age" value="<?= htmlspecialchars($data['age']) ?>" required>

    <label>Designation:</label>
    <input type="text" name="designation" value="<?= htmlspecialchars($data['designation']) ?>" required>

    <label>Resume (PDF):</label>
    <input type="file" name="resume" accept=".pdf" required>

    <label>Skill:</label>
    <input type="text" name="skill" value="<?= htmlspecialchars($data['skill']) ?>" required>

    <label>About Me:</label>
    <textarea name="aboutme" required><?= htmlspecialchars($data['about_me']) ?></textarea>

    <label>Hobby:</label>
    <input type="text" name="hobby" value="<?= htmlspecialchars($data['hobby']) ?>" required>

    <label>UG Marks (%):</label>
    <input type="number" step="0.01" name="ug_marks" value="<?= htmlspecialchars($data['ug_marks']) ?>" required>

    <label>PG Marks (%):</label>
    <input type="number" step="0.01" name="pg_marks" value="<?= htmlspecialchars($data['pg_marks']) ?>">

    <button class="btn" type="submit">Update Profile</button>
</form>

</body>
</html>
