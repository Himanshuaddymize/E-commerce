<?php
include("../config/database.php");

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm_password'];
if ($password != $confirm_password) {

    echo "<script>alert('Passwords do not match!');</script>";

} else {

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $emailResult = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($emailResult) > 0) {

        echo "<script>alert('Email Already Registered');</script>";

    } else {
$query = "INSERT INTO users (full_name, email, password, role)
          VALUES ('$name', '$email', '$hashedPassword', 'customer')";
                  VALUES ('$name', '$email', '$password', 'customer')";

        if (mysqli_query($conn, $query)) {

            echo "<script>alert('Registration Successful');</script>";
            echo "<script>window.location='login.php';</script>";

        } else {

            echo "Error: " . mysqli_error($conn);

        }
    }
}
  
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Account | ShopVerse</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet" href="../assets/css/auth.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>
<body>
<div class="login-container">

    <!-- Left Side -->
    <div class="login-left">

        <h1>
            <i class="fa-solid fa-user-plus"></i>
            ShopVerse
        </h1>

        <h2>Create Account</h2>

        <p>
            Join ShopVerse today and enjoy secure shopping,
            exciting offers, fast delivery and thousands of
            premium products at the best prices.
        </p>

        <div class="features">

            <div class="feature-item">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Fast Delivery</span>
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-shield-halved"></i>
                <span>100% Secure Shopping</span>
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-tags"></i>
                <span>Exclusive Deals & Offers</span>
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-headset"></i>
                <span>24×7 Customer Support</span>
            </div>

        </div>

    </div>

    <!-- Right Side -->

    <div class="login-right">

        <div class="login-card">

            <h2>Create Account</h2>

            <p>Create your ShopVerse account</p>

            <form action="" method="POST">

                <div class="input-box">
                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="name"
                        placeholder="Full Name"
                        required>

                </div>

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        required>

                </div>

                <div class="input-box password-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        required>

                    <i class="fa-solid fa-eye toggle-password"
                        id="togglePassword"></i>

                </div>

                <div class="input-box password-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="confirmPassword"
                        name="confirm_password"
                        placeholder="Confirm Password"
                        required>

                    <i class="fa-solid fa-eye toggle-password"
                        id="toggleConfirmPassword"></i>

                </div>

                <label class="remember-me">
                    <input type="checkbox" required>
                    I agree to the Terms & Conditions
                </label>

                <br><br>

                <button
                    type="submit"
                    name="register"
                    class="login-btn">

                    Create Account

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

                <div class="register-link">

                    Already have an account?

                    <a href="login.php">
                        Login
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function togglePassword(inputId, iconId){

    const input=document.getElementById(inputId);

    const icon=document.getElementById(iconId);

    icon.addEventListener("click",function(){

        if(input.type==="password"){

            input.type="text";

            icon.classList.replace("fa-eye","fa-eye-slash");

        }else{

            input.type="password";

            icon.classList.replace("fa-eye-slash","fa-eye");

        }

    });

}

togglePassword("password","togglePassword");

togglePassword("confirmPassword","toggleConfirmPassword");

</script>
</body>
</html>