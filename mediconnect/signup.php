<?php

$conn = mysqli_connect("localhost", "root", "", "mediconnect");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($pass !== $confirm) {
        die("Passwords do not match!");
    }

    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (first_name, last_name, email, password)
            VALUES ('$first','$last','$email','$hashed')";

    if (mysqli_query($conn, $sql)) {

        echo "Signup Successful ✅";

    } else {

        die("Database Error: " . mysqli_error($conn));
    }
}
?>
