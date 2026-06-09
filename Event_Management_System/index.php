<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Event Management System</title>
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

        .hero{
            height:400px;
            background:url('assets/image/event.jpg');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            text-shadow:2px 2px 5px black;
            font-size:40px;
            font-weight:bold;
        }

        .container{
            width:90%;
            margin:auto;
            padding:40px 0;
        }

        .card-section{
            display:flex;
            justify-content:space-between;
            gap:20px;
            flex-wrap:wrap;
        }

        .card{
            background:white;
            padding:20px;
            width:30%;
            min-width:250px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
            text-align:center;
            transition: transform 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
        }

        .card img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:15px;
        }

        .card h2{
            margin-bottom:15px;
            color:#333;
        }

        .card p{
            color:#666;
            margin-bottom:15px;
        }

        .btn{
            display:inline-block;
            background:#444;
            color:white;
            padding:8px 15px;
            text-decoration:none;
            border-radius:5px;
            margin-top:10px;
        }

        .btn:hover{
            background:#666;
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

    <div class="hero">
        Welcome To Event Management
    </div>

    <div class="container">
        <h2 style="text-align:center; margin-bottom:30px;">Our Featured Services</h2>
        <div class="card-section">
            <div class="card">
                <img src="assets/image/wedding.jpg" alt="Wedding Event">
                <h2>Wedding Event</h2>
                <p>Manage beautiful wedding events easily.</p>
                <a href="events.php" class="btn">Learn More</a>
            </div>
            <div class="card">
                <img src="assets/image/corporate.jpg" alt="Corporate Event">
                <h2>Corporate Event</h2>
                <p>Professional corporate event solutions.</p>
                <a href="events.php" class="btn">Learn More</a>
            </div>
            <div class="card">
                <img src="assets/image/birthday.jpg" alt="Birthday Event">
                <h2>Birthday Event</h2>
                <p>Make birthday celebrations memorable.</p>
                <a href="events.php" class="btn">Learn More</a>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
