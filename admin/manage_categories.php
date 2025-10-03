<?php
include('../includes/db.php');

// Fetch all categories
$query = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$categories = [];

if ($result && mysqli_num_rows($result) > 0) {
    $categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<?php include('admin_header.php'); ?>

<div class="container my-5">
    <h2 class="table table-bordered align-middle bg-white rounded shadow-sm">Manage Categories</h2>

    <!-- Success and Error Messages -->
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success text-center">✅ Category deleted successfully.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'has_subcategories'): ?>
        <div class="alert alert-warning text-center">⚠️ Cannot delete category: it has subcategories.</div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'has_products'): ?>
        <div class="alert alert-warning text-center">⚠️ Cannot delete category: it has products.</div>
    <?php endif; ?>
<br>
<br>
<br>
    <a href="add_category.php" class="btn btn-dark mb-3">Add New Category</a>
<br>
<br>
    <table class="table table-striped table-hover text-center  table table-bordered align-middle bg-white rounded shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Category Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><?= ucfirst($category['status'] ?? 'active') ?></td>
                        <td>
                            <a href="edit_category.php?id=<?= $category['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_category.php?id=<?= $category['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No categories found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<br>

<br>
<br>
<br>
<br>
<?php include('footer.php'); ?>
