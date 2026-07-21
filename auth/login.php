<?php
session_start();
include("../config/database.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit();

    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | ShopVerse</title>

    <!-- Main CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Auth CSS -->
    <link rel="stylesheet" href="../assets/css/auth.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="login-container">

    <!-- Left Side -->
    <div class="login-left">
       <h1>
    <i class="fa-solid fa-bag-shopping"></i>
    ShopVerse
</h1>
        <h2>Welcome Back!</h2>
        <p>
            Discover the best shopping experience with thousands of premium
            products, secure payments and lightning-fast delivery.
        </p>
        <div class="features">

    <div class="feature-item">
        <i class="fa-solid fa-truck-fast"></i>
        <span>Free Fast Delivery</span>
    </div>

    <div class="feature-item">
        <i class="fa-solid fa-shield-halved"></i>
        <span>100% Secure Payments</span>
    </div>

    <div class="feature-item">
        <i class="fa-solid fa-star"></i>
        <span>4.9 Customer Rating</span>
    </div>

    <div class="feature-item">
        <i class="fa-solid fa-rotate-left"></i>
        <span>Easy Returns</span>
    </div>

</div>
    </div>

    <!-- Right Side -->
    <div class="login-right">

        <div class="login-card">

            <h2>Login</h2>
            <p>Sign in to continue shopping</p>

            <form action="" method="POST">

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email"
                           name="email"
                           placeholder="Enter Email"
                           required>
                </div>

               <div class="input-box password-box">

    <i class="fa-solid fa-lock"></i>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Enter Password"
        required>

    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>

</div>

              <div class="login-options">

    <label class="remember-me">
        <input type="checkbox">
        Remember Me
    </label>

    <a href="forgot-password.php">Forgot Password?</a>

</div>

               <button type="submit" name="login" class="login-btn">
    Login
    <i class="fa-solid fa-arrow-right"></i>
</button>

                <div class="register-link">
                    Don't have an account?
                    <a href="register.php">Create Account</a>
                </div>

            </form>

        </div>

    </div>

</div>
<script>

const password = document.getElementById("password");
const toggle = document.getElementById("togglePassword");

toggle.addEventListener("click", function(){

    if(password.type === "password"){

        password.type = "text";

        this.classList.remove("fa-eye");

        this.classList.add("fa-eye-slash");

    }else{

        password.type = "password";

        this.classList.remove("fa-eye-slash");

        this.classList.add("fa-eye");

    }

});

</script>
</body>
</html>