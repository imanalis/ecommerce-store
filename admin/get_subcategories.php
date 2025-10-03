<?php
include('../includes/db.php'); // DB connection

header('Content-Type: application/json');

if (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);

    // Use prepared statement for better security
    $query = "SELECT id, name FROM subcategories WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $subcategories = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $subcategories[] = $row;
    }

    echo json_encode($subcategories);
    exit;
}

echo json_encode([]); // If no category_id provided
exit;
?>
