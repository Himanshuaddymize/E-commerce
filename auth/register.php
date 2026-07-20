<?php
include("../config/database.php");

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {

       $query = "INSERT INTO users (full_name, email, password, role)
          VALUES ('$name', '$email', '$password', 'customer')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registration Successful');</script>";
            echo "<script>window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h1>User Registration</h1>

<form action="" method="POST">

    <label>Full Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

<p>
Already have an account?
<a href="login.php">Login</a>
</p>

</body>
</html>