<?php

include 'db_connection.php';

$conn = OpenCon();

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$check = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

if (mysqli_num_rows($check) > 0) {

    header("Location: front.html?error=emailexists");
    exit();

}

$hashed_password =
    password_hash($password, PASSWORD_DEFAULT);

$sql =
"INSERT INTO users
(username,email,password)
VALUES
('$username','$email','$hashed_password')";

if (mysqli_query($conn, $sql)) {

    header("Location: front.html");
    exit();

}

?>