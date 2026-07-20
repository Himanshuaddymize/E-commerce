<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn, $query);

$product = mysqli_fetch_assoc($result);
if (isset($_POST['update_product'])) {

    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];

    $update = "UPDATE products SET
        product_name = '$product_name',
        product_price = '$product_price',
        product_description = '$product_description'
        WHERE id = '$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Product Updated Successfully');</script>";
        echo "<script>window.location='products.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h1>Edit Product</h1>

<form action="" method="POST">

    <label>Product Name</label><br>
    <input type="text" name="product_name"
    value="<?php echo $product['product_name']; ?>"><br><br>

    <label>Product Price</label><br>
    <input type="number" name="product_price"
    value="<?php echo $product['product_price']; ?>"><br><br>

    <label>Description</label><br>
    <textarea name="product_description"><?php echo $product['product_description']; ?></textarea><br><br>

    <button type="submit" name="update_product">
        Update Product
    </button>

</form>

</body>
</html>