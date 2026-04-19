<?php

include('db.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $menu     = $_POST['menu'];
    $address  = $_POST['address'];
    $date     = $_POST['date'];

    $sql = "INSERT INTO orders (fullname, email, phone, menu, address, date)
            VALUES ('$fullname', '$email', '$phone', '$menu', '$address', '$date')";

    if (mysqli_query($conn, $sql)) {
        $message = "✅ Your order has been placed successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order - Grand Hotel</title>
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

        .message {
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .form-group textarea {
            height: 80px;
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
        <a class="active" href="order.php">Order</a>
        <a href="contact.php">Contact Us</a>
        <a href="login.php">Login</a>
    </div>

    
    <div class="page-header">
        <h1>Order Online</h1>
        <p>Fill the form below to place your order</p>
    </div>

    
    <div class="form-section">
        <h2>Place Your Order</h2>

        <?php if($message != ""): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="order.php">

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
                <label>Select Menu</label>
                <select name="menu" required>
                    <option value="">-- Select Item --</option>
                    <optgroup label="🐟 Fish">
                        <option value="Grilled Tilapia">Grilled Tilapia - 3,500 RWF</option>
                        <option value="Fried Fish">Fried Fish - 3,000 RWF</option>
                        <option value="Fish Stew">Fish Stew - 2,500 RWF</option>
                        <option value="Smoked Fish">Smoked Fish - 2,800 RWF</option>
                    </optgroup>
                    <optgroup label="🍗 Chicken">
                        <option value="Grilled Chicken">Grilled Chicken - 4,000 RWF</option>
                        <option value="Fried Chicken">Fried Chicken - 3,500 RWF</option>
                        <option value="Chicken Stew">Chicken Stew - 3,000 RWF</option>
                    </optgroup>
                    <optgroup label="🍶 Drinks">
                        <option value="Fanta">Fanta - 500 RWF</option>
                        <option value="Pepsi">Pepsi - 500 RWF</option>
                        <option value="Sprite">Sprite - 500 RWF</option>
                        <option value="Mirinda">Mirinda - 500 RWF</option>
                    </optgroup>
                    <optgroup label="🥤 Fresh Juice">
                        <option value="Orange Juice">Orange Juice - 1,000 RWF</option>
                        <option value="Mango Juice">Mango Juice - 1,000 RWF</option>
                        <option value="Pineapple Juice">Pineapple Juice - 1,000 RWF</option>
                        <option value="Passion Juice">Passion Juice - 1,000 RWF</option>
                        <option value="Mixed Juice">Mixed Juice - 1,200 RWF</option>
                    </optgroup>
                </select>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" placeholder="Enter your delivery address" required></textarea>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" required>
            </div>

            <button type="submit" class="submit-btn">Place Order</button>

        </form>
    </div>

    <div class="footer">
        <p>&copy; 2026 Grand Hotel. All Rights Reserved.</p>
    </div>

</body>
</html>