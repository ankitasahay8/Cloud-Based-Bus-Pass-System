<?php
require_once 'connection.php';
session_start();

// Check login
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Get user info
$result = mysqli_query($conn, "SELECT name, email, contact FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);

// Get travel and bus details from POST
$from      = $_POST['from'] ?? '';
$to        = $_POST['to'] ?? '';
$date      = $_POST['date'] ?? '';
$bus_no    = $_POST['bus_no'] ?? '';
$departure = $_POST['departure'] ?? '';
$arrival   = $_POST['arrival'] ?? '';
$fare      = $_POST['fare'] ?? '';
$ac_type   = $_POST['ac_type'] ?? '';
$seat_type = $_POST['seat_type'] ?? '';
$single_seat = $_POST['single_seat'] ?? '';
$seats_available = $_POST['seats_available'] ?? '';

if (!$from || !$to || !$date || !$bus_no || !$departure || !$arrival || !$fare) {
    echo "<p style='color:red'>Missing bus or travel details. Please go back and try again.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Payment Page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2>Payment Details</h2>

  <div class="mb-4 p-3 bg-light border rounded">
    <h5>User Info</h5>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['contact']); ?></p>

    <h5 class="mt-3">Travel Info</h5>
    <p><strong>From:</strong> <?php echo htmlspecialchars($from); ?></p>
    <p><strong>To:</strong> <?php echo htmlspecialchars($to); ?></p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($date); ?></p>

    <h5 class="mt-3">Bus Info</h5>
    <p><strong>Bus No:</strong> <?php echo htmlspecialchars($bus_no); ?></p>
    <p><strong>Departure:</strong> <?php echo htmlspecialchars($departure); ?></p>
    <p><strong>Arrival:</strong> <?php echo htmlspecialchars($arrival); ?></p>
    <p><strong>Fare:</strong> ₹<?php echo htmlspecialchars($fare); ?></p>
    <p><strong>AC Type:</strong> <?php echo htmlspecialchars($ac_type); ?></p>
    <p><strong>Seat Type:</strong> <?php echo htmlspecialchars($seat_type); ?></p>
    <p><strong>Single Seater/Sleeper:</strong> <?php echo htmlspecialchars($single_seat); ?></p>
    <p><strong>Seats Available:</strong> <?php echo htmlspecialchars($seats_available); ?></p>
  </div>

  <form action="checkout.php" method="post" class="p-4 bg-white border rounded">
    <!-- Hidden fields -->
    <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
    <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">
    <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">
    <input type="hidden" name="bus_no" value="<?php echo htmlspecialchars($bus_no); ?>">
    <input type="hidden" name="departure" value="<?php echo htmlspecialchars($departure); ?>">
    <input type="hidden" name="arrival" value="<?php echo htmlspecialchars($arrival); ?>">
    <input type="hidden" name="fare" value="<?php echo htmlspecialchars($fare); ?>">
    <input type="hidden" name="ac_type" value="<?php echo htmlspecialchars($ac_type); ?>">
    <input type="hidden" name="seat_type" value="<?php echo htmlspecialchars($seat_type); ?>">
    <input type="hidden" name="single_seat" value="<?php echo htmlspecialchars($single_seat); ?>">
    <input type="hidden" name="seats_available" value="<?php echo htmlspecialchars($seats_available); ?>">

    <!-- Payment fields -->
    <div class="form-group">
      <label for="card">Card Number</label>
      <input type="text" name="card" id="card" class="form-control" placeholder="1234 5678 9012 3456" required>
    </div>

    <div class="form-group">
      <label for="expiry">Expiry Date</label>
      <input type="month" name="expiry" id="expiry" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="cvv">CVV</label>
      <input type="password" name="cvv" id="cvv" class="form-control" maxlength="4" required>
    </div>

    <button type="submit" class="btn btn-success mt-3">Confirm & Pay</button>
  </form>
</div>
</body>
</html>
