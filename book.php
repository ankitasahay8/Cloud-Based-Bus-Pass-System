<?php
require_once 'connection.php';
session_start();

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Login Required</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <style>
        body {
          margin: 0;
          padding: 0;
          background-color: #ffffff;
          font-family: Arial, sans-serif;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
        }
        .login-box {
          text-align: center;
          border: 2px solid #ccc;
          padding: 40px;
          border-radius: 10px;
          box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .login-box h2 {
          color: #d9534f;
          font-size: 28px;
          margin-bottom: 20px;
        }
        .login-box a {
          display: inline-block;
          padding: 10px 20px;
          background-color: #0275d8;
          color: white;
          text-decoration: none;
          border-radius: 5px;
          font-size: 18px;
        }
        .login-box a:hover {
          background-color: #025aa5;
        }
      </style>
    </head>
    <body>
      <div class="login-box">
        <h2>Please log in to book your pass</h2>
        <a href="login.php">Go to Login</a>
      </div>
    </body>
    </html>
    HTML;
    exit;
}

// Fetch user info
$user = [];
$result = mysqli_query($conn, "SELECT name, email, contact FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($result);

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from       = trim($_POST['from'] ?? '');
    $to         = trim($_POST['to'] ?? '');
    $travelDate = trim($_POST['date'] ?? '');
    $start_date = date('Y-m-d');
    $paid       = 0.00;
    $status     = 'Pending';
    $route      = "$from to $to";

    if (!empty($from) && !empty($to) && !empty($travelDate)) {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, route, duration, start_date, paid, status) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssds", $user_id, $route, $travelDate, $start_date, $paid, $status);

        if ($stmt->execute()) {
            echo "<p style='color:green'>Booking successful!</p>";
        } else {
            echo "<p style='color:red'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red'>Error: All fields are required.</p>";
    }
}

// Fetch destinations for dropdown
$destinations = mysqli_query($conn, "SELECT name FROM destination");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Cloud Based Bus Pass System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
  <h2>Book Your Bus Pass</h2>

  <div class="mb-4 p-3 bg-light border rounded">
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($user['contact']); ?></p>
  </div>

  <form action="buses.php" method="post" class="p-4 bg-white border rounded">
  <div class="form-group">
    <label for="from">Choose Destination From</label>
    <select name="from" id="from" class="form-control" required>
      <?php
        if ($destinations) {
            while($row = mysqli_fetch_assoc($destinations)){
                echo "<option value='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . "</option>";
            }
        }
      ?>
    </select>
  </div>

  <div class="form-group">
    <label for="to">Choose Destination Till</label>
    <select name="to" id="to" class="form-control" required>
      <?php
        mysqli_data_seek($destinations, 0);
        if ($destinations) {
            while($row = mysqli_fetch_assoc($destinations)){
                echo "<option value='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . "</option>";
            }
        }
      ?>
    </select>
  </div>

  <div class="form-group">
    <label for="date">Date You Want to Travel</label>
    <input required type="date" name="date" id="date" class="form-control">
  </div>

  <hr>

  <h5>Filters</h5>

  <div class="form-group">
    <label>AC Type</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="ac_type" id="ac" value="AC">
      <label class="form-check-label" for="ac">❄️ AC</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="ac_type" id="nonac" value="Non AC">
      <label class="form-check-label" for="nonac">❄️ Non AC</label>
    </div>
  </div>

  <div class="form-group">
    <label>Seat Type</label><br>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="seat_type" id="sleeper" value="Sleeper">
      <label class="form-check-label" for="sleeper">🛏️ Sleeper</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="seat_type" id="seater" value="Seater">
      <label class="form-check-label" for="seater">🪑 Seater</label>
    </div>
  </div>

  <div class="form-group">
    <label>Single Seater/Sleeper</label>
    <select name="single_seat" class="form-control">
      <option value="">-- Select --</option>
      <option value="Yes">Yes</option>
      <option value="No">No</option>
    </select>
  </div>

  <button type="submit" class="btn btn-danger mt-3">Proceed To Checkout</button>
</form>
