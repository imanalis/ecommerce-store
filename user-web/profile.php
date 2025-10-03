<?php
include('../includes/db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = false;
$password_msg = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $address     = $_POST['address'];
    $dob         = $_POST['dob'];
    $work_phone  = $_POST['work_phone'];
    $cell_no     = $_POST['cell_no'];
    $remarks     = $_POST['remarks'];

    $update = "UPDATE users SET name=?, email=?, address=?, dob=?, work_phone=?, cell_no=?, remarks=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $email, $address, $dob, $work_phone, $cell_no, $remarks, $user_id);
    mysqli_stmt_execute($stmt);
    $success = true;
}

// Fetch user
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($res);

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass     = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (!password_verify($current_pass, $user['password'])) {
        $password_msg = '<div class="alert alert-danger">Current password is incorrect.</div>';
    } elseif ($new_pass !== $confirm_pass) {
        $password_msg = '<div class="alert alert-warning">New passwords do not match.</div>';
    } elseif (strlen($new_pass) < 6) {
        $password_msg = '<div class="alert alert-warning">Password must be at least 6 characters.</div>';
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hashed' WHERE id = $user_id");
        $password_msg = '<div class="alert alert-success">Password updated successfully!</div>';
    }
}
?>

<?php include('user_header.php'); ?>

<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">

  <div class="mx-auto p-5 rounded-4 shadow bg-white" style="max-width: 720px;">
    <h2 class="mb-4 text-center" style="font-family: 'Playfair Display', serif;">My Profile</h2>

    <?php if ($success): ?>
      <div class="alert alert-success text-center">Profile updated successfully!</div>
    <?php endif; ?>

    <!-- Profile Info Form -->
    <form method="POST">
  <input type="hidden" name="update_profile" value="1">
  <div class="row g-3">
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Full Name *" value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Email Address *" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>

    <div class="col-md-6">
      <input type="text" name="cell_no" class="form-control" placeholder="Mobile Number *" value="<?= htmlspecialchars($user['cell_no']) ?>" required>
    </div>
    <div class="col-md-6">
      <input type="text" name="work_phone" class="form-control" placeholder="Work Phone (Optional)" value="<?= htmlspecialchars($user['work_phone']) ?>">
    </div>

    <div class="col-md-6">
      <input type="date" name="dob" class="form-control" placeholder="Date of Birth" value="<?= $user['dob'] ?>">
    </div>
    <div class="col-md-6">
      <select name="city" class="form-select" required>
        <option value="">-- Select City --</option>
        <option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Peshawar') ? 'selected' : '' ?>>Peshawar</option>
<option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Islamabad') ? 'selected' : '' ?>>Islamabad</option>
<option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Quetta') ? 'selected' : '' ?>>Quetta</option>
<option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Multan') ? 'selected' : '' ?>>Multan</option>
<option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Lahore') ? 'selected' : '' ?>>Lahore</option>
<option value="Karachi" <?= (isset($user['city']) && $user['city'] === 'Rawalpindi') ? 'selected' : '' ?>>Rawalpindi</option>

      </select>
    </div>

    <div class="col-12">
      <textarea name="address" class="form-control" placeholder="Residential Address *" required><?= htmlspecialchars($user['address']) ?></textarea>
    </div>

    <div class="col-12">
      <textarea name="remarks" class="form-control" placeholder="Any Feedback?"><?= htmlspecialchars($user['remarks']) ?></textarea>
    </div>

    <div class="col-12 text-muted small">
      <i class="bi bi-info-circle"></i> Your personal info helps us provide tailored delivery and service experiences.
    </div>
  </div>

  <div class="mt-4 text-end">
    <button type="submit" class="btn btn-dark px-4 py-2">Update Profile</button>
  </div>
</form>


    <!-- Password Change Section -->
    <hr class="my-5">
    <h4 class="mb-3">Change Password</h4>
    <?= $password_msg ?>
    <form method="POST">
      <input type="hidden" name="change_password" value="1">
      <div class="mb-3">
        <input type="password" name="current_password" class="form-control" placeholder="Current Password *" required>
      </div>
      <div class="mb-3">
        <input type="password" name="new_password" class="form-control" placeholder="New Password *" required>
      </div>
      <div class="mb-3">
        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm New Password *" required>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-secondary">Change Password</button>
      </div>
    </form>

  </div>



<div class="mx-auto p-5 rounded-4 shadow bg-white mt-5" style="max-width: 720px;">
  <h4 class="mb-3 text-center" style="font-family: 'Playfair Display', serif;">Order History</h4>

  <?php
  $orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

  if (mysqli_num_rows($orders) === 0): ?>
    <p class="text-center">You haven’t placed any orders yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($o = mysqli_fetch_assoc($orders)): ?>
          <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= $o['created_at'] ?></td>
            <td>PKR <?= number_format($o['total'], 2) ?></td>
            <td><?= ucfirst($o['payment_status']) ?> (<?= strtoupper($o['payment_method']) ?>)</td>
            <td><span class="badge bg-info"><?= ucfirst($o['order_status']) ?></span></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#details<?= $o['id'] ?>">View</button>
            </td>
          </tr>
          <tr class="collapse" id="details<?= $o['id'] ?>">
            <td colspan="6">
              <?php
              $details = mysqli_query($conn, "
                SELECT od.*, p.name AS product_name,
                      s.shade_name, sz.size_label
                FROM order_details od
                JOIN products p ON od.product_id = p.id
                LEFT JOIN product_shades s ON od.shade_id = s.id
                LEFT JOIN product_sizes sz ON od.size_id = sz.id
                WHERE od.order_id = {$o['id']}
              ");
              ?>
              <ul class="mb-0">
                <?php while ($item = mysqli_fetch_assoc($details)): ?>
                  <li>
                    <strong><?= htmlspecialchars($item['product_name']) ?></strong>
                    — Qty: <?= $item['quantity'] ?>
                    — Shade: <?= $item['shade_name'] ?? '-' ?>
                    — Size: <?= $item['size_label'] ?? '-' ?>
                    — PKR <?= number_format($item['price'], 2) ?>
                  </li>
                <?php endwhile; ?>
              </ul>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>



</div>

<?php include('user_footer.php'); ?>
