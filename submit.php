<?php
$connection = new mysqli("localhost", "root", "", "credit_app_db");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$first = $_POST['first_name'];
$last = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$income = $_POST['income'];
$card = $_POST['card_type'];

$sql = "INSERT INTO applications (first_name, last_name, email, phone, income, card_type)
        VALUES ('$first', '$last', '$email', '$phone', '$income', '$card')";

if ($connection->query($sql) === TRUE) {
    echo "Application submitted successfully!";
} else {
    echo "Error: " . $connection->error;
}

$connection->close();
?>
