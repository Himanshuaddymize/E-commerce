<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");

$id = $_GET['id'];

$query = "DELETE FROM products WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Product Deleted Successfully');</script>";
    echo "<script>window.location='products.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>