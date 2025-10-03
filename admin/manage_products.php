<?php
include('../includes/db.php');

// Fetch all products
$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}

$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php include('admin_header.php'); ?>

<div class="admin-container my-5">
    <h2 class="admin-heading style= table table-bordered align-middle bg-white rounded shadow-sm">Manage Products</h2>

    <a href="add_product.php" class="btn btn-dark mb-4 d-inline-block">Add New Product</a>

    <table class="table table-striped table-hover align-middle text-center table table-bordered align-middle bg-white rounded shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Shade</th>
                <th>Size</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>

                        <!-- Category Name -->
                        <td>
                            <?php
                            $catQuery = "SELECT name FROM categories WHERE id = ?";
                            $stmt = mysqli_prepare($conn, $catQuery);
                            mysqli_stmt_bind_param($stmt, "i", $product['category_id']);
                            mysqli_stmt_execute($stmt);
                            $catResult = mysqli_stmt_get_result($stmt);
                            $category = mysqli_fetch_assoc($catResult);
                            echo htmlspecialchars($category['name'] ?? 'Unknown');
                            ?>
                        </td>

                        <td>PKR <?= number_format($product['price'], 2) ?></td>

                        <!-- Shade -->
                        <td>
                            <?php
                            $pid = $product['id'];
                            $shade_sql = "SELECT DISTINCT shade FROM product_shades WHERE product_id = $pid AND shade IS NOT NULL AND shade != ''";
                            $shade_result = mysqli_query($conn, $shade_sql);
                            $shades = [];
                            while ($row = mysqli_fetch_assoc($shade_result)) {
                                $shades[] = $row['shade'];
                            }
                            echo !empty($shades) ? implode(', ', $shades) : '-';
                            ?>
                        </td>

                        <!-- Size -->
                        <td>
                            <?php
                            $size_sql = "SELECT DISTINCT size FROM product_shades WHERE product_id = $pid AND size IS NOT NULL AND size != ''";
                            $size_result = mysqli_query($conn, $size_sql);
                            $sizes = [];
                            while ($row = mysqli_fetch_assoc($size_result)) {
                                $sizes[] = $row['size'];
                            }
                            echo !empty($sizes) ? implode(', ', $sizes) : '-';
                            ?>
                        </td>

                        <!-- Image -->
                        <td>
                            <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>" 
                                 height="60"
                                 style="border-radius: 10px; object-fit: cover; box-shadow: 0 4px 8px rgba(0,0,0,0.1);" />
                        </td>

                        <!-- Actions -->
                        <td>
                            <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm mb-1">Edit</a>
                            <a href="delete_product.php?id=<?= $product['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this product?')" 
                               class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">No products found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<br>
<br>
<br>
<br>
<?php include('footer.php'); ?>
