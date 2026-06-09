<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Event Management System</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background:#f4f4f4;
        }

        header{
            background:#222;
            color:white;
            padding:20px;
            text-align:center;
        }

        nav{
            background:#444;
            padding:15px;
            text-align:center;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin:0 15px;
            font-size:18px;
        }

        nav a:hover{
            color:#ff6666;
        }

        .page-header{
            background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/image/event.jpg');
            background-size:cover;
            background-position:center;
            height:300px;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-size:36px;
            font-weight:bold;
            text-shadow:2px 2px 5px black;
        }

        .container{
            width:90%;
            margin:auto;
            padding:40px 0;
        }

        .about-section{
            background:white;
            padding:40px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            margin-bottom:30px;
        }

        .about-section h2{
            color:#333;
            margin-bottom:20px;
        }

        .about-section p{
            color:#666;
            line-height:1.8;
            margin-bottom:15px;
        }

        .features-grid{
            display:flex;
            justify-content:space-between;
            gap:20px;
            flex-wrap:wrap;
            margin-top:30px;
        }

        .feature-item{
            background:#f9f9f9;
            padding:20px;
            width:30%;
            min-width:250px;
            border-radius:10px;
            text-align:center;
        }

        .feature-item img{
            width:80px;
            height:80px;
            margin-bottom:15px;
        }

        .feature-item h3{
            color:#333;
            margin-bottom:10px;
        }

        footer{
            background:#222;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:40px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Event Management System</h1>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="events.php">Events</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" style="color:#ff6666;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>

    <div class="page-header">
        About Our Company
    </div>

    <div class="container">
        <div class="about-section">
            <h2>Who We Are</h2>
            <p>We are a leading event management company with over 10 years of experience in organizing weddings, corporate events, concerts, and private parties. Our team of professional event planners is dedicated to making every event memorable and stress-free for our clients.</p>
            <p>From initial planning to final execution, we handle everything with creativity, precision, and attention to detail. Our mission is to bring your vision to life and create experiences that leave lasting impressions.</p>
        </div>

        <div class="about-section">
            <h2>Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <img src="assets/image/wedding.jpg" alt="Professional Team">
                    <h3>Professional Team</h3>
                    <p>Experienced event planners and coordinators</p>
                </div>
                <div class="feature-item">
                    <img src="assets/image/corporate.jpg" alt="Affordable">
                    <h3>Affordable Packages</h3>
                    <p>Competitive pricing for all budgets</p>
                </div>
                <div class="feature-item">
                    <img src="assets/image/concert.jpg" alt="24/7 Support">
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock customer assistance</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
