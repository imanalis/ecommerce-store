<?php


include('../includes/db.php');

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='container my-5'><h3>Your cart is empty.</h3></div>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $work_phone  = mysqli_real_escape_string($conn, $_POST['work_phone']);
    $cell_phone  = mysqli_real_escape_string($conn, $_POST['cell_phone']);
    $dob         = mysqli_real_escape_string($conn, $_POST['dob']);
    $category    = mysqli_real_escape_string($conn, $_POST['category']);
    $remarks     = mysqli_real_escape_string($conn, $_POST['remarks']);
    $order_date  = date('Y-m-d H:i:s');

    // Insert into orders table
   $insert_order = "INSERT INTO orders (customer_name, address, email, work_phone, cell_phone, dob, category, remarks, order_date)
                 VALUES ('$name', '$address', '$email', '$work_phone', '$cell_phone', '$dob', '$category', '$remarks', '$order_date')";


    if (mysqli_query($conn, $insert_order)) {
        $order_id = mysqli_insert_id($conn);

        // Insert each cart item
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $quantity = $item['quantity'];
            $shade_id = $item['shade_id'] ?? null;

            $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, shade_id)
                            VALUES ($order_id, $product_id, $quantity, " . ($shade_id ? $shade_id : "NULL") . ")";

            mysqli_query($conn, $insert_item);
        }

        // Clear the cart
        unset($_SESSION['cart']);

        // Redirect or show confirmation
        echo "<div class='container my-5'><h3>Thank you! Your order has been placed successfully.</h3></div>";
    } else {
        echo "<div class='container my-5'><h3>Something went wrong while placing your order. Please try again.</h3></div>";
    }
} else {
    header("Location: checkout.php");
    exit;
}
?>
