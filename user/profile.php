<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/header.php");

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update_profile'])) {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];

    $update = "UPDATE users
               SET full_name='$full_name',
                   email='$email'
               WHERE id='$user_id'";

    if (mysqli_query($conn, $update)) {

        $_SESSION['user_name'] = $full_name;

        echo "<script>alert('Profile Updated Successfully');</script>";
        echo "<script>window.location='profile.php';</script>";
    }
}
?>

<div class="container mt-5">

<h2>My Profile</h2>

<form method="POST">

    <label>Full Name</label>
    <input type="text"
           name="full_name"
           class="form-control"
           value="<?php echo $user['full_name']; ?>">

    <br>

    <label>Email</label>
    <input type="email"
           name="email"
           class="form-control"
           value="<?php echo $user['email']; ?>">

    <br>

    <button class="btn btn-primary"
            name="update_profile">
        Update Profile
    </button>

</form>

</div>

<?php include("../includes/footer.php"); ?>