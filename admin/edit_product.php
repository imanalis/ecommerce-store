<?php
include('../includes/db.php');

$product_id = intval($_GET['id']);

$productQuery = "SELECT * FROM products WHERE id = $product_id";
$productResult = mysqli_query($conn, $productQuery);
$product = mysqli_fetch_assoc($productResult);

$catQuery = "SELECT * FROM categories";
$catResult = mysqli_query($conn, $catQuery);
$categories = mysqli_fetch_all($catResult, MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $targetPath = "../assets/images/" . basename($image);
        move_uploaded_file($tmpName, $targetPath);
    } else {
        $image = $product['image'];
    }

    $updateQuery = "UPDATE products SET name=?, description=?, price=?, category_id=?, image=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, 'ssdisi', $name, $description, $price, $category_id, $image, $product_id);
    mysqli_stmt_execute($stmt);

    // Shades for cosmetics
    if ($category_id == 1) {
        if (!empty($_POST['existing_shade_ids'])) {
            $kept_ids = implode(',', array_map('intval', $_POST['existing_shade_ids']));
            mysqli_query($conn, "DELETE FROM product_shades WHERE product_id = $product_id AND id NOT IN ($kept_ids)");
        } else {
            mysqli_query($conn, "DELETE FROM product_shades WHERE product_id = $product_id");
        }

        foreach ($_POST['existing_shade_ids'] as $i => $sid) {
            $shade_name = mysqli_real_escape_string($conn, $_POST['existing_shade_name'][$i]);
            $hex_code = mysqli_real_escape_string($conn, $_POST['existing_hex_code'][$i]);
            $shade_image = $_POST['existing_shade_image'][$i];

            if (!empty($_FILES['existing_shade_image_file']['name'][$i])) {
                $filename = uniqid('shade_') . '.' . pathinfo($_FILES['existing_shade_image_file']['name'][$i], PATHINFO_EXTENSION);
                $target = "../assets/images/$filename";
                move_uploaded_file($_FILES['existing_shade_image_file']['tmp_name'][$i], $target);
                $shade_image = $filename;
            }

            $stmt = mysqli_prepare($conn, "UPDATE product_shades SET shade_name=?, hex_code=?, shade_image=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'sssi', $shade_name, $hex_code, $shade_image, $sid);
            mysqli_stmt_execute($stmt);
        }

        if (!empty($_POST['new_shade_name'])) {
            foreach ($_POST['new_shade_name'] as $i => $name) {
                $name = mysqli_real_escape_string($conn, $name);
                $hex = mysqli_real_escape_string($conn, $_POST['new_hex_code'][$i]);
                $shade_image = '';

                if (!empty($_FILES['new_shade_image']['name'][$i])) {
                    $filename = uniqid('shade_new_') . '.' . pathinfo($_FILES['new_shade_image']['name'][$i], PATHINFO_EXTENSION);
                    $target = "../assets/images/$filename";
                    move_uploaded_file($_FILES['new_shade_image']['tmp_name'][$i], $target);
                    $shade_image = $filename;
                }

                $stmt = mysqli_prepare($conn, "INSERT INTO product_shades (product_id, shade_name, hex_code, shade_image) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, 'isss', $product_id, $name, $hex, $shade_image);
                mysqli_stmt_execute($stmt);
            }
        }
    }

    header("Location: manage_products.php");
    exit;
}

// Get shades if cosmetic
$shades = [];
if ($product['category_id'] == 1) {
    $shadeQuery = "SELECT * FROM product_shades WHERE product_id = $product_id";
    $shadeResult = mysqli_query($conn, $shadeQuery);
    $shades = mysqli_fetch_all($shadeResult, MYSQLI_ASSOC);
}
?>

<?php include('admin_header.php'); ?>

<div class="container my-5" >
    <h2 class="table table-bordered align-middle bg-white rounded shadow-sm">Edit Product</h2>
    <form method="POST" enctype="multipart/form-data" >
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= $product['price'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($product['category_id'] == 1): ?>
            <div class="mb-3 border p-3 rounded">
                <h5>Shades (for Cosmetics)</h5>
                <div id="shades_container">
                    <?php foreach ($shades as $shade): ?>
                        <div class="mb-3 row g-2 align-items-center">
                            <input type="hidden" name="existing_shade_ids[]" value="<?= $shade['id'] ?>">
                            <input type="hidden" name="existing_shade_image[]" value="<?= $shade['shade_image'] ?>">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="existing_shade_name[]" value="<?= htmlspecialchars($shade['shade_name']) ?>" required>
                            </div>
                            <div class="col-md-3">
                                <input type="color" class="form-control form-control-color" name="existing_hex_code[]" value="<?= $shade['hex_code'] ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="file" class="form-control" name="existing_shade_image_file[]">
                                <small>Current: <?= $shade['shade_image'] ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="new_shades"></div>

                <button type="button" class="btn btn-outline-primary btn-sm" id="add_shade_btn">+ Add New Shade</button>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" class="form-control" id="image" name="image">
            <?php if (!empty($product['image'])): ?>
                <br>
                <img src="../assets/images/<?= $product['image'] ?>" alt="Product Image" width="120">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-dark">Update Product</button>
    </form>
</div>

<script>
document.getElementById('add_shade_btn')?.addEventListener('click', function () {
    const shadeDiv = document.createElement('div');
    shadeDiv.className = 'mb-3 row g-2 align-items-center';
    shadeDiv.innerHTML = `
        <div class="col-md-4">
            <input type="text" class="form-control" name="new_shade_name[]" placeholder="Shade Name" required>
        </div>
        <div class="col-md-3">
            <input type="color" class="form-control form-control-color" name="new_hex_code[]" value="#ff0000">
        </div>
        <div class="col-md-4">
            <input type="file" class="form-control" name="new_shade_image[]">
        </div>
    `;
    document.getElementById('new_shades').appendChild(shadeDiv);
});
</script>

<?php include('footer.php'); ?>
