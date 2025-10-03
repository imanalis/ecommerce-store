<?php
include('../includes/db.php');

$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
    die("Invalid category ID.");
}

// Check for related subcategories
$subcat_check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM subcategories WHERE category_id = $category_id");
$subcat_data = mysqli_fetch_assoc($subcat_check);
if ($subcat_data['total'] > 0) {
    header("Location: manage_categories.php?error=has_subcategories");
    exit();
}

// Check for related products
$product_check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE category_id = $category_id");
$product_data = mysqli_fetch_assoc($product_check);
if ($product_data['total'] > 0) {
    header("Location: manage_categories.php?error=has_products");
    exit();
}

// Delete the category
$query = "DELETE FROM categories WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $category_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: manage_categories.php?deleted=1");
    exit();
} else {
    echo "Error deleting category: " . mysqli_error($conn);
}
?>
