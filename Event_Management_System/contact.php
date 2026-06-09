<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Event Management System</title>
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

        .contact-wrapper{
            display:flex;
            gap:30px;
            flex-wrap:wrap;
        }

        .contact-info{
            flex:1;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .contact-form{
            flex:1;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        .contact-info h3, .contact-form h3{
            color:#333;
            margin-bottom:20px;
        }

        .info-item{
            margin-bottom:20px;
            display:flex;
            align-items:center;
            gap:15px;
        }

        .info-item img{
            width:40px;
            height:40px;
            border-radius:50%;
        }

        .info-item p{
            color:#666;
        }

        input, textarea{
            width:100%;
            padding:12px;
            margin-bottom:20px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:16px;
        }

        textarea{
            resize:vertical;
        }

        .btn{
            background:#444;
            color:white;
            padding:12px 30px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
            transition: background 0.3s;
        }

        .btn:hover{
            background:#ff6666;
        }

        .map{
            margin-top:30px;
            background:white;
            padding:20px;
            border-radius:10px;
            text-align:center;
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
        Contact Us
    </div>

    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info">
                <h3>Get In Touch</h3>
                <div class="info-item">
                    <img src="assets/image/event.jpg" alt="Location">
                    <p>123 Event Street, City Center, New York, NY 10001</p>
                </div>
                <div class="info-item">
                    <img src="assets/image/corporate.jpg" alt="Phone">
                    <p>+1 234 567 8900</p>
                </div>
                <div class="info-item">
                    <img src="assets/image/concert.jpg" alt="Email">
                    <p>info@eventmanagement.com</p>
                </div>
                <div class="info-item">
                    <img src="assets/image/wedding.jpg" alt="Hours">
                    <p>Monday - Saturday: 9:00 AM - 7:00 PM<br>Sunday: Closed</p>
                </div>
            </div>

            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="submit_contact.php" method="POST">
                    <input type="text" name="name" placeholder="Your Full Name" required>
                    <input type="email" name="email" placeholder="Your Email Address" required>
                    <input type="text" name="subject" placeholder="Subject" required>
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
