<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . '/../includes/db.php');

// SECURITY CHECK: Allow only admins
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: ../login.php");
    exit();
}

// PREVENT BROWSER CACHING
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

  <!-- Custom Admin CSS -->
  <link rel="stylesheet" href="../assets/css/admin.css" />

  <!-- Cache Control for HTML -->
  <meta http-equiv="Cache-Control" content="no-store" />
</head>
<body class="admin-wrapper" style="background: url('../assets/images/admin bg.jpg') no-repeat center center / cover;">


  <nav class="navbar navbar-expand-lg admin-navbar">
    <div class="container-fluid">
      <a class="navbar-brand" href="admin_index.php">
        <img src="../assets/images/logo.png" alt="Admin Logo" height="100" class="me-2">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <!-- Centered Nav Items -->
        <ul class="navbar-nav mx-auto gap-2">
          <li class="nav-item">
            <a class="nav-link" href="manage_products.php">Manage Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="manage_categories.php">Manage Categories</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="view_reports.php">View Reports</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="view_contacts.php">Customer Feedback</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="admin_orders.php">Orders</a>
          </li>
        </ul>

        <!-- Right Side Actions -->
        <ul class="navbar-nav d-flex flex-row gap-2">
          <li class="nav-item">
            <a class="nav-link text-white" href="admin_register.php">+ Register Admin</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-light" href="../logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
