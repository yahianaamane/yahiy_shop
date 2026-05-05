<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $age       = $_POST['age'];
    $wilaya    = $_POST['wilaya'];
    $phone     = $_POST['phone'];
    $email     = $_POST['email'];
    $address   = $_POST['address'];
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm'];
    $gender    = $_POST['gender'];

    if ($password !== $confirm) {
        echo "Passwords do not match";
        exit();
    }
    

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, lastname, age, wilaya, phone, email, address, password, gender)
            VALUES ('$firstname','$lastname','$age','$wilaya','$phone','$email','$address','$hashed_password','$gender')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful ✅";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>