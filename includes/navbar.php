<nav class="navbar navbar-expand-lg bg-white shadow-sm rounded mb-4">

<div class="container-fluid">

<input
class="form-control w-50"
type="search"
placeholder="Search Products, Orders..."
>

<div class="d-flex align-items-center">

<span class="me-4 fs-4">🔔</span>

<span class="me-4">
<?php echo date("d M Y"); ?>
</span>

<span class="fw-bold">
👤 <?php echo $_SESSION['user_name']; ?>
</span>

</div>

</div>

</nav>