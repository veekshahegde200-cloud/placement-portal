<?php
// Include DB connection
include('db_connection.php');

// Handle Approve/Reject Action
if (isset($_GET['type'], $_GET['id'], $_GET['action'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if (!in_array($type, ['student', 'recruiter']) || !in_array($action, ['approve', 'reject'])) {
        die("Invalid request.");
    }

    $table = ($type === 'student') ? 'registration_table' : 'recruiter_registration';
    $status = ($action === 'approve') ? 'approved' : 'rejected';

    $update_query = "UPDATE $table SET status = '$status' WHERE id = $id";
    mysqli_query($conn, $update_query);
    header("Location: user_approval.php?status=success");
    exit;
}

// Fetch Pending Students
$students = mysqli_query($conn, "SELECT * FROM registration_table WHERE status = 'pending'");

// Fetch Pending Recruiters
$recruiters = mysqli_query($conn, "SELECT * FROM recruiter_registration WHERE status = 'pending'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration Approval</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }
        header {
            background-color: #005792;
            color: white;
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
            margin-left: 25px;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover {
            text-decoration: underline;
        }
        h2 {
            text-align: center;
            margin-top: 30px;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 14px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f1f1f1;
        }
        .actions a {
            margin-right: 10px;
            font-weight: bold;
            text-decoration: none;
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
            margin-top: 10px;
        }
        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 12px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Placement Portal</div>
    <nav>
        <a href="placementcell.html">Home</a>
        <a href="admin.php">Dashboard</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <p class="message">Status updated successfully!</p>
<?php endif; ?>

<h2>Pending Recruiter Registrations</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Company</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Action</th>
    </tr>
    <?php while ($r = mysqli_fetch_assoc($recruiters)): ?>
    <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo $r['name']; ?></td>
        <td><?php echo $r['company_name']; ?></td>
        <td><?php echo $r['email']; ?></td>
        <td><?php echo $r['contact_number']; ?></td>
        <td class="actions">
            <a class="approve" href="?type=recruiter&id=<?php echo $r['id']; ?>&action=approve">Approve</a>
            <a class="reject" href="?type=recruiter&id=<?php echo $r['id']; ?>&action=reject">Reject</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>Pending Student Registrations</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Stream</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Action</th>
    </tr>
    <?php while ($s = mysqli_fetch_assoc($students)): ?>
    <tr>
        <td><?php echo $s['id']; ?></td>
        <td><?php echo $s['first_name'] . ' ' . $s['last_name']; ?></td>
        <td><?php echo $s['stream']; ?></td>
        <td><?php echo $s['email']; ?></td>
        <td><?php echo $s['contact_number']; ?></td>
        <td class="actions">
            <a class="approve" href="?type=student&id=<?php echo $s['id']; ?>&action=approve">Approve</a>
            <a class="reject" href="?type=student&id=<?php echo $s['id']; ?>&action=reject">Reject</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<footer>
    © 2025 Placement Portal. All rights reserved.
</footer>

</body>
</html>

<?php mysqli_close($conn); ?>
