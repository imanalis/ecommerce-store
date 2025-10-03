<?php
// Log PayFast IPN data for testing (optional)
file_put_contents('payfast_log.txt', print_r($_POST, true), FILE_APPEND);

// Send 200 OK back to PayFast
http_response_code(200);
?>
