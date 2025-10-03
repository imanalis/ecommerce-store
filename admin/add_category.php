<?php
include('../includes/db.php');

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $status = isset($_POST['status']) && $_POST['status'] === 'inactive' ? 'inactive' : 'active';

    if (!empty($category_name)) {
        $query = "INSERT INTO categories (name, status) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $category_name, $status);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Category added successfully!";
        } else {
            $error = "Error adding category: " . mysqli_error($conn);
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}
?>

<?php include('admin_header.php'); ?>

<div class="admin-container my-5">
    <h2 class="admin-heading">Add New Category</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="admin-card" style="max-width: 500px; margin: auto;">
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" id="category_name" name="category_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <button type="submit" class="admin-btn">Add Category</button>
        <a href="manage_category.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>
