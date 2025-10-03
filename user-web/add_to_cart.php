<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity   = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $shade_id   = isset($_POST['shade_id']) ? intval($_POST['shade_id']) : null;
    $size_id    = isset($_POST['size_id']) ? intval($_POST['size_id']) : null;
    $redirect_back = $_SERVER['HTTP_REFERER'] ?? 'products.php';

    // Validate product
    $check_product = mysqli_query($conn, "SELECT id FROM products WHERE id = $product_id");
    if (mysqli_num_rows($check_product) === 0) {
        header("Location: $redirect_back");
        exit();
    }

    // Shade required?
    $shade_required_q = mysqli_query($conn, "SELECT COUNT(*) AS count FROM product_shades WHERE product_id = $product_id");
    $shade_required = mysqli_fetch_assoc($shade_required_q)['count'] > 0;
    if ($shade_required && !$shade_id) {
        header("Location: product_detail.php?id=$product_id");
        exit();
    }

    // Size required?
    $size_required_q = mysqli_query($conn, "SELECT COUNT(*) AS count FROM product_sizes WHERE product_id = $product_id");
    $size_required = mysqli_fetch_assoc($size_required_q)['count'] > 0;
    if ($size_required && !$size_id) {
        header("Location: product_detail.php?id=$product_id");
        exit();
    }

    // ✅ Generate unique key for each product+shade+size combo
    $cart_key = $product_id;
    if ($shade_id !== null) $cart_key .= "_shade" . $shade_id;
    if ($size_id !== null)  $cart_key .= "_size" . $size_id;

    // ✅ If item already in cart, just increase quantity
    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$cart_key] = [
            'product_id' => $product_id,
            'quantity'   => $quantity,
            'shade_id'   => $shade_id,
            'size_id'    => $size_id
        ];
    }

    header("Location: $redirect_back");
    exit();
}
?>
