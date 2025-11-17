<?php
include("connection.php");
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['id'])) {
    $id       = mysqli_real_escape_string($conn, $_POST['id']);
    $new_date = mysqli_real_escape_string($conn, $_POST['new_date']);

    // Fetch the existing pass record
    $result = mysqli_query($conn, "SELECT * FROM pass WHERE id = '$id'");
    $row    = mysqli_fetch_array($result);

    // Update the pass with new date
    mysqli_query($conn, "UPDATE pass SET date = '$new_date' WHERE id = '$id'");

    // Calculate number of days difference
    $nod = round((strtotime($new_date) - strtotime($row['date'])) / (60 * 60 * 24)) + 1;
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
          <h1 class="text-white font-weight-light">Renew Your Pass</h1>
          <div><a href="index.html">Home</a> <span class="mx-2 text-white">&bullet;</span> <span class="text-white">Renew</span></div>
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
                <div>Rs. 
                  <?php
                    if (!empty($row)) {
                        $dest   = $row['dest'];
                        $priceQ = mysqli_query($conn, "SELECT price FROM destination WHERE name = '$dest'");
                        $priceR = mysqli_fetch_assoc($priceQ);
                        $price  = $priceR['price'];
                        $amt    = $price * $nod;
                        echo $amt;
                    }
                  ?>
                </div>
              </div>
              <input type="hidden" value="<?php echo $id ?>" name="id">
              <input type="hidden" value="<?php echo $amt ?>" name="amt">
              <label for="cname">Name on Card</label>
              <input type="text" id="cname" name="cardname" value="<?php echo $row['name']; ?>">
              <label for="ccnum">Card number</label>
              <input type="text" id="ccnum" name="cardnumber" placeholder="1111-2222-3333-4444">
              <div class="row">
                <div class="col-50">
                  <label for="expyear">Exp Year</label>
                  <input type="text" id="expyear" name="expyear" placeholder="YYYY">
                </div>
                <div class="col-50">
                  <label for="expmonth">Exp Month</label>
                  <input type="text" id="expmonth" name="expmonth" placeholder="MM">
                </div>
              </div>
              <label for="cvv">CVV</label>
              <input type="password" id="cvv" name="cvv" placeholder="***">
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
