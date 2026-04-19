<?php
include('db.php');
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "❌ Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Grand Hotel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { font-family: Arial, sans-serif; }

        .navbar {
            background-color: #8B0000;
            overflow: hidden;
        }

        .navbar a {
            float: left;
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            font-size: 16px;
        }

        .navbar a:hover { background-color: #600000; }
        .navbar a.active { background-color: #600000; }

        .page-header {
            background-color: #1a1a1a;
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .page-header h1 { font-size: 40px; color: gold; }
        .page-header p { color: #ccc; margin-top: 10px; font-size: 16px; }

        .login-section {
            padding: 40px 20px;
            max-width: 400px;
            margin: auto;
        }

        .login-section h2 {
            color: #8B0000;
            font-size: 26px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error-msg {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
            color: red;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #8B0000;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover { background-color: #600000; }

        .footer {
            background-color: #1a1a1a;
            color: #aaa;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="menu.html">Menu</a>
        <a href="gallery.html">Gallery</a>
        <a href="order.php">Order</a>
        <a href="contact.php">Contact Us</a>
        <a class="active" href="login.php">Login</a>
    </div>

    <div class="page-header">
        <h1>Admin Login</h1>
        <p>Login to view customer orders</p>
    </div>

    <div class="login-section">
        <h2>Login</h2>

        <?php if($error != ""): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" class="submit-btn">Login</button>

        </form>
    </div>

    <div class="footer">
        <p>&copy; 2026 Grand Hotel. All Rights Reserved.</p>
    </div>

</body>
</html>