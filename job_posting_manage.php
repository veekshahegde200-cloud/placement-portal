<?php
session_start();
$conn = new mysqli("localhost", "root", "", "placement_cell");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if company is logged in
if (!isset($_SESSION['company_email'])) {
    die("Unauthorized. Please log in.");
}

$company_email = $_SESSION['company_email'];

// Fetch company name using email
$companyResult = $conn->query("SELECT full_name FROM company_table WHERE email='$company_email'");
$companyRow = $companyResult->fetch_assoc();
$company_name = $companyRow['full_name'];

// CREATE or UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $job_id = $_POST['job_id'] ?? '';
    $job_role = $_POST['job_role'];
    $location = $_POST['location'];
    $salary_package = $_POST['salary_package'];
    $eligibility = $_POST['eligibility'];
    $last_date = $_POST['last_date'];

    if ($job_id == '') {
        // INSERT
        $sql = "INSERT INTO job_postings (company_name, job_role, location, salary_package, eligibility, last_date, status)
                VALUES (?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $company_name, $job_role, $location, $salary_package, $eligibility, $last_date);
        $stmt->execute();
    } else {
        // UPDATE
        $sql = "UPDATE job_postings SET job_role=?, location=?, salary_package=?, eligibility=?, last_date=? 
                WHERE id=? AND company_name=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssis", $job_role, $location, $salary_package, $eligibility, $last_date, $job_id, $company_name);
        $stmt->execute();
    }

    header("Location: job_posting_manage.php");
    exit;
}

// DELETE
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM job_postings WHERE id='$delete_id' AND company_name='$company_name'");
    header("Location: job_posting_manage.php");
    exit;
}

// Fetch job postings of the logged-in company
$result = $conn->query("SELECT * FROM job_postings WHERE company_name='$company_name'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Posting Management - Company Panel</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        header, footer {
            background-color: #004080;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            color: #004080;
            margin-bottom: 20px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #004080;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #0059b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #004080;
            color: white;
        }

        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
        }

        .edit-btn {
            background-color: #007bff;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .edit-btn:hover {
            background-color: #0056b3;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<header>
    <h1>Placement Portal - Company Dashboard</h1>
</header>

<div class="container">

    <h2>Post a New Job</h2>
    <form method="POST">
        <input type="hidden" name="job_id" id="job_id">
        <label>Job Role:</label>
        <input type="text" name="job_role" id="job_role" required>

        <label>Location:</label>
        <input type="text" name="location" id="location" required>

        <label>Salary Package:</label>
        <input type="text" name="salary_package" id="salary_package" required>

        <label>Eligibility:</label>
        <textarea name="eligibility" id="eligibility" required></textarea>

        <label>Last Date to Apply:</label>
        <input type="date" name="last_date" id="last_date" required>

        <button type="submit">Save Job</button>
    </form>

    <h2>Your Posted Jobs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Role</th>
            <th>Location</th>
            <th>Salary</th>
            <th>Eligibility</th>
            <th>Last Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['job_role'] ?></td>
            <td><?= $row['location'] ?></td>
            <td><?= $row['salary_package'] ?></td>
            <td><?= $row['eligibility'] ?></td>
            <td><?= $row['last_date'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <a href="#" class="edit-btn" onclick='editJob(<?= json_encode($row) ?>)'>Edit</a>
                <a href="?delete_id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this job?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

<footer>
    <p>&copy; <?= date('Y') ?> Placement Portal | BHANDARKARS Arts and Science College</p>
</footer>

<script>
    function editJob(job) {
        document.getElementById('job_id').value = job.id;
        document.getElementById('job_role').value = job.job_role;
        document.getElementById('location').value = job.location;
        document.getElementById('salary_package').value = job.salary_package;
        document.getElementById('eligibility').value = job.eligibility;
        document.getElementById('last_date').value = job.last_date;
        window.scrollTo(0, 0);
    }
</script>

</body>
</html>
