<?php
include('../includes/db.php');
include('admin_header.php');

// Update order status
if (isset($_GET['action']) && isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'complete') {
        mysqli_query($conn, "UPDATE orders SET order_status = 'completed' WHERE id = $order_id");
    } elseif ($action === 'cancel') {
        mysqli_query($conn, "UPDATE orders SET order_status = 'cancelled' WHERE id = $order_id");
    }
    header("Location: admin_orders.php");
    exit;
}
?>

<div class="container my-5">
  <h2 class="mb-4 table table-bordered align-middle bg-white rounded shadow-sm">Customer Orders</h2>

  <?php
  $order_sql = "SELECT o.*, u.name AS user_name
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC";

  $order_result = mysqli_query($conn, $order_sql);

  while ($order = mysqli_fetch_assoc($order_result)) {
      $order_id = $order['id'];
      $payment_method = strtoupper($order['payment_method'] ?? 'COD');
      $payment_status = ucfirst($order['payment_status'] ?? 'Unpaid');
      $order_status   = ucfirst($order['order_status'] ?? 'Pending');
  ?>
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
          <div>
            <strong>Order #<?= $order_id ?></strong> —
            <?= htmlspecialchars($order['user_name'] ?? $order['name'] ?? 'Guest') ?> —
            Total: PKR <?= number_format($order['total'], 2) ?> —
            Method: <?= $payment_method ?> —
            Payment: <span class="badge bg-<?= $payment_status === 'Paid' ? 'success' : 'warning' ?>"><?= $payment_status ?></span> —
            Status: <span class="badge bg-info"><?= $order_status ?></span> —
            Date: <?= $order['created_at'] ?>
          </div>
          <div>
            <?php if ($order['order_status'] === 'pending'): ?>
              <a href="?action=complete&id=<?= $order_id ?>" class="btn btn-sm btn-success">✔ Mark Completed</a>
              <a href="?action=cancel&id=<?= $order_id ?>" class="btn btn-sm btn-danger">✖ Cancel</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-6">
              <strong>Name:</strong> <?= htmlspecialchars($order['name']) ?><br>
              <strong>Email:</strong> <?= htmlspecialchars($order['email']) ?><br>
              <strong>Phone (Work):</strong> <?= htmlspecialchars($order['work_phone']) ?><br>
              <strong>Phone (Cell):</strong> <?= htmlspecialchars($order['cell_no']) ?><br>
              <strong>Date of Birth:</strong> <?= htmlspecialchars($order['dob']) ?><br>
            </div>
            <div class="col-md-6">
              <strong>Address:</strong> <?= htmlspecialchars($order['address']) ?><br>
              <strong>City:</strong> <?= htmlspecialchars($order['city']) ?><br>
              <strong>Postal Code:</strong> <?= htmlspecialchars($order['postal_code']) ?><br>
              <strong>Category:</strong> <?= htmlspecialchars($order['category']) ?><br>
              <strong>Remarks:</strong> <?= htmlspecialchars($order['remarks']) ?><br>
            </div>
          </div>

          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th>Product</th>
                <th>Shade</th>
                <th>Size</th>
                <th>Qty</th>
                <th>Price</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $details_sql = "SELECT od.*, p.name AS product_name,
                                   s.shade_name, s.hex_code,
                                   sz.size_label
                            FROM order_details od
                            JOIN products p ON od.product_id = p.id
                            LEFT JOIN product_shades s ON od.shade_id = s.id
                            LEFT JOIN product_sizes sz ON od.size_id = sz.id
                            WHERE od.order_id = $order_id";

            $details_result = mysqli_query($conn, $details_sql);
            while ($item = mysqli_fetch_assoc($details_result)):
            ?>
              <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= $item['shade_name'] ?? '-' ?></td>
                <td><?= $item['size_label'] ?? '-' ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>PKR <?= number_format($item['price'], 2) ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
  <?php } ?>
</div>

<?php include('footer.php'); ?>
