<?php
require_once 'connection.php';
session_start();
date_default_timezone_set("Asia/Kolkata");

$amt = 0;
$booking_id = null;
$route = '';
$duration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Booking details passed from book.php
    $booking_id = $_POST['id'] ?? '';
    $route      = $_POST['route'] ?? '';
    $duration   = $_POST['duration'] ?? '';

    if ($booking_id && $route && $duration) {
        // Calculate number of days
        $nod = round((strtotime($duration) - time()) / (60 * 60 * 24)) + 1;

        // Get price from destination table
        $result = mysqli_query($conn, "SELECT price FROM destination WHERE name = '$route'");
        $priceData = mysqli_fetch_assoc($result);
        $price = $priceData['price'];

        // Total amount
        $amt = $price * $nod;

        // Update booking record
        $stmt = $conn->prepare("UPDATE bookings SET paid=?, status='Confirmed' WHERE id=?");
        $stmt->bind_param("di", $amt, $booking_id);
        $stmt->execute();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Cloud Based Bus Pass System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .row { display: flex; flex-wrap: wrap; margin: 0 -16px; }
    .col-25, .col-50, .col-75 { padding: 0 16px; }
    .col-25 { flex: 25%; }
    .col-50 { flex: 50%; }
    .col-75 { flex: 75%; }
    .container { padding: 5px 20px 15px 20px; border-radius: 3px; }
    input[type=text], input[type=password] {
      width: 100%; margin-bottom: 20px; padding: 12px;
      border: 1px solid #ccc; border-radius: 3px;
    }
    label { margin-bottom: 10px; display: block; }
    .icon-container { margin-bottom: 20px; padding: 7px 0; font-size: 24px; }
    .btn {
      background-color: #4CAF50; color: white; padding: 12px;
      margin: 10px 0; border: none; width: 100%;
      border-radius: 3px; cursor: pointer; font-size: 17px;
    }
    .btn:hover { background-color: #45a049; }
    span.price { float: right; color: grey; }
    @media (max-width: 800px) {
      .row { flex-direction: column-reverse; }
      .col-25 { margin-bottom: 20px; }
    }
  </style>
</head>
<body>
<div class="site-wrap">
  <header class="site-navbar py-1" role="banner">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-6 col-xl-2">
          <h1 class="mb-0"><a href="index.html" class="text-black h2 mb-0">Travelers</a></h1>
        </div>
        <div class="col-10 col-md-8 d-none d-xl-block">
          <nav class="site-navigation position-relative text-right" role="navigation">
            <ul class="site-menu js-clone-nav mx-auto d-none d-lg-block">
              <li class="active"><a href="index.html">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li><a href="contact.html">Contact</a></li>
              <li><a href="manage.php">Manage Pass</a></li>
              <li><a href="bus_details.html">Bus Details</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <div class="site-blocks-cover inner-page-cover" style="background-image: url(images/hero_bg_2.jpg);" data-aos="fade">
    <div class="container">
      <div class="row align-items-center justify-content-center text-center">
        <div class="col-md-8" data-aos="fade-up" data-aos-delay="400">
          <h1 class="text-white font-weight-light">Payment</h1>
          <div><a href="index.html">Home</a> <span class="mx-2 text-white">&bullet;</span> <span class="text-white">Checkout</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row" style="margin-right: auto; margin-left: auto">
    <div class="col-75">
      <div class="container">
        <form action="invoice.php" method="post">
          <div class="row">
            <div class="col-50">
              <h3><br>Payment</h3>
              <label for="fname">Accepted Cards</label>
              <div class="icon-container">
                <img src="https://img.icons8.com/ios/50/000000/visa.png">
                <img src="https://img.icons8.com/cute-clipart/64/000000/mastercard.png">
                <div>Rs. <?php echo $amt; ?></div>
              </div>
              <input type="hidden" value="<?php echo $booking_id ?>" name="id">
              <input type="hidden" value="<?php echo $amt ?>" name="amt">
              <label for="cname">Name on Card</label>
              <input type="text" id="cname" name="cardname" required>
              <label for="ccnum">Card number</label>
              <input type="text" id="ccnum" name="cardnumber" placeholder="1111-2222-3333-4444" required>
              <div class="row">
                <div class="col-50">
                  <label for="expyear">Exp Year</label>
                  <input type="text" id="expyear" name="expyear" placeholder="YYYY" required>
                </div>
                <div class="col-50">
                  <label for="expmonth">Exp Month</label>
                  <input type="text" id="expmonth" name="expmonth" placeholder="MM" required>
                </div>
              </div>
              <label for="cvv">CVV</label>
              <input type="password" id="cvv" name="cvv" placeholder="***" required>
            </div>
          </div>
          <input type="submit" value="Continue to checkout" class="btn">
        </form>
      </div>
    </div>
  </div>

  <footer class="site-footer">
    <div class="container">
      <div class="row pt-5 mt-5 text-center">
        <div class="col-md-12">
          <p>&copy;<script>document.write(new Date().getFullYear());</script> All rights reserved</p>
        </div>
      </div>
    </div>
  </footer>
</div>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
