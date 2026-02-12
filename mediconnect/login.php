<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "mediconnect");

if (!$conn) {
    die("Database connection failed");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify hashed password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Incorrect Password!";
        }

    } else {
        echo "User not found!";
    }
}
?>
