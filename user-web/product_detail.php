<?php


include('../includes/db.php');

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('Location: products.php');
  exit();
}

$product_id = intval($_GET['id']);

// Fetch product
$sql = "SELECT p.*, c.name AS category_name, s.name AS subcategory_name, p.category_id
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN subcategories s ON p.subcategory_id = s.id
        WHERE p.id = $product_id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
  echo "<h3 class='text-center my-5'>Product not found.</h3>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['name']) ?> - Product Details</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<?php include('user_header.php'); ?>

<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">

  <div class="row justify-content-center align-items-center g-5">
    <!-- Product Image -->
    <div class="col-md-5 text-center">
      <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>" 
           alt="<?= htmlspecialchars($product['name']) ?>" 
           class="img-fluid rounded shadow" 
           style="max-height: 450px; object-fit: cover;">
    </div>

    <!-- Product Info -->
    <div class="col-md-6">
      <div class="p-4 rounded-4 shadow-sm"
           style="background: rgba(255, 255, 255, 0.9); border: 1px solid #eee;">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p class="text-muted mb-2">PKR <?= number_format($product['price'], 2) ?></p>
        <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
        <p><strong>Subcategory:</strong> <?= htmlspecialchars($product['subcategory_name']) ?></p>

        <?php if (!empty($product['description'])): ?>
          <p class="mt-3"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <?php endif; ?>

        <!-- Add to Cart Form -->
        <form action="add_to_cart.php" method="POST" class="mt-4">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

          <!-- Shade Options for Cosmetics -->
          <?php if ($product['category_id'] == 1): ?>
            <?php
            $shade_sql = "SELECT * FROM product_shades WHERE product_id = $product_id";
            $shade_result = mysqli_query($conn, $shade_sql);
            if (mysqli_num_rows($shade_result) > 0):
            ?>
            <!-- Shade Image Preview -->
            <div id="shade-preview" class="mb-3 text-center" style="display:none;">
              <img id="shade-image" src="" alt="Selected Shade" class="img-fluid rounded" style="max-height: 200px;">
            </div>

            <div class="mb-3">
              <label class="form-label">Choose Shade:</label>
              <div class="d-flex gap-2 flex-wrap">
                <?php while ($shade = mysqli_fetch_assoc($shade_result)): ?>
                  <label style="cursor:pointer;">
                    <input type="radio" name="shade_id" value="<?= $shade['id'] ?>"
                      data-image="../assets/images/<?= $shade['shade_image'] ?>" required hidden>
                    <div style="
                      width: 35px; height: 35px; border-radius: 50%;
                      background-color: <?= $shade['hex_code'] ?? '#ccc' ?>;
                      border: 2px solid #999;">
                    </div>
                  </label>
                <?php endwhile; ?>
              </div>
            </div>
            <?php endif; ?>
          <?php endif; ?>

          <!-- Size Options for Jewelry -->
          <?php if ($product['category_id'] == 2): ?>
            <?php
            $size_sql = "SELECT * FROM product_sizes WHERE product_id = $product_id";
            $size_result = mysqli_query($conn, $size_sql);
            if (mysqli_num_rows($size_result) > 0):
            ?>
            <div class="mb-3">
              <label class="form-label">Choose Size:</label>
              <select name="size_id" class="form-select" required>
                <option value="">-- Select Size --</option>
                <?php while ($size = mysqli_fetch_assoc($size_result)): ?>
                  <option value="<?= $size['id'] ?>"><?= htmlspecialchars($size['size_label']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <?php endif; ?>
          <?php endif; ?>

          <!-- Quantity -->
          <div class="mb-3" style="max-width: 200px;">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" value="1" required>
          </div>

          <!-- Buttons -->
          <button type="submit" class="btn btn-dark">Add to Cart</button>
          <a href="products.php" class="btn btn-outline-secondary ms-2">Back to Products</a>
        </form>
      </div>
    </div>
  </div>
</div>
<br>
<br>
<br>
<br>
<br>
<?php include('user_footer.php'); ?>

<!-- JS for dynamic shade image preview -->
<script>
  const shadeRadios = document.querySelectorAll('input[name="shade_id"]');
  const shadePreview = document.getElementById('shade-preview');
  const shadeImage = document.getElementById('shade-image');

  shadeRadios.forEach(radio => {
    radio.addEventListener('change', function () {
      const imgSrc = this.dataset.image;
      if (imgSrc) {
        shadeImage.src = imgSrc;
        shadePreview.style.display = 'block';
      }
    });
  });
</script>

</body>
</html>
