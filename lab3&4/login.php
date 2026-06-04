    <?php

    include 'db_connection.php';

    $conn = OpenCon();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {

        header("Location: front.html?error=noaccount");
        exit();

    }

    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {

        header("Location: front.html?username=" . urlencode($user['username']));
        exit();

    }else {

    header("Location: front.html?error=wrongpassword");
    exit();

}

    ?>