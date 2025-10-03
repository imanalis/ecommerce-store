<?php

include('../includes/db.php');


  include('admintitle.php');  // Include admin title
 include('admin_header.php'); 

?>
<br>
<br>
<div class="admin-wrapper">
    <div class="admin-container">
        <h2 class="admin-heading">Welcome to the Admin Dashboard</h2>
        <br>
        <p class="admin-subtext">Admin Dashboard Loaded — Ready to Manage Operations.</p>
<br>
<br>
        <div class="admin-row">
            <div class="admin-card admin-col-4 table table-bordered align-middle bg-white rounded shadow-sm">
                <h5 class="admin-card-title">Manage Products</h5>
                <p class="admin-card-text">Add, update, or remove products from the store.</p>
                <a href="manage_products.php" class="admin-btn">Go to Products</a>
            </div>

            <div class="admin-card admin-col-4 table table-bordered align-middle bg-white rounded shadow-sm">
                <h5 class="admin-card-title">Manage Categories</h5>
                <p class="admin-card-text">Create and manage product categories.</p>
                <a href="manage_categories.php" class="admin-btn">Go to Categories</a>
            </div>

            <div class="admin-card admin-col-4 table table-bordered align-middle bg-white rounded shadow-sm">
                <h5 class="admin-card-title">View Reports</h5>
                <p class="admin-card-text">View best-selling products and customer details.</p>
                <a href="view_reports.php" class="admin-btn">Go to Reports</a>
            </div>
        </div>
    </div>
</div>
<br>
<br>

<?php include('footer.php'); ?> <!-- Include footer -->
