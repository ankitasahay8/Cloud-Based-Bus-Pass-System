<?php
require_once 'connection.php';
session_start();

// Get travel details from POST
$from = $_POST['from'] ?? '';
$to   = $_POST['to'] ?? '';
$date = $_POST['date'] ?? '';

// Validate input
if (empty($from) || empty($to) || empty($date)) {
    echo "<p style='color:red'>Missing travel details. Please go back and try again.</p>";
    exit;
}

// Fetch available buses for the route
$stmt = $conn->prepare("SELECT * FROM buses WHERE source = ? AND destination = ?");
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Available Buses</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2>Available Buses from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?></h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($bus = $result->fetch_assoc()): ?>
      <form action="payment.php" method="post" class="border p-4 mb-3 bg-light rounded">
        <!-- Hidden travel and bus data -->
        <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
        <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">
        <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">
        <input type="hidden" name="bus_no" value="<?php echo htmlspecialchars($bus['bus_no']); ?>">
        <input type="hidden" name="departure" value="<?php echo htmlspecialchars($bus['departure_time']); ?>">
        <input type="hidden" name="arrival" value="<?php echo htmlspecialchars($bus['arrival_time']); ?>">
        <input type="hidden" name="fare" value="<?php echo htmlspecialchars($bus['fare']); ?>">
        <input type="hidden" name="ac_type" value="<?php echo htmlspecialchars($bus['ac_type']); ?>">
        <input type="hidden" name="seat_type" value="<?php echo htmlspecialchars($bus['seat_type']); ?>">
        <input type="hidden" name="single_seat" value="<?php echo htmlspecialchars($bus['single_seat']); ?>">
        <input type="hidden" name="seats_available" value="<?php echo htmlspecialchars($bus['seats_available']); ?>">

        <h5>Bus No: <?php echo htmlspecialchars($bus['bus_no']); ?></h5>
        <p><strong>Departure:</strong> <?php echo htmlspecialchars($bus['departure_time']); ?></p>
        <p><strong>Arrival:</strong> <?php echo htmlspecialchars($bus['arrival_time']); ?></p>
        <p><strong>Fare:</strong> ₹<?php echo htmlspecialchars($bus['fare']); ?></p>
        <p><strong>AC Type:</strong> <?php echo htmlspecialchars($bus['ac_type']); ?></p>
        <p><strong>Seat Type:</strong> <?php echo htmlspecialchars($bus['seat_type']); ?></p>
        <p><strong>Single Seater/Sleeper:</strong> <?php echo htmlspecialchars($bus['single_seat']); ?></p>
        <p><strong>Seats Available:</strong> <?php echo htmlspecialchars($bus['seats_available']); ?></p>

        <?php if ($bus['seats_available'] > 0): ?>
          <button type="submit" class="btn btn-success">Select This Bus</button>
        <?php else: ?>
          <p class="text-danger">No seats available</p>
        <?php endif; ?>
      </form>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-danger">No buses found for this route.</p>
  <?php endif; ?>
</div>
</body>
</html>
