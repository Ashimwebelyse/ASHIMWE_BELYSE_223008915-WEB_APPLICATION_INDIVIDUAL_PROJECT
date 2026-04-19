<?php
$conn = mysqli_connect("localhost", "root", "", "hotel.db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>