<?php
include('../includes/db.php');
include('admin_header.php');

// Fetch Top 10 Best-Selling Products
$productQuery = "
    SELECT p.name, SUM(od.quantity) AS total_sold
    FROM order_details od
    JOIN products p ON od.product_id = p.id
    GROUP BY od.product_id
    ORDER BY total_sold DESC
    LIMIT 10
";
$productResult = mysqli_query($conn, $productQuery);
$topProducts = mysqli_fetch_all($productResult, MYSQLI_ASSOC);

// Fetch Top 10 Customers
$customerQuery = "
    SELECT u.name, u.email, SUM(o.total) AS total_spent
    FROM orders o
    JOIN users u ON o.user_id = u.id
    GROUP BY o.user_id
    ORDER BY total_spent DESC
    LIMIT 10
";
$customerResult = mysqli_query($conn, $customerQuery);
$topCustomers = mysqli_fetch_all($customerResult, MYSQLI_ASSOC);
?>
<br>
<br>

<div class="container my-5">
    <h2 class="mb-4 able table-bordered align-middle bg-white rounded shadow-sm">Top 10 Best-Selling Products</h2>
    <table class="table table-bordered align-middle bg-white rounded shadow-sm">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Total Units Sold</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($topProducts)): ?>
                <?php foreach ($topProducts as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= $product['total_sold'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No sales data available.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <br>
    <br>

    <h2 class="my-4 able table-bordered align-middle bg-white rounded shadow-sm">Top 10 Customers</h2>
    <table class="table table-bordered align-middle bg-white rounded shadow-sm">
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Total Amount Spent</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($topCustomers)): ?>
                <?php foreach ($topCustomers as $customer): ?>
                    <tr>
                        <td><?= htmlspecialchars($customer['name']) ?></td>
                        <td><?= htmlspecialchars($customer['email']) ?></td>
                        <td>PKR <?= number_format($customer['total_spent'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No customer data available.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<br>
<br>
<?php include('footer.php'); ?>
