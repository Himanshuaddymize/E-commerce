<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/header.php");

$user_id = $_SESSION['user_id'];

if (isset($_POST['save_address'])) {

    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    $query = "INSERT INTO user_addresses
    (user_id, full_name, phone, address, city, state, pincode)
    VALUES
    ('$user_id', '$full_name', '$phone', '$address', '$city', '$state', '$pincode')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Address Saved Successfully');</script>";
        echo "<script>window.location='address.php';</script>";
    } else {
        echo mysqli_error($conn);
    }
}
?>

<div class="container mt-5">

<h2>My Address</h2>

<form method="POST">

    <label>Full Name</label>
    <input type="text" name="full_name" class="form-control" required>

    <br>

    <label>Phone</label>
    <input type="text" name="phone" class="form-control" required>

    <br>

    <label>Address</label>
    <textarea name="address" class="form-control" required></textarea>

    <br>

    <label>City</label>
    <input type="text" name="city" class="form-control" required>

    <br>

    <label>State</label>
    <input type="text" name="state" class="form-control" required>

    <br>

    <label>Pincode</label>
    <input type="text" name="pincode" class="form-control" required>

    <br>

    <button class="btn btn-success" name="save_address">
        Save Address
    </button>

</form>
<hr>

<h3>Saved Addresses</h3>

<table class="table table-bordered">
    <tr>
        <th>Full Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>City</th>
        <th>State</th>
        <th>Pincode</th>
    </tr>

<?php

$query = "SELECT * FROM user_addresses WHERE user_id='$user_id'";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['state']; ?></td>
<td><?php echo $row['pincode']; ?></td>

</tr>

<?php
}
?>

</table>
</div>

<?php include("../includes/footer.php"); ?>