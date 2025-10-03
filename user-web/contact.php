<?php

include('user_header.php');

include('../includes/db.php'); // Ensure correct DB path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "<div class='alert alert-success text-center'>Message sent successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Failed to send message.</div>";
    }
}
?>





<div class="container my-5">
  <body style="background: url('../assets/images/bggg.jpeg') no-repeat center center / cover;">


  <div class="row justify-content-center">
    <div class="col-md-8 contact-section">
      <form method="POST" action="#">
  <h2 class="text-center mb-4 text-dark" style="font-family: 'Playfair Display', serif;">Contact Us</h2>

        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" id="name" placeholder="Enter your full name" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="subject" class="form-label">Subject</label>
          <input type="text" name="subject" class="form-control" id="subject" placeholder="Enter subject" required>
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea name="message" class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-rose">Send Message</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include('user_footer.php'); ?>
