<?php
include('../includes/db.php');

$success = '';
$error = '';

// Get category ID from URL
$category_id = $_GET['id'] ?? null;

if (!$category_id || !is_numeric($category_id)) {
    die("Invalid category ID.");
}

// Fetch existing category
$query = "SELECT * FROM categories WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $category_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);

if (!$category) {
    die("Category not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['category_name']);
    $new_status = $_POST['status'] === 'inactive' ? 'inactive' : 'active'; // default to active if invalid

    if (!empty($new_name)) {
        $update = "UPDATE categories SET name = ?, status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, 'ssi', $new_name, $new_status, $category_id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Category updated!";
            $category['name'] = $new_name;
            $category['status'] = $new_status;
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}
?>

<?php include('admin_header.php'); ?>

<div class="admin-container my-5">
    <h2 class="admin-heading style= table table-bordered align-middle bg-white rounded shadow-sm">  Edit Category</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="admin-card" style="  table table-bordered align-middle bg-white rounded shadow-sm max-width: 500px; margin: auto;">
        <div class="mb-3 ">
            <label for="category_name" class="form-label ">Category Name</label>
            <input type="text" id="category_name" name="category_name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <button type="submit" class="admin-btn">Update Category</button>
        <a href="manage_category.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
<br>
<br>
<br>
<br>
<?php include('footer.php'); ?>
