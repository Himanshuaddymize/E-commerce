<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include("../includes/header.php");
?>

<div class="d-flex">

    <!-- Sidebar -->
    <?php include("../includes/sidebar.php"); ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4 bg-light">
        <?php include("../includes/navbar.php"); ?>

        <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>

        <hr>

        <div class="row">

            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Products</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Total Orders</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5>Customers</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h5>Revenue</h5>
                        <h2>₹0</h2>
                    </div>
                </div>
            </div>

        </div>

        <div class="card mt-4">
            <div class="card-header">
                Recent Orders
            </div>

            <div class="card-body">
                <p>No Orders Yet.</p>
            </div>
        </div>

    </div>

</div>
<script>
document.querySelector('input[name="product_image"]').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            document.getElementById("previewImage").src = event.target.result;
            document.getElementById("previewImage").style.display = "block";

        }

        reader.readAsDataURL(file);

    }

});
</script>
<?php include("../includes/footer.php"); ?>