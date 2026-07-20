<?php
include("../config/database.php");

if (isset($_POST['reset_password'])) {

    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password != $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {

            $update = "UPDATE users
                       SET password='$new_password'
                       WHERE email='$email'";

            if (mysqli_query($conn, $update)) {
                echo "<script>alert('Password Updated Successfully');</script>";
                echo "<script>window.location='login.php';</script>";
            }

        } else {
            echo "<script>alert('Email Not Found');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>

<h1>Forgot Password</h1>

<form method="POST">

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>New Password</label><br>
    <input type="password" name="new_password" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit" name="reset_password">
        Reset Password
    </button>

</form>

<br>

<a href="login.php">Back to Login</a>

</body>
</html>