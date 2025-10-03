<?php
// Include the database connection file
include('../includes/db.php');

// Handle form submission for registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect user data from the form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $remarks = $_POST['remarks'];
    $password = $_POST['password']; // Plain text password

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_BCRYPT); 

    // Set admin flag (1 for admin, 0 for regular user)
    $is_admin = 1;  // Default to admin user

    // Insert into the users table using MySQLi procedural
    $query = "INSERT INTO users (name, email, phone, dob, address, remarks, password, is_admin) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Prepare the query
    $stmt = mysqli_prepare($conn, $query); 
    // Bind the parameters to the prepared statement
    mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $email, $phone, $dob, $address, $remarks, $hashed_password, $is_admin); 
    // Execute the query
    mysqli_stmt_execute($stmt);

    echo "User registered successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
     <link rel="stylesheet" href="../assets/css/admin.css" />
</head>
<body class="admin-register-wrapper">

  <div class="admin-register-card">
    <h2>Admin Registration</h2>
        <form method="POST" action="admin_register.php"> <!-- Form action points to the same page -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" required></textarea>
            </div>
            <div class="mb-3">
                <label for="remarks" class="form-label">Remarks</label>
                <textarea class="form-control" id="remarks" name="remarks"></textarea>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-blushe w-100">Register</button>
        </form>
    </div>
</body>
</html>

