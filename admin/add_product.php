<?php
include('../includes/db.php'); // Database connection

// Fetch categories
$query = "SELECT * FROM categories";
$result = mysqli_query($conn, $query);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $subcategory_id = intval($_POST['subcategory_id']);
    $status = 'active'; // Default status

    // Image upload
    $image = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $uploadDir = "../assets/images/";
    $targetPath = $uploadDir . basename($image);

    if (move_uploaded_file($tmpName, $targetPath)) {
        $query = "INSERT INTO products (name, description, price, category_id, subcategory_id, image, status)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssdiiss', $name, $description, $price, $category_id, $subcategory_id, $image, $status);
            mysqli_stmt_execute($stmt);
            $product_id = mysqli_insert_id($conn); // Get last inserted product ID
            mysqli_stmt_close($stmt);

            // Insert shades for cosmetics
            if ($category_id == 1 && !empty($_POST['shade_name'])) {
                $shade_names = $_POST['shade_name'];
                $hex_codes = $_POST['hex_code'];
                $shade_images = $_FILES['shade_image'];

                for ($i = 0; $i < count($shade_names); $i++) {
                    $shade_name = mysqli_real_escape_string($conn, $shade_names[$i]);
                    $hex_code = mysqli_real_escape_string($conn, $hex_codes[$i]);
                    
                    // Handle shade image upload
                    $shade_image_name = '';
                    if (!empty($shade_images['name'][$i])) {
                        $ext = pathinfo($shade_images['name'][$i], PATHINFO_EXTENSION);
                        $shade_image_name = "shade_{$product_id}_" . uniqid() . '.' . $ext;
                        $shade_target_path = $uploadDir . $shade_image_name;
                        
                        if (!move_uploaded_file($shade_images['tmp_name'][$i], $shade_target_path)) {
                            $shade_image_name = ''; // If upload fails
                        }
                    }

                    $insertShade = "INSERT INTO product_shades (product_id, shade_name, hex_code, shade_image) 
                                   VALUES (?, ?, ?, ?)";
                    $shadeStmt = mysqli_prepare($conn, $insertShade);
                    mysqli_stmt_bind_param($shadeStmt, 'isss', $product_id, $shade_name, $hex_code, $shade_image_name);
                    mysqli_stmt_execute($shadeStmt);
                }
            }
            // Insert sizes for jewelry
            elseif ($category_id == 2 && !empty($_POST['size'])) {
                $sizes = is_array($_POST['size']) ? $_POST['size'] : [$_POST['size']];
                
                foreach ($sizes as $size) {
                    $size = mysqli_real_escape_string($conn, $size);
                    $insertSize = "INSERT INTO product_sizes (product_id, size_label) VALUES (?, ?)";
                    $sizeStmt = mysqli_prepare($conn, $insertSize);
                    mysqli_stmt_bind_param($sizeStmt, 'is', $product_id, $size);
                    mysqli_stmt_execute($sizeStmt);
                }
            }

            header("Location: manage_products.php?added=1");
            exit;
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    } else {
        $error = "Image upload failed.";
    }
}
?>

<?php include('admin_header.php'); ?>

<div class="container my-5">
    <h2 class="mb-4">Add New Product</h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" id="productForm">
        <!-- Product Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label for="price" class="form-label">Price (PKR)</label>
            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Subcategory -->
        <div class="mb-3">
            <label for="subcategory_id" class="form-label">Subcategory</label>
            <select class="form-select" id="subcategory_id" name="subcategory_id" required>
                <option value="">-- Select Subcategory --</option>
            </select>
        </div>

        <!-- Shade Section (Cosmetics) -->
        <div class="mb-3 border p-3 rounded" id="shade_section" style="display: none;">
            <h5>Lipstick Shades</h5>
            <div id="shades_container">
                <!-- Shades will be added here -->
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add_shade">
                <i class="bi bi-plus"></i> Add Shade
            </button>
        </div>

        <!-- Size Section (Jewelry) -->
        <div class="mb-3 border p-3 rounded" id="size_section" style="display: none;">
            <h5>Jewelry Sizes</h5>
            <div id="sizes_container">
                <div class="input-group mb-2">
                    <input type="text" class="form-control size-input" name="size[]" placeholder="e.g., 16, 17, 18">
                    <button type="button" class="btn btn-outline-danger remove-size" disabled>
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add_size">
                <i class="bi bi-plus"></i> Add Size
            </button>
        </div>

        <!-- Product Image -->
        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
            <small class="text-muted">Recommended size: 500x500 pixels</small>
        </div>

        <button type="submit" class="btn btn-dark">Add Product</button>
    </form>
</div>

<!-- Shade Template (Hidden) -->
<div id="shade_template" class="mb-3 border p-2 rounded" style="display: none;">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" class="form-control shade-name" name="shade_name[]" placeholder="Shade Name" required>
        </div>
        <div class="col-md-3">
            <input type="color" class="form-control form-control-color shade-hex" name="hex_code[]" value="#ff0000" title="Choose color">
        </div>
        <div class="col-md-4">
            <input type="file" class="form-control shade-image" name="shade_image[]" accept="image/*">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger w-100 remove-shade">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </div>
</div>

<!-- Size Template (Hidden) -->
<div id="size_template" class="mb-2" style="display: none;">
    <div class="input-group">
        <input type="text" class="form-control size-input" name="size[]" placeholder="e.g., 16, 17, 18">
        <button type="button" class="btn btn-outline-danger remove-size">
            <i class="bi bi-trash"></i>
        </button>
    </div>
</div>

<script>
// Fetch subcategories when category changes
document.getElementById('category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subcategorySelect = document.getElementById('subcategory_id');
    const shadeSection = document.getElementById('shade_section');
    const sizeSection = document.getElementById('size_section');
    
    // Reset and hide sections
    subcategorySelect.innerHTML = '<option value="">-- Select Subcategory --</option>';
    shadeSection.style.display = 'none';
    sizeSection.style.display = 'none';
    
    if (!categoryId) return;
    
    // Show appropriate section based on category
    if (categoryId == 1) { // Cosmetics
        shadeSection.style.display = 'block';
    } else if (categoryId == 2) { // Jewelry
        sizeSection.style.display = 'block';
    }
    
    // Fetch subcategories
    fetch('get_subcategories.php?category_id=' + categoryId)
        .then(response => response.json())
        .then(data => {
            data.forEach(subcategory => {
                const option = document.createElement('option');
                option.value = subcategory.id;
                option.textContent = subcategory.name;
                subcategorySelect.appendChild(option);
            });
        });
});

// Add shade functionality
document.getElementById('add_shade').addEventListener('click', function() {
    const container = document.getElementById('shades_container');
    const template = document.getElementById('shade_template').cloneNode(true);
    
    template.style.display = 'block';
    template.removeAttribute('id');
    container.appendChild(template);
});

// Add size functionality
document.getElementById('add_size').addEventListener('click', function() {
    const container = document.getElementById('sizes_container');
    const template = document.getElementById('size_template').cloneNode(true);
    
    template.style.display = 'block';
    template.removeAttribute('id');
    container.appendChild(template);
    
    // Enable remove button for all but first size
    const removeButtons = container.querySelectorAll('.remove-size');
    removeButtons.forEach(btn => btn.disabled = false);
});

// Remove shade/size functionality
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-shade') || e.target.closest('.remove-shade')) {
        e.target.closest('.mb-3').remove();
    }
    
    if (e.target.classList.contains('remove-size') || e.target.closest('.remove-size')) {
        const sizeContainer = document.getElementById('sizes_container');
        if (sizeContainer.children.length > 1) {
            e.target.closest('.mb-2').remove();
        }
    }
});

// Add one shade by default when cosmetics is selected
document.getElementById('category_id').addEventListener('change', function() {
    if (this.value == 1) {
        setTimeout(() => {
            document.getElementById('add_shade').click();
        }, 100);
    }
});
</script>

<?php include('footer.php'); ?>