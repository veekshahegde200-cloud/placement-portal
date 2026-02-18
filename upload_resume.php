<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

// Resume upload logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['resume'])) {
    $file = $_FILES['resume'];
    $filename = $file['name'];
    $tmpPath = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileType = pathinfo($filename, PATHINFO_EXTENSION);

    if (strtolower($fileType) != 'pdf') {
        $message = "Only PDF files are allowed.";
    } elseif ($fileSize > 5 * 1024 * 1024) {
        $message = "File size should not exceed 5MB.";
    } else {
        $newFileName = "resume_" . $student_id . "_" . time() . ".pdf";
        $uploadDir = "resumes/";
        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpPath, $uploadPath)) {
            $stmt = $conn->prepare("INSERT INTO resumes (student_id, file_path) VALUES (?, ?)");
            $stmt->bind_param("is", $student_id, $uploadPath);

            if ($stmt->execute()) {
                $message = "Resume uploaded successfully!";
            } else {
                $message = "Failed to save resume to database.";
            }
        } else {
            $message = "Failed to upload file.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Resume</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
            padding: 50px;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            width: 500px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #aaa;
        }

        h2 {
            margin-bottom: 20px;
        }

        input[type="file"] {
            margin-bottom: 15px;
        }

        button {
            background-color: #0077cc;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .message {
            margin-top: 20px;
            color: #d9534f;
        }

        .success {
            color: green;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #0077cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Upload Your Resume (PDF)</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="resume" accept=".pdf" required><br>
            <button type="submit">Upload</button>
        </form>
        <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : '' ?>">
            <?= $message ?>
        </div>
        <a href="student_dashboard.php">← Back to Dashboard</a>
    </div>
</body>
</html>
