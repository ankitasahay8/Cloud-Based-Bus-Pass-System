<?php
session_start();
require_once 'connection.php';

// Validate POST data
$from      = $_POST['from'] ?? '';
$to        = $_POST['to'] ?? '';
$date      = $_POST['date'] ?? '';
$bus_name  = $_POST['bus_name'] ?? '';
$departure = $_POST['departure'] ?? '';
$arrival   = $_POST['arrival'] ?? '';
$price     = $_POST['price'] ?? '';
$card      = $_POST['card'] ?? '';
$expiry    = $_POST['expiry'] ?? '';
$cvv       = $_POST['cvv'] ?? '';

if (!$from || !$to || !$date || !$bus_name || !$departure || !$arrival || !$price || !$card || !$expiry || !$cvv) {
    echo "<p style='color:red'>Missing booking or payment details. Please go back and try again.</p>";
    exit;
}

// Get user info from session
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo "<p style='color:red'>Session expired. Please <a href='login.php'>log in again</a>.</p>";
    exit;
}

$result = mysqli_query($conn, "SELECT name, email, contact FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Booking Confirmation</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script>
    function printDetails() {
      window.print();
    }
  </script>
</head>
<body>
<div class="container mt-5">
  <h2 class="text-success">Booking Successful!</h2>

  <div class="mt-4 p-4 bg-light border rounded">
    <h4>User Info</h4>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['contact']); ?></p>

    <h4 class="mt-3">Travel Info</h4>
    <p><strong>From:</strong> <?php echo htmlspecialchars($from); ?></p>
    <p><strong>To:</strong> <?php echo htmlspecialchars($to); ?></p>
    <p><strong>Travel Date:</strong> <?php echo htmlspecialchars($date); ?></p>

    <h4 class="mt-3">Bus Info</h4>
    <p><strong>Bus Name:</strong> <?php echo htmlspecialchars($bus_name); ?></p>
    <p><strong>Departure:</strong> <?php echo htmlspecialchars($departure); ?></p>
    <p><strong>Arrival:</strong> <?php echo htmlspecialchars($arrival); ?></p>
    <p><strong>Price:</strong> ₹<?php echo htmlspecialchars($price); ?></p>
  </div>

  <div class="mt-4 p-4 bg-white border rounded">
    <h4>Payment Summary</h4>
    <p><strong>Card Number:</strong> **** **** **** <?php echo htmlspecialchars(substr($card, -4)); ?></p>
    <p><strong>Expiry Date:</strong> <?php echo htmlspecialchars($expiry); ?></p>
    <p><strong>CVV:</strong> ***</p>
  </div>

  <div class="mt-4">
    <button onclick="printDetails()" class="btn btn-secondary">🖨️ Print Booking Details</button>
    <a href="index.html" class="btn btn-primary ml-2">Back to Home</a>
  </div>
</div>
</body>
</html>
