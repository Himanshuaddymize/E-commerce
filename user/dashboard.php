<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../includes/header.php");
?>

<div class="container mt-5">

    <h1>User Dashboard</h1>

    <h3>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h3>

    <hr>

    <div class="list-group">

        <a href="profile.php" class="list-group-item list-group-item-action">
            👤 My Profile
        </a>

        <a href="address.php" class="list-group-item list-group-item-action">
            📍 My Address
        </a>

        <a href="../auth/forgot-password.php" class="list-group-item list-group-item-action">
            🔑 Change Password
        </a>

        <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger">
            🚪 Logout
        </a>

    </div>

</div>

<?php include("../includes/footer.php"); ?>