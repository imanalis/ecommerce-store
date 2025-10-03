<?php

include('../includes/db.php');
?>

<head>
  <title>Blushé | Premium Cosmetics & Jewelry</title>
</head>
<body>

<?php include('user_header.php'); ?>

<!-- VIDEO HERO SECTION -->
<div class="hero-video-wrapper position-relative">
  <video autoplay muted loop playsinline class="w-100 h-100 object-fit-cover">
    <source src="../assets/video/v_5.mp4" type="video/mp4">
   
  </video>
  <div class="hero-overlay d-flex flex-column justify-content-center align-items-center text-white text-center px-3">
    <h1 class="display-4 fw-bold mb-3">Luxury, Redefined</h1>
    <p class="lead mb-4">Indulge in timeless beauty and elegance</p>
    <a href="products.php" class="btn btn-outline-light px-4 py-2">Shop Now</a>
  </div>
</div>

<!-- TRINITY RING PROMO -->
<section class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="../assets/images/TRINITY_rings.jpg" class="img-fluid rounded shadow" alt="Trinity Ring">
    </div>
    <div class="col-md-6 text-center">
      <h2 class="mb-3">The New Trinity Ring</h2>
      <p class="mb-4">Elegance meets symbolism in our latest masterpiece.</p>
      <a href="product_detail.php?id=44" class="btn btn-dark">Shop Now</a>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-4">New Products</h2>
    <div class="row">
      <?php
      $query = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
      $result = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
        <div class="col-md-3 mb-4">
          <div class="card border-0 shadow-sm h-100 product-card">
            <img src="../assets/images/<?= htmlspecialchars($row['image']) ?>" 
     class="card-img-top product-img"
     style="height: 250px; object-fit: contain; background-color: #f8f8f8;" 
     alt="<?= htmlspecialchars($row['name']) ?>">

            <div class="card-body text-center">
              <h5 class="card-title mb-2"><?= htmlspecialchars($row['name']) ?></h5>
              <p class="text-muted mb-2">PKR <?= number_format($row['price'], 2) ?></p>
             
              <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-dark">View Details</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>




<!-- CUSTOMER REVIEWS SECTION -->
<section class="bg-dark text-white py-5">
  <div class="container">
    <h2 class="text-center mb-4">Customer Reviews</h2>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="p-3 bg-black rounded shadow-sm">
          <p class="fst-italic">“Absolutely stunning! The quality and packaging are top-tier.”</p>
          <div class="text-end">- Areeba K.</div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="p-3 bg-black rounded shadow-sm">
          <p class="fst-italic">“Blushé nailed it.”</p>
          <div class="text-end">- Zara M.</div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="p-3 bg-black rounded shadow-sm">
          <p class="fst-italic">“Delivery was quick, and the ring fits perfectly. Very elegant.”</p>
          <div class="text-end">- Hira S.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('user_footer.php'); ?>
