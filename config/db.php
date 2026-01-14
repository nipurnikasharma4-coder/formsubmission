<?php
$conn = mysqli_connect("localhost", "root", "", "car_selection");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
