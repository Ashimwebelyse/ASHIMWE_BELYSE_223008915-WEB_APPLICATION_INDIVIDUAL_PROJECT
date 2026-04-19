<?php
include('db.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $location = $_POST['location'];
    $msg      = $_POST['message'];

    $sql = "INSERT INTO contacts (fullname, email, phone, location, message)
            VALUES ('$fullname', '$email', '$phone', '$location', '$msg')";

    if (mysqli_query($conn, $sql)) {
        $message = "✅ Your message has been sent successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Grand Hotel</title>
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

        .form-section {
            padding: 40px 20px;
            max-width: 600px;
            margin: auto;
        }

        .form-section h2 {
            color: #8B0000;
            font-size: 26px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success-msg {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
            color: green;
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

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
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

        .contact-info {
            max-width: 600px;
            margin: 0 auto 40px auto;
            padding: 0 20px;
            text-align: center;
        }

        .contact-info h2 {
            color: #8B0000;
            margin-bottom: 15px;
        }

        .contact-info p {
            font-size: 15px;
            color: #555;
            margin-bottom: 8px;
        }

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
        <a class="active" href="contact.php">Contact Us</a>
        <a href="login.php">Login</a>
    </div>

    <div class="page-header">
        <h1>Contact Us</h1>
        <p>Send us a message and we will get back to you</p>
    </div>

    <div class="contact-info">
        <h2>Our Contact Details</h2>
        <p>📍 Location: Huye, Rwanda</p>
        <p>📞 Phone: +250 780 000 000</p>
        <p>📧 Email: info@grandhotel.rw</p>
    </div>

    <div class="form-section">
        <h2>Send Us a Message</h2>

        <?php if($message != ""): ?>
            <div class="success-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" placeholder="Enter your phone number" required>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" placeholder="Enter your location" required>
            </div>

            <div class="form-group">
                <label>Message</label>
                <textarea name="message" placeholder="Type your message here..." required></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>

        </form>
    </div>

    <div class="footer">
        <p>&copy; 2026 Grand Hotel. All Rights Reserved.</p>
    </div>

</body>
</html>