<?php
include 'config/db.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    
    $carTypes = implode(", ", $_POST['car_type']);

    $query = "INSERT INTO car_selection (name, phone, email, address, car_types)
              VALUES ('$name', '$phone', '$email', '$address', '$carTypes')";

    if (mysqli_query($conn, $query)) {
        echo "<h2 class='success'>Form Submitted Successfully!</h2>";
        echo "<a href='index.php'>Go Back</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
