<?php
include('../includes/db.php');
include('user_header.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle remove
if (isset($_GET['remove'])) {
    $remove_key = $_GET['remove'];
    unset($_SESSION['cart'][$remove_key]);
    header("Location: cart.php");
    exit;
}

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $key => $qty) {
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = max(1, intval($qty));
        }
    }
    header("Location: cart.php");
    exit;
}
?>


<div class="page-wrapper" style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover; padding: 40px 0;">
  <div class="container my-5">
    <?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
      <div class="empty-cart-box">
        <h3 class="mb-3">🛒 Your cart is empty</h3>
        <a href="products.php" class="btn btn-dark">← Continue Shopping</a>
      </div>
    <?php else: ?>
      <div class="bg-white rounded shadow-sm p-4 mb-4">
      <h2 class="mb-4 text-dark">Your Cart</h2>

      <form method="post">
        <table class="table table-bordered align-middle bg-white rounded shadow-sm">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Shade</th>
              <th>Size</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Subtotal</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $total = 0;
          foreach ($_SESSION['cart'] as $key => $cart_item):
              $product_id = isset($cart_item['product_id']) ? intval($cart_item['product_id']) : 0;
              $quantity = $cart_item['quantity'];
              $shade_id = $cart_item['shade_id'] ?? null;
              $size_id = $cart_item['size_id'] ?? null;

              $product_result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
              $product = mysqli_fetch_assoc($product_result);
              if (!$product) continue;

              // Shade
              $shade_name = "-";
              $shade_swatch = "";
              if ($shade_id) {
                  $shade_result = mysqli_query($conn, "SELECT shade_name, hex_code FROM product_shades WHERE id = $shade_id");
                  if ($shade = mysqli_fetch_assoc($shade_result)) {
                      $shade_name = $shade['shade_name'];
                      $shade_swatch = $shade['hex_code'];
                  }
              }

              // Size
              $size_name = "-";
              if ($size_id) {
                  $size_result = mysqli_query($conn, "SELECT size_label FROM product_sizes WHERE id = $size_id");
                  if ($size_row = mysqli_fetch_assoc($size_result)) {
                      $size_name = $size_row['size_label'];
                  }
              }

              $subtotal = $product['price'] * $quantity;
              $total += $subtotal;
          ?>
            <tr>
              <td>
                <strong><?= htmlspecialchars($product['name']) ?></strong><br>
                <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" alt="" style="height: 60px;">
              </td>
              <td>
                <?= htmlspecialchars($shade_name) ?>
                <?php if ($shade_swatch): ?>
                  <span class="shade-swatch" style="background-color:<?= $shade_swatch ?>"></span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($size_name) ?></td>
              <td>
                <input type="number" name="quantities[<?= htmlspecialchars($key) ?>]" value="<?= $quantity ?>" min="1" class="form-control" style="width: 70px;">
              </td>
              <td>PKR <?= number_format($product['price'], 2) ?></td>
              <td>PKR <?= number_format($subtotal, 2) ?></td>
              <td>
                <a href="cart.php?remove=<?= urlencode($key) ?>" class="btn btn-sm btn-dark">Remove</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-end"><strong>Total:</strong></td>
              <td colspan="2"><strong>PKR <?= number_format($total, 2) ?></strong></td>
            </tr>
          </tfoot>
        </table>

        <div class="d-flex justify-content-between">
          <a href="products.php" class="btn btn-secondary">← Continue Shopping</a>
          <div class="d-flex gap-2">
            <button type="submit" name="update_cart" class="btn btn-dark">Update Cart</button>
            <a href="checkout.php" class="btn btn-dark">Proceed to Checkout</a>
          </div>
        </div>
      </form>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include('user_footer.php'); ?>
