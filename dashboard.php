<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Welcome Admin 🎉</h1>

<h2>
<?php
echo "Hello, " . $_SESSION['user_name'];
?>
</h2>

<p>You are successfully logged in.</p>

</body>
</html>