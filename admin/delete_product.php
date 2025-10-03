<?php
include('../includes/db.php');

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // First check if product exists
    $check = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
    if (mysqli_num_rows($check) == 0) {
        header("Location: manage_products.php?error=not_found");
        exit;
    }

    // Fetch image name (if any)
    $product = mysqli_fetch_assoc($check);
    $image = $product['image'];

    // Delete related records in proper order
    mysqli_query($conn, "DELETE FROM order_details WHERE product_id = $product_id"); // First delete order details
    mysqli_query($conn, "DELETE FROM shopping_cart WHERE product_id = $product_id"); // Then shopping cart items
    mysqli_query($conn, "DELETE FROM product_shades WHERE product_id = $product_id"); // Then product shades
    mysqli_query($conn, "DELETE FROM product_sizes WHERE product_id = $product_id"); // Then product sizes

    // Finally delete the product
    $delete = mysqli_query($conn, "DELETE FROM products WHERE id = $product_id");

    if ($delete) {
        // Delete image from disk
        if (!empty($image)) {
            $imagePath = "../assets/images/" . $image;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        header("Location: manage_products.php?deleted=1");
        exit;
    } else {
        header("Location: manage_products.php?error=db");
        exit;
    }
} else {
    header("Location: manage_products.php?error=missing_id");
    exit;
}
?>