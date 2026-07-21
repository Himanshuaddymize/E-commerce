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

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password | ShopVerse</title>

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
            <i class="fa-solid fa-shield-halved"></i>
            ShopVerse
        </h1>

        <h2>Reset Password</h2>

        <p>
            Forgot your password? No worries.
            Enter your registered email and create
            a new secure password to continue shopping.
        </p>

        <div class="features">

            <div class="feature-item">
                <i class="fa-solid fa-lock"></i>
                <span>Strong Password Protection</span>
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-shield"></i>
                <span>100% Secure Account</span>
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-user-check"></i>
                <span>Quick Account Recovery</span>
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

            <h2>Forgot Password</h2>

            <p>Create your new password</p>

            <form method="POST">

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter Email"
                        required>
                </div>

                <div class="input-box password-box">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="newPassword"
                        name="new_password"
                        placeholder="New Password"
                        required>

                    <i class="fa-solid fa-eye toggle-password"
                       id="toggleNewPassword"></i>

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

                <button
                    type="submit"
                    name="reset_password"
                    class="login-btn">

                    Reset Password

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

                <div class="register-link">

                    <a href="login.php">
                        ← Back to Login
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

togglePassword("newPassword","toggleNewPassword");

togglePassword("confirmPassword","toggleConfirmPassword");

</script>

</body>
</html>