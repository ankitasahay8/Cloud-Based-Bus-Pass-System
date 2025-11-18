<?php
include("connection.php");
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    // Fetch the pass record
    $result = mysqli_query($conn, "SELECT * FROM pass WHERE id = '$id'");
    $row    = mysqli_fetch_array($result);

    // Calculate remaining days
    $nod = round((strtotime($row['date']) - time()) / (60 * 60 * 24)) + 1;

    // Get destination price
    $dest    = $row['dest'];
    $priceQ  = mysqli_query($conn, "SELECT price FROM destination WHERE name = '$dest'");
    $priceR  = mysqli_fetch_assoc($priceQ);
    $price   = $priceR['price'];

    // Calculate refund amount
    $amt = $price * $nod;

    // Update pass record for refund
    mysqli_query($conn, "UPDATE pass SET paid = paid - '$amt' WHERE id = '$id'");
    mysqli_query($conn, "UPDATE pass SET date = CURDATE() WHERE id = '$id'");
}
?>
<head>
    <title>Cloud Based Bus Pass System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<div style="padding-block: 50px; margin-left:50px;">
Refund has been initiated and Rs. 
<?php echo $amt; ?> will be Credited to your account in 3-4 working days.
</div>

<form action="index.html">
    <input type="submit" class="btn btn-primary py-1 px-5 text-white" 
           style="width: 200px; margin-left: 50px" value="Home">
</form>
