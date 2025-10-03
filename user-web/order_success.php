<?php
include('../includes/db.php');

// Optional: You can verify or log something here if needed in future
// For example: if you pass order ID as a query param, you can mark it as paid here

?>

<?php include('user_header.php'); ?>

<style>
  .thank-you-section {
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    color: #f3f3f3;
    padding: 80px 20px;
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
    text-align: center;
  }

  .thank-you-section h2 {
    font-size: 2.5rem;
    font-weight: 600;
    color: #ffffff;
    margin-bottom: 20px;
    letter-spacing: 1px;
    font-family: 'Playfair Display', serif;
  }

  .thank-you-section p {
    font-size: 1.1rem;
    color: #eeeeee;
    margin-bottom: 30px;
    font-family: 'Poppins', sans-serif;
  }

  .btn-rose {
    background-color: #B76E79;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    text-transform: uppercase;
    font-weight: 500;
    transition: background-color 0.3s ease;
    font-family: 'Poppins', sans-serif;
  }

  .btn-rose:hover {
    background-color: #9e5a64;
    color: white;
  }
</style>
<br>
  <br>
  <br>
  <br>
<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">
  

  <div class="thank-you-section">
    <h2>Thank You for Your Purchase</h2>
    <p>Your order has been placed successfully.</p>
    <a href="index.php" class="btn btn-outline-dark mt-4">Continue Shopping</a>
  </div>
</div>
<br>
<br><br>
<br>
<br>
<br>
<?php include('user_footer.php'); ?>
