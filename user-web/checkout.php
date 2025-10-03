<?php
if (session_status() === PHP_SESSION_NONE) session_start();

include('../includes/db.php');

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='container my-5'><h3>Your cart is empty.</h3></div>";
    exit;
}

// Initialize total
$total = 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name           = trim($_POST['name']);
    $email          = trim($_POST['email']);
    $address        = trim($_POST['address']);
    $city           = trim($_POST['city']);
    $postal_code    = trim($_POST['postal_code']);
    $cell_no        = trim($_POST['cell_no']);
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $payment_status = ($payment_method === 'card') ? 'paid' : 'unpaid';

    // Calculate total
    foreach ($_SESSION['cart'] as $item) {
        if (!isset($item['product_id'])) continue;
        $product_id = intval($item['product_id']);
        $result = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
        if ($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);
            $total += $product['price'] * $item['quantity'];
        }
    }

    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : "NULL";

    $order_sql = "INSERT INTO orders (user_id, total, payment_method, payment_status, order_status, name, email, cell_no, address, city, postal_code)
              VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param(
    $stmt,
    'idssssssss',
    $user_id,
    $total,
    $payment_method,
    $payment_status,
    $name,
    $email,
    $cell_no,
    $address,
    $city,
    $postal_code
);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);


    // Insert order details
    foreach ($_SESSION['cart'] as $item) {
        if (!isset($item['product_id'])) continue;
        $product_id = intval($item['product_id']);
        $quantity = intval($item['quantity']);
        $shade_id = isset($item['shade_id']) ? intval($item['shade_id']) : "NULL";
        $size_id = isset($item['size_id']) ? intval($item['size_id']) : "NULL";

        $price_result = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
        if ($price_result && mysqli_num_rows($price_result) > 0) {
            $price = mysqli_fetch_assoc($price_result)['price'];
            mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, quantity, price, shade_id, size_id)
                                 VALUES ($order_id, $product_id, $quantity, $price, $shade_id, $size_id)");
        }
    }

    $_SESSION['cart'] = [];
    header("Location: order_success.php");
    exit;
}

// Pre-fill user info
$prefill = ['name' => '', 'email' => '', 'address' => '', 'dob' => '', 'work_phone' => '', 'cell_no' => '', 'category' => '', 'remarks' => ''];
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id"));
    if ($user) {
        $prefill['name'] = $user['name'];
        $prefill['email'] = $user['email'];
        $prefill['address'] = $user['address'];
        $prefill['cell_no'] = $user['cell_no'];
    }
}
?>

<?php include('chekout header.php'); ?>

<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">
  <h2 class="mb-5 text-center display-6 text-white" style="font-family: 'Playfair Display', serif;">Checkout</h2>

  <div class="row g-5">

    <!-- Cart Summary -->
    <div class="col-md-5">
      <div class="border p-4 rounded-4 shadow-sm bg-white">
        <h4 class="mb-4 text-uppercase" style="letter-spacing: 1px;">Cart Summary</h4>
        <table class="table table-borderless">
          <thead class="text-muted">
            <tr><th>Product</th><th>Qty</th></tr>
          </thead>
          <tbody>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item):
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                $shade_id = $item['shade_id'] ?? null;
                $size_id = $item['size_id'] ?? null;

                $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
                $shade_name = '-';
                $shade_color = '';
                if ($shade_id) {
                    $shade = mysqli_fetch_assoc(mysqli_query($conn, "SELECT shade_name, hex_code FROM product_shades WHERE id = $shade_id"));
                    if ($shade) {
                        $shade_name = $shade['shade_name'];
                        $shade_color = $shade['hex_code'];
                    }
                }

                $size_label = '-';
                if ($size_id) {
                    $size_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT size_label FROM product_sizes WHERE id = $size_id"));
                    $size_label = $size_row['size_label'] ?? '-';
                }

                $price = $product['price'];
                $subtotal = $price * $quantity;
                $total += $subtotal;
            ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($product['name']) ?></strong><br>
                  <small>PKR <?= number_format($price, 2) ?></small><br>
                  <?php if ($shade_name !== '-'): ?>
                    <small>Shade: <?= $shade_name ?>
                      <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background-color:<?= $shade_color ?>"></span>
                    </small><br>
                  <?php endif; ?>
                  <?php if ($size_label !== '-'): ?>
                    <small>Size: <?= $size_label ?></small>
                  <?php endif; ?>
                </td>
                <td><?= $quantity ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td class="text-end"><strong>Total:</strong></td>
              <td><strong>PKR <?= number_format($total, 2) ?></strong></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Checkout Form -->
    <div class="col-md-7">
      <div class="border p-4 rounded-4 shadow-sm bg-white">
        <h4 class="mb-4 text-uppercase">Shipping Details</h4>
       <form method="POST">
  <div class="row g-3">
    <!-- Full Name -->
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Full Name *" value="<?= htmlspecialchars($prefill['name']) ?>" required>
    </div>

    <!-- Email -->
    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Email *" value="<?= htmlspecialchars($prefill['email']) ?>" required>
    </div>

    <!-- Work Phone -->
    <div class="col-md-6">
      <input type="text" name="work_phone" class="form-control" placeholder="Work Phone (Optional)">
    </div>

    <!-- Cell No -->
    <div class="col-md-6">
      <input type="text" name="cell_no" class="form-control" placeholder="Cell No *" value="<?= htmlspecialchars($prefill['cell_no']) ?>" required>
    </div>

    <!-- Date of Birth -->
    <div class="col-md-6">
      <input type="date" name="dob" class="form-control" placeholder="Date of Birth">
    </div>

    <!-- Address -->
    <div class="col-md-6">
      <textarea name="address" class="form-control" placeholder="Full Shipping Address *" required><?= htmlspecialchars($prefill['address']) ?></textarea>
    </div>

    <!-- City -->
    <div class="col-md-6">
      <select name="city" class="form-select" required>
        <option value="">-- Select City --</option>
        <option value="Karachi">Karachi</option>
        <option value="Lahore">Lahore</option>
        <option value="Islamabad">Islamabad</option>
        <option value="Rawalpindi">Rawalpindi</option>
        <option value="Multan">Multan</option>
        <option value="Faisalabad">Faisalabad</option>
        <option value="Peshawar">Peshawar</option>
        <option value="Quetta">Quetta</option>
        <option value="Hyderabad">Hyderabad</option>
        <option value="Sialkot">Sialkot</option>
      </select>
    </div>

    <!-- Postal Code -->
    <div class="col-md-6">
      <input type="text" name="postal_code" class="form-control" placeholder="Postal Code *" required>
    </div>

    <!-- Category of Interest -->
    <div class="col-md-6">
      <select name="category" class="form-select" required>
        <option value="">-- Select Category of Interest --</option>
        <option value="Cosmetics">Cosmetics</option>
        <option value="Jewelry">Jewelry</option>
        <option value="Both">Both</option>
      </select>
    </div>

    <!-- Remarks -->
    <div class="col-12">
      <textarea name="remarks" class="form-control" placeholder="Additional Remarks / Notes"></textarea>
    </div>

    <!-- Payment Method -->
    <div class="col-12">
      <label class="form-label">Payment Method</label>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_method" value="cod" id="payCOD" checked>
        <label class="form-check-label" for="payCOD">Cash on Delivery</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="payment_method" value="card" id="payCard">
        <label class="form-check-label" for="payCard">Pay via Card</label>
      </div>
    </div>
  </div>

  <div class="mt-4 text-end">
    <button type="submit" class="btn btn-dark rounded-pill px-5 py-2">Place Order</button>
  </div>
</form>

        <!-- PayFast Sandbox Button -->
        <form action="https://sandbox.payfast.co.za/eng/process" method="POST" class="mt-3 text-end" id="payfastForm">
          <input type="hidden" name="merchant_id" value="10040746">
          <input type="hidden" name="merchant_key" value="xk41x6h6aeetu">
          <input type="hidden" name="amount" value="<?= number_format($total, 2, '.', '') ?>">
          <input type="hidden" name="item_name" value="Order by <?= htmlspecialchars($prefill['name']) ?>">
          <input type="hidden" name="return_url" value="http://localhost/address_book/user-web/order_success.php">
          <input type="hidden" name="cancel_url" value="http://localhost/address_book/user-web/checkout.php">
          <input type="hidden" name="notify_url" value="http://localhost/address_book/payment_notify.php">

          <button type="submit" class="btn btn-pink px-5 py-2 rounded-pill">Pay Now via PayFast</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  const codRadio = document.getElementById('payCOD');
  const cardRadio = document.getElementById('payCard');
  const payfastForm = document.getElementById('payfastForm');

  function togglePayFast() {
    payfastForm.style.display = cardRadio.checked ? 'block' : 'none';
  }

  codRadio.addEventListener('change', togglePayFast);
  cardRadio.addEventListener('change', togglePayFast);
  togglePayFast();
</script>

<?php include('user_footer.php'); ?>
