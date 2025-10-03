<?php



// Count cart items
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
  }
}

// Fetch categories for Shop dropdown
$categories = mysqli_query($conn, "SELECT id, name FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blushé</title>
  <link rel="stylesheet" href="../assets/css/user.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" />
  
</head>
<body>

<!-- Transparent Navbar with Centered Logo -->
<nav class="navbar navbar-expand-lg user-navbar fixed-top py-3">
  <div class="container position-relative">

    <!-- Left Side: Home + Shop -->
    <ul class="navbar-nav d-flex flex-row">
      <li class="nav-item mx-2">
        <a class="nav-link" href="index.php">Home</a>
      </li>
      <li class="nav-item dropdown mx-2">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          Shop
        </a>
        <ul class="dropdown-menu">
          <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
            <li><a class="dropdown-item" href="products.php?category=<?= $cat['id'] ?>">
              <?= htmlspecialchars($cat['name']) ?>
            </a></li>
          <?php endwhile; ?>
        </ul>
      </li>
      <li class="nav-item mx-2">
        <a class="nav-link" href="contact.php">Contact</a>
      </li>
    </ul>

    <!-- Centered Logo -->
    <a class="navbar-brand fw-bold fs-4 text-uppercase" href="index.php" style="letter-spacing: 2px; color: black;">
      Blushé
    </a>

    <!-- Right Side: Cart Icon + Profile Icon + Text Links -->
<div class="d-flex align-items-center ms-auto">

  <!-- Cart Icon -->
  <a class="nav-link position-relative text-dark me-3" href="cart.php">
    <i class="bi bi-bag fs-5"></i>
    <?php if ($cart_count > 0): ?>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">
        <?= $cart_count ?>
      </span>
    <?php endif; ?>
  </a>

  

  <!-- Auth Text Links -->
  <?php if (isset($_SESSION['user_id'])): ?>
    <a class="nav-link text-dark me-2" href="profile.php">Profile</a>
    <a class="nav-link text-dark" href="../logout.php">Logout</a>
  <?php else: ?>
    <a class="nav-link text-dark me-2" href="../login.php">Login</a>
    <a class="nav-link text-dark" href="../register.php">Register</a>
  <?php endif; ?>

</div>

    

  </div>
</nav>

<!-- Add margin below navbar -->
<div style="margin-top: 80px;"></div>
