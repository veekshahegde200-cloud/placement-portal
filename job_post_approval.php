<?php
include('db_connection.php');

// Approve/Reject Logic
if (isset($_GET['id'], $_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if (in_array($action, ['approve', 'reject'])) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        mysqli_query($conn, "UPDATE job_postings SET status = '$status' WHERE id = $id");
        header("Location: job_post_approval.php?msg=updated");
        exit;
    }
}

// Fetch all pending job posts
$result = mysqli_query($conn, "SELECT * FROM job_postings WHERE status = 'pending'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Posting Approval - Placement Portal</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
        }
        header {
            background-color: #005792;
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 20px;
            font-weight: bold;
        }
        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
        }
        nav a:hover {
            text-decoration: underline;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-top: 25px;
        }
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px 14px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        .actions a {
            margin-right: 10px;
            text-decoration: none;
            font-weight: bold;
        }
        .approve {
            color: green;
        }
        .reject {
            color: red;
        }
        .message {
            text-align: center;
            color: green;
            font-weight: 500;
        }
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Placement Portal</div>
    <nav>
        <a href="placementcell.html">Home</a>
        <a href="admin.php">Dashboard</a>
        <a href="contact.html">Contact</a>
    </nav>
</header>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
    <p class="message">Job post status updated successfully.</p>
<?php endif; ?>

<h2>Pending Job Postings</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Company</th>
        <th>Job Role</th>
        <th>Location</th>
        <th>Package</th>
        <th>Eligibility</th>
        <th>Last Date</th>
        <th>Posted On</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['company_name']); ?></td>
            <td><?= htmlspecialchars($row['job_role']); ?></td>
            <td><?= htmlspecialchars($row['location']); ?></td>
            <td><?= htmlspecialchars($row['salary_package']); ?></td>
            <td><?= htmlspecialchars($row['eligibility']); ?></td>
            <td><?= $row['last_date']; ?></td>
            <td><?= $row['posted_on']; ?></td>
            <td class="actions">
                <a class="approve" href="?id=<?= $row['id']; ?>&action=approve">Approve</a>
                <a class="reject" href="?id=<?= $row['id']; ?>&action=reject">Reject</a>
            </td>
        </tr>
    <?php } ?>
</table>

<footer>
    © 2025 Placement Portal. All rights reserved.
</footer>

</body>
</html>

<?php mysqli_close($conn); ?>
