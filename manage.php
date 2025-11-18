<?php
require_once "connection.php";
session_start();

$row = [];
$id  = "";
$body = "none";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pass_id'])) {
    $id       = mysqli_real_escape_string($conn, $_POST['pass_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Join bookings with users to validate password
    $query = "SELECT b.*, u.name, u.email, u.contact, u.password 
              FROM bookings b 
              INNER JOIN users u ON b.user_id = u.id 
              WHERE b.id = '$id'";
    $result = mysqli_query($conn, $query);
    $row    = mysqli_fetch_assoc($result);

    // Check if booking exists and password matches
    if (!$row || $row['password'] != $password) {
        header("Location: manage2.php");
        exit();
    }

    $body = "block"; // show pass details
}
?>
<html>
<head>
    <title>Cloud Based Bus Pass System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .pass_body {
            display: <?php echo $body; ?>;
        }
        @media print {
            .print { display: none; }
            footer { display: none; }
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

    <div class="site-blocks-cover inner-page-cover print" style="background-image: url(images/hero_bg_2.jpg);" data-aos="fade">
        <div class="container">
            <div class="row align-items-center justify-content-center text-center">
                <div class="col-md-8" data-aos="fade-up" data-aos-delay="400">
                    <h1 class="text-white font-weight-light">Manage Pass</h1>
                    <div><a href="index.html">Home</a> <span class="mx-2 text-white">&bullet;</span> <span class="text-white">Manage Pass</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <form class="print" action="manage.php" method="post" style="margin-top:75px; margin-left: 75px">
        ID: <input type="text" id="pass_id" style="height:35px; margin-right: 15px;" name="pass_id" value="<?php echo $id; ?>" required>
        PASSWORD: <input type="password" style="height:35px;" name="password" required>
        <input type="submit" class="btn btn-primary py-1 px-5 text-white" value="Search">
    </form>

    <br/>
    <div class="pass_body">
        <?php if (!empty($row)) { ?>
        <div class="site-section bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="p-4 mb-3 bg-white">
                            <p><b>Booking Id:</b> <?php echo $row['id']; ?></p>
                            <p><b>Name:</b> <?php echo $row['name']; ?></p>
                            <p><b>Mobile:</b> <?php echo $row['contact']; ?></p>
                            <p><b>Email:</b> <?php echo $row['email']; ?></p>
                            <p><b>Valid Till:</b> <?php echo $row['duration']; ?></p>
                            <p><b>Route:</b> <?php echo $row['route']; ?></p>
                            <p><b>Amount Paid:</b> ₹<?php echo $row['paid']; ?></p>
                            <p><b>Status:</b> <?php echo $row['status']; ?></p>

                            <!-- Renew Form -->
                            <form class="print" action="renew.php" method="post">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="date" style="margin-right: 75px; width:200px; height:35px" min="<?php echo $row['duration']; ?>" required name="new_date">
                                <input type="submit" class="btn btn-primary py-1 px-5 text-white" style="width: 200px" value="Renew Pass">
                            </form>

                            <table>
                                <tr>
                                    <td>
                                        <form class="print" action="suspend.php" method="post">
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <input type="submit" style="width: 200px" class="btn btn-primary py-1 px-5 text-white" value="Suspend Pass">
                                        </form>
                                    </td>
                                    <td>
                                        <button class="print btn btn-primary py-1 px-5 text-white" style="width: 200px; margin-bottom:15px; margin-left: 75px;" onclick="window.print()">Print Pass</button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <footer class="site-footer">
        <div class="container text-center">
            <p>&copy;<script>document.write(new Date().getFullYear());</script> All rights reserved</p>
        </div>
    </footer>
</div>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
