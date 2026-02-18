<?php
session_start();

/*$admin_username = 'admin';
$admin_password = 'admin123';*/
$conn = new mysqli('localhost', 'root', '', 'company_table');

$username = $_POST['username'];
$password = $_POST['password'];

$query = $conn->prepare("SELECT * FROM admin WHERE name = ? AND password = ?");
$query->bind_param("ss", $username, $password);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
    $_SESSION['admin'] = true;
} else {
    $error = "Invalid credentials.";
}

$students = [];
$jobs = [];


/*$students = [
    ['id' => 1, 'name' => 'Alice', 'email' => 'alice@example.com'],
    ['id' => 2, 'name' => 'Bob', 'email' => 'bob@example.com']
];

$jobs = [
    ['id' => 101, 'title' => 'Software Engineer', 'company' => 'Google'],
    ['id' => 102, 'title' => 'Data Analyst', 'company' => 'Amazon']
];*/

if (isset($_POST['login'])) {
    if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
        $_SESSION['admin'] = true;
    } else {
        $error = "Invalid credentials.";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Initialize arrays
$students = [];
$jobs = [];

// If logged in, connect to database and fetch records
if (isset($_SESSION['admin'])) {
    $conn = new mysqli('localhost', 'root', '', 'company_table');

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Fetch students
    $student_result = $conn->query("SELECT id, name, email FROM student_register");
    if ($student_result) {
        /*while ($row = $student_result->fetch_assoc()) {
            $students[] = $row;*/
			 die("Error fetching students: " . $conn->error);
    }

    // Fetch jobs
   /* $job_result = $conn->query("SELECT id, title, company FROM jobs");
    if ($job_result) {
        while ($row = $job_result->fetch_assoc()) {
            $jobs[] = $row;
        }
    }*/

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Placement Portal - Admin</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 90%;
            max-width: 800px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        input[type="text"], input[type="password"] {
            padding: 8px;
            width: 80%;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .error {
            color: red;
        }

        .logout {
            float: right;
            text-decoration: none;
            font-size: 14px;
            color: #cc0000;
        }

        .logout:hover {
            text-decoration: underline;
        }

        h2, h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">

<?php if (!isset($_SESSION['admin'])): ?>
    <h2>Admin Login</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" name="login" value="Login">
    </form>

<?php else: ?>
    <a href="?logout=1" class="logout">Logout</a>
    <h2>Welcome, Admin</h2>

    <h3>Student List</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th></tr>
        <?php foreach ($students as $student): ?>
            <tr>
               <td><?php echo $student['id']; ?></td>
                <td><?= $student['name'] ?></td>
                <td><?= $student['email'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Job Postings</h3>
    <table>
        <tr><th>ID</th><th>Title</th><th>Company</th></tr>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td><?= $job['id'] ?></td>
                <td><?= $job['title'] ?></td>
                <td><?= $job['company'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</div>

</body>
</html>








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
</html>     this registration form  <!DOCTYPE html>
<!-- saved from url=(0030)http://localhost:808/chat.html -->
<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    
    <title>BHANDARKARS ARTS AND SCIENCE PLACEMENT CELL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Navigation Bar Styles */
        .navbar {
            background-color: #fff;
            padding: 10px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            position: sticky;
            top:0;
            z-index: 1000;
        }

        .navbar-left img {
            height: 80px;
        }

        .navbar-center {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .navbar-center a {
            text-decoration: none;
            color: #5a5a5a;
            font-weight: 500;
            position: relative;
            padding: 8px 12px;
            font-size:16px;

        }
         .navbar-center a:hover {
         color: #00a8c8;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 160px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
            z-index: 1;
            top: 100%;
            left: 0;
            border-radius: 8px;
        }

        .dropdown-content a {
            display: block;
            padding: 10px 15px;
            text-align: left;
            color: #333;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

       /*.faq-btn {
            display: flex;
            position: fixed;
            top: 120px;
            right: 20px;
            background-color: #00a8c8;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.15);
        }*/
        .faq-box {
           background-color: #00a8c8;
           color: white;
           padding: 10px 15px;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
           box-shadow: 0px 3px 6px rgba(0,0,0,0.15);
           transition: background-color 0.3s;
       }

      .faq-box:hover {
           background-color: #0091ac;
       }

        header {
            background: #fff;
            text-align: center;
            padding: 60px 20px;
        }

        header img {
            width: 150px;
        }

        h1 {
            font-size: 2em;
            margin-top: 20px;
        }

        h1 span {
            color: #00bcd4;
        }

        header p {
            margin: 10px 0;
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
        }

        .section {
            padding: 60px 20px;
            text-align: center;
        }

        .section-light {
            background: #fff;
            padding: 40px 20px;
            text-align: center;
        }
.image-btn-wrapper {
    text-align: center;
    margin-top: 30px;
}

.logo {
    max-width: 200px; /* adjust as needed */
    height: auto;
    display: block;
    margin: 0 auto;
}
        
         .section-light h2 {
         font-size: 28px;
         color: #222;
         margin-bottom: 20px;
      }

        .section-dark {
            background: #f0f0f0;
        }

        .section img {
            width: 100px;
            margin-top: 20px;
        }

        .objectives {
            text-align: left;
            max-width: 800px;
            margin: auto;
           list-style: none;
        }

        .objectives li {
            margin-bottom: 10px;
            
        }

        .statistics {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat {
            background: #00bcd4;
            color: white;
            padding: 20px;
            border-radius: 10px;
            width: 180px;
            text-align: center;
        }

        .stat:nth-child(2) { background: #28a745; }
        .stat:nth-child(3) { background: #f39c12; }
        .stat:nth-child(4) { background: #e74c3c; }

        .companies img {
            margin: 10px 30px;
            height: 50px;
            opacity: 0.7;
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
            color: white;
            margin: 0 8px;
            text-decoration: none;
            margin: 0 5px;
            transition: color 0.3s;
        }

        footer .social-icons i {
            font-size: 20px;
        }
        .social-icons a:hover {
           color: #00aaff; /* blue on hover */
        }
    </style>
    <!-- FontAwesome for icons -->
    <script src="img/JF3OUvgk_400x400.jpg" crossorigin="anonymous"></script>
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar">
    <div class="navbar-left">
        <img src="img/JF3OUvgk_400x400.jpg" alt="BHANDARKARS PLACEMENT CELL">
    </div>
    <div class="navbar-center">
        <a href="http://localhost:808/index.php">Home</a>

        <div class="dropdown">
            <a href="http://localhost:808/chat.html#">Login ▼</a>
            <div class="dropdown-content">
                <a href="http://localhost:808/admin.php">Admin Login</a>
                <a href="http://localhost:808/student_login.php">Student Login</a>
                <a href="http://localhost:808/company_login.php">Company Login</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="http://localhost:808/placementcell.html">Register ▼</a>
            <div class="dropdown-content">
                <a href="http://localhost:808/student_register.php">Student Register</a>
                <a href="http://localhost:808/placement_cell.php">Placement Cell</a>
            </div>
        </div>

        <a href="http://localhost:808/contact.php">Contact</a>
        <a href="http://localhost:808/faq.php" class="faq-box">FAQ</a>

    </div>
</div>

<header>
    <!--<img src="C:\Users\ADMIN\Downloads\JF3OUvgk_400x400.jpg" alt="BHANDARKARS">-->
    <h1>Welcome to <span>Bhandarkars Arts and Science Placement Cell</span></h1>
    <p>For Your Entire Placement Journey.</p>
    <a href="http://localhost:808/login.php" class="btn">Login</a>
</header>

<section class="section section-light">
    <h2>Placement <span style="color:#00bcd4;">Portal</span></h2>
    <p style="max-width:600px; margin:auto;">The Placement Cell plays a crucial role in locating job opportunities for undergraduates and postgraduates passing out from the college. It helps bridge the gap between students and companies.</p>
</section>
  <div class="image-btn-wrapper">
    <img src="img/JF3OUvgk_400x400.jpg" alt="Placement" class="logo">
    <a href="http://localhost:808/get_started.php" class="btn">Get Started</a>
</div>
<section class="section section-dark companies">
    <h2>Our Recruiters</h2>
    <img src="img/download.png" alt="Wipro">
    <img src="img/download (3).png" alt="Deloitte">
    <img src="img/download (2).png" alt="Cognizant">
    <img src="img/download (1).png" alt="TCS">
</section>

<section class="section section-light">
    <h2>Objectives</h2>
    <ul class="objectives">
        <li>✅ Developing the students to meet the industry's recruitment process.</li>
        <li>✅ To motivate students to develop technical knowledge and soft skills in terms of career planning, goal setting, etc.</li>
        <li>✅ To provide students with professional skills and abilities to work in industries.</li>
    </ul>
   <!-- <img src="./BHANDARKARS ARTS AND SCIENCE PLACEMENT CELL_files/graph_img_placeholder.png" alt="Graph">-->
</section>

<section class="section section-dark">
    <h2>Our Statistics</h2>
    <div class="statistics">
        <div class="stat">
            <h3>1</h3>
            <p>Total Drives</p>
        </div>
        <div class="stat">
            <h3>1</h3>
            <p>Job Offers</p>
        </div>
        <div class="stat">
            <h3>5</h3>
            <p>Off-Campus</p>
        </div>
        <div class="stat">
            <h3>4</h3>
            <p>Daily Users</p>
        </div>
    </div>
</section>
<section class="section section-light"> 
    <form action="student_register.php" method="POST" enctype="multipart/form-data" style="max-width:600px; margin:auto; text-align:left;">
    </form>
     
</section>

<footer>
    <p>© Copyright Code Empire. All rights reserved.</p>
   <div class="social-icons">
    <a href="placementcell.html"><i class="fab fa-facebook-square"></i></a>
    <a href="placementcell.html"><i class="fab fa-twitter-square"></i></a>
    <a href="placementcell.html"><i class="fab fa-instagram-square"></i></a>
    <a href="placementcell.html"><i class="fab fa-linkedin"></i></a>
  </div>
</footer>



</body></html> this html i want same header in registration form i made some changes in the registration but dropdown which is there in the html give me the modified code dont change any other things which in the php code     
ChatGPT said:
​