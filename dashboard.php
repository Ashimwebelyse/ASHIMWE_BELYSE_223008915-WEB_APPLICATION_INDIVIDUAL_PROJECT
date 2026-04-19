<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$orders = mysqli_query($conn, "SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Grand Hotel</title>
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

        .page-header {
            background-color: #1a1a1a;
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .page-header h1 { font-size: 40px; color: gold; }
        .page-header p { color: #ccc; margin-top: 10px; font-size: 16px; }

        .dashboard-section {
            padding: 40px 20px;
            max-width: 1000px;
            margin: auto;
        }

        .dashboard-section h2 {
            color: #8B0000;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .welcome-msg {
            background-color: #f0f0f0;
            padding: 15px;
            border-left: 5px solid #8B0000;
            margin-bottom: 25px;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        table th {
            background-color: #8B0000;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            color: #444;
        }

        table tr:hover { background-color: #f5f5f5; }

        .no-orders {
            text-align: center;
            color: #888;
            font-size: 16px;
            padding: 20px;
        }

        .logout-btn {
            display: inline-block;
            background-color: #8B0000;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            float: right;
        }

        .logout-btn:hover { background-color: #600000; }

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
        <a href="logout.php">Logout</a>
    </div>

    <div class="page-header">
        <h1>Admin Dashboard</h1>
        <p>View all customer orders</p>
    </div>

    <div class="dashboard-section">

        <div class="welcome-msg">
            👋 Welcome, <b><?php echo $_SESSION['username']; ?></b>!
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>

        <h2>Customer Orders</h2>

        <?php if (mysqli_num_rows($orders) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Menu</th>
                <th>Address</th>
                <th>Date</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['menu']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <div class="no-orders">No orders yet.</div>
        <?php endif; ?>

    </div>

    <div class="footer">
        <p>&copy; 2026 Grand Hotel. All Rights Reserved.</p>
    </div>

</body>
</html>