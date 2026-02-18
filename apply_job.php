<?php
session_start();
include("db_connection.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;

// Check if the job ID is valid
if ($job_id > 0) {
    // Prevent duplicate application
    $check = mysqli_query($conn, "SELECT * FROM job_applications WHERE student_id = '$student_id' AND job_id = '$job_id'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('You have already applied for this job!'); window.location.href='student_dashboard.php';</script>";
    } else {
        // Insert application
        $apply = mysqli_query($conn, "INSERT INTO job_applications (student_id, job_id) VALUES ('$student_id', '$job_id')");
        
        if ($apply) {
            echo "<script>alert('Application submitted successfully!'); window.location.href='student_dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to apply. Try again.'); window.location.href='student_dashboard.php';</script>";
        }
    }
} else {
    echo "<script>alert('Invalid Job ID.'); window.location.href='student_dashboard.php';</script>";
}
?>
