<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    header img {
      height: 60px;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #555;
    }

    nav a:hover {
      color: #007bff;
    }

    .faq-button {
      background: #00a7c7;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      text-decoration: none;
    }

    .section-header {
      text-align: center;
      padding: 40px 0 10px;
    }

    .contact {
      padding: 40px 30px;
      display: flex;
      justify-content: space-around;
      gap: 40px;
    }

    .info {
      flex: 1;
      max-width: 450px;
    }

    .info h3 {
      font-size: 24px;
      color: #333;
    }

    .info p {
      color: #666;
    }

    .info-item {
      margin-top: 20px;
      display: flex;
      gap: 15px;
    }

    .info-item i {
      color: #00a7c7;
      font-size: 24px;
    }

    .php-email-form {
      flex: 1;
      max-width: 600px;
    }

    .php-email-form input,
    .php-email-form textarea {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .php-email-form button {
      background: #00a7c7;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 4px;
      margin-top: 20px;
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
           color: blue;
        }
  </style>
</head>
<body>

  <!-- Header/Navbar -->
  <header>
    <img src="img/JF3OUvgk_400x400.jpg" alt="BHANDARKARS PLACEMENT CELL">
    <nav>
      <a href="placementcell.html">Home</a>
      <a href="placementcell.html">Login</a>
      <a href="student_register.php">Register</a>
      <!--<a href="placementcell.html">Contact</a>-->
    </nav>
    <a href="faq.html" class="faq-button">FAQ</a>
  </header>

  <!-- Contact Section -->
  <div class="section-header">
    <h2>Contact Us</h2>
    <p>BHANDARKARS PLACEMENT CELL</p>
  </div>

  <section class="contact">
    <!-- Left Contact Info -->
    <div class="info">
      <h3>Get in touch</h3>
      <p>PLACEMENT CELL</p>

      <div class="info-item">
        <i class="fas fa-map-marker-alt"></i>
        <div>
          <h4>Location:</h4>
          <p>Bhandarkars' Arts And Science College Voderahobli, Kundapura, Udupi Dist.-576201.</p>
        </div>
      </div>

      <div class="info-item">
        <i class="fas fa-envelope"></i>
        <div>
          <h4>Email:</h4>
          <p>principal@basck.in</p>
        </div>
      </div>

      <div class="info-item">
        <i class="fas fa-phone"></i>
        <div>
          <h4>Call:</h4>
          <p>+918254230369,08254-230469</p>
        </div>
      </div>
    </div>

    <!-- Right Contact Form -->
    <form action="contact.php" method="post" class="php-email-form">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <input type="text" name="subject" placeholder="Subject" required>
      <textarea name="message" rows="10" placeholder="Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <!-- Footer -->
 <footer>
    <p>© Copyright Code Empire. All rights reserved.</p>
   <div class="social-icons">
    <a href="contact.php"><i class="fab fa-facebook-square"></i></a>
    <a href="contact.php"><i class="fab fa-twitter-square"></i></a>
    <a href="contact.php"><i class="fab fa-instagram-square"></i></a>
    <a href="contact.php"><i class="fab fa-linkedin"></i></a>
  </div>
</footer>


</body>
</html>
