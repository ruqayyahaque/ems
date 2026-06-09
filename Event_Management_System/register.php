<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Event Management System</title>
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

        .register-container{
            background:linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/image/event.jpg');
            background-size:cover;
            background-position:center;
            min-height:70vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px 0;
        }

        .register-box{
            background:white;
            padding:40px;
            border-radius:10px;
            box-shadow:0 0 20px rgba(0,0,0,0.3);
            width:450px;
            max-width:90%;
        }

        .register-box h2{
            text-align:center;
            color:#333;
            margin-bottom:30px;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:16px;
        }

        .btn-register{
            width:100%;
            background:#444;
            color:white;
            padding:12px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
            transition: background 0.3s;
        }

        .btn-register:hover{
            background:#ff6666;
        }

        .login-link{
            text-align:center;
            margin-top:20px;
        }

        .login-link a{
            color:#444;
            text-decoration:none;
        }

        .login-link a:hover{
            color:#ff6666;
        }

        .error{
            background:#ffcccc;
            padding:10px;
            border-radius:5px;
            margin-bottom:20px;
            color:#cc0000;
            text-align:center;
        }

        footer{
            background:#222;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:0;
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
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>

    <div class="register-container">
        <div class="register-box">
            <h2>Create New Account</h2>
            <?php if(isset($_GET['error'])): ?>
                <div class="error">
                    Registration failed! Please try again.
                </div>
            <?php endif; ?>
            <form action="process_register.php" method="POST">
                <div class="input-group">
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password (min 6 characters)" required>
                </div>
                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="btn-register">Register</button>
                <div class="login-link">
                    <p>Already have an account? <a href="login.php">Login Here</a></p>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>© 2026 Event Management System. All Rights Reserved.</p>
    </footer>

</body>
</html>
