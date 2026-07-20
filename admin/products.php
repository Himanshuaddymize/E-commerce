<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../config/database.php");
include("../includes/header.php");

if (isset($_POST['add_product'])) {

    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];

    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $status = $_POST['status'];

    $image_name = $_FILES['product_image']['name'];
    $image_tmp = $_FILES['product_image']['tmp_name'];

    move_uploaded_file($image_tmp, "../uploads/" . $image_name);

    $query = "INSERT INTO products
    (product_name, product_price, product_image, product_description, category, stock, status)
    VALUES
    ('$product_name','$product_price','$image_name','$product_description','$category','$stock','$status')";

    if(mysqli_query($conn,$query)){
        echo "<script>alert('Product Added Successfully');</script>";
        echo "<script>window.location='products.php';</script>";
    }else{
        echo mysqli_error($conn);
    }
}
?>
<?php

$total_products = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products"));

$active_products = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products WHERE status='Active'"));

$out_stock = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products WHERE stock=0"));

$total_value = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(product_price*stock) AS total FROM products"));

?>

<div class="container-fluid p-4">

<h2 class="mb-4">📦 Manage Products</h2>
<div class="row mb-4">

<div class="col-md-3">
<div class="card shadow border-0" style="background:#ff6b35;color:white;border-radius:15px;">
<div class="card-body text-center">
<h5>📦 Total Products</h5>
<h2><?php echo $total_products['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow border-0" style="background:#28a745;color:white;border-radius:15px;">
<div class="card-body text-center">
<h5>🟢 Active Products</h5>
<h2><?php echo $active_products['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow border-0" style="background:#dc3545;color:white;border-radius:15px;">
<div class="card-body text-center">
<h5>❌ Out Of Stock</h5>
<h2><?php echo $out_stock['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow border-0" style="background:#8B4513;color:white;border-radius:15px;">
<div class="card-body text-center">
<h5>💰 Inventory Value</h5>
<h2>₹<?php echo $total_value['total'] ?? 0; ?></h2>
</div>
</div>
</div>

</div>

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4>Add New Product</h4>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label>Product Name</label>
<input type="text" name="product_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Product Price</label>
<input type="number" name="product_price" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Category</label>
<input type="text" name="category" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Stock</label>
<input type="number" name="stock" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Status</label>

<select name="status" class="form-control">
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>

</div>

<div class="col-md-6 mb-3">
<label>Product Image</label>
<input type="file" name="product_image" class="form-control" required>
<img id="previewImage"
     src=""
     class="img-thumbnail mt-3"
     style="display:none; width:150px;">
</div>

<div class="col-12 mb-3">
<label>Description</label>

<textarea
name="product_description"
class="form-control"
rows="5"></textarea>

</div>

</div>

<button class="btn btn-success" name="add_product">
➕ Add Product
</button>

</form>

</div>

</div>

<br>

<div class="card shadow">

<div class="card-header bg-dark text-white">
<h4>All Products</h4>
<?php

$count_query = "SELECT COUNT(*) AS total FROM products";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);

?>

<p class="text-white">
Total Products :
<b><?php echo $count_row['total']; ?></b>
</p>


</div>

<div class="card-body">
<form method="GET" class="mb-3">

<input
type="text"
name="search"
class="form-control"
placeholder="🔍 Search Product">

<br>

<button class="btn btn-primary">
Search
</button>

</form>
<table class="table table-hover align-middle text-center">

<tr style="background:#8B3E00;color:white;">

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Category</th>
<th>Stock</th>
<th>Status</th>
<th>Edit</th>
<th>Delete</th>

</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $query = "SELECT * FROM products
    WHERE product_name LIKE '%$search%'
    OR category LIKE '%$search%'";

}else{

    $query = "SELECT * FROM products";

}

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){
?>


<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['product_image']; ?>"
style="
width:70px;
height:70px;
object-fit:cover;
border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,.2);
">
</td>

<td><?php echo $row['product_name']; ?></td>

<td>
<span class="badge bg-success fs-6">
₹<?php echo $row['product_price']; ?>
</span>
</td>

<td><?php echo $row['category']; ?></td>

<td>

<?php
if($row['stock']>10){
?>

<span class="badge bg-success">
<?php echo $row['stock']; ?>
</span>

<?php
}else{
?>

<span class="badge bg-danger">
<?php echo $row['stock']; ?>
</span>

<?php } ?>

</td>

<td>

<?php
if($row['status']=="Active"){
echo "<span class='badge bg-success'>Active</span>";
}else{
echo "<span class='badge bg-danger'>Inactive</span>";
}
?>

</td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
✏️
</a>
Edit
</a>

</td>

<td>
<a href="delete_product.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm delete-btn">
🗑 Delete
</a>


</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const imageInput = document.querySelector('input[name="product_image"]');
    const previewImage = document.getElementById("previewImage");

    if(imageInput && previewImage){

        imageInput.addEventListener("change", function(){

            const file = this.files[0];

            if(file){

                const reader = new FileReader();

                reader.onload = function(e){
                    previewImage.src = e.target.result;
                    previewImage.style.display = "block";
                };

                reader.readAsDataURL(file);

            }else{

                previewImage.style.display = "none";
                previewImage.src = "";

            }

        });

    }

});
</script>
<?php include("../includes/footer.php"); ?>