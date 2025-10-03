<?php

include('../includes/db.php');

// Pagination setup
$limit = 12;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Filters
$category_id = isset($_GET['category']) ? intval($_GET['category']) : null;
$subcategory_id = isset($_GET['subcategory']) ? intval($_GET['subcategory']) : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : null;

// Base query
$query = "SELECT * FROM products WHERE status = 'active'";
if ($category_id) {
    $query .= " AND category_id = $category_id";
}
if ($subcategory_id) {
    $query .= " AND subcategory_id = $subcategory_id";
}
if ($search) {
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $query .= " AND name LIKE '%$searchEscaped%'";
}
$query .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $query);

// Total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
if ($category_id) {
    $countQuery .= " AND category_id = $category_id";
}
if ($subcategory_id) {
    $countQuery .= " AND subcategory_id = $subcategory_id";
}
if ($search) {
    $countQuery .= " AND name LIKE '%$searchEscaped%'";
}
$totalResult = mysqli_query($conn, $countQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$totalProducts = $totalRow['total'];
$totalPages = ceil($totalProducts / $limit);

// Fetch subcategories if category selected
$subcategories = [];
if ($category_id) {
    $subcat_sql = "SELECT * FROM subcategories WHERE category_id = $category_id";
    $subcat_result = mysqli_query($conn, $subcat_sql);
    while ($row = mysqli_fetch_assoc($subcat_result)) {
        $subcategories[] = $row;
    }
}
?>

<head>
    <title>All Products - Blushé</title>
</head>
<body>

<?php include('user_header.php'); ?>

<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">

    <h2 class="text-center mb-4 text-white">All Products</h2>

    <!-- Filter Form -->
    <form method="GET" class="row g-3 justify-content-center mb-5">
        <!-- Category Filter -->
        <div class="col-md-3">
            <?php
            $allCategories = mysqli_query($conn, "SELECT id, name FROM categories");
            ?>
            <select name="category" class="form-select" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php while ($cat = mysqli_fetch_assoc($allCategories)) { ?>
                    <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Subcategory Filter -->
        <?php if (!empty($subcategories)) { ?>
            <div class="col-md-3">
                <select name="subcategory" class="form-select" onchange="this.form.submit()">
                    <option value="">All Subcategories</option>
                    <?php foreach ($subcategories as $subcat) { ?>
                        <option value="<?= $subcat['id'] ?>" <?= $subcategory_id == $subcat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($subcat['name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        <?php } ?>

        <!-- Search -->
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100">Search</button>
        </div>
    </form>

    <!-- Product Cards -->
    <div class="row">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)) {
                $pid = $row['id'];
                $shade_check = mysqli_query($conn, "SELECT COUNT(*) AS count FROM product_shades WHERE product_id = $pid");
                $shade_data = mysqli_fetch_assoc($shade_check);
                $has_shades = $shade_data['count'] > 0;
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
                            <a href="product_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-dark mb-2 w-100">View Details</a>
                            <?php if (!$has_shades): ?>
                                <form action="add_to_cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <!-- <button type="submit" class="btn btn-sm btn-dark w-100">Add to Cart</button> -->
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">No products found matching your filters.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include('user_footer.php'); ?>
