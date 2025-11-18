<?php
require_once 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Fetch user by email
    $result = mysqli_query($conn, "SELECT id, password FROM users WHERE email = '$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: book.php");
        exit;
    } else {
        echo "<p style='color:red' class='text-center mt-3'>Invalid email or password.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login - Cloud Based Bus Pass System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2>Login to Book Your Pass</h2>
  <form method="post" class="p-4 bg-light border rounded">
    <div class="form-group">
      <label for="email">Email</label>
      <input required type="email" name="email" id="email" class="form-control">
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input required type="password" name="password" id="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary mt-3">Login</button>
  </form>

  <div class="text-center mt-4">
    <p>New user? <a href="register.php" class="btn btn-outline-secondary">Register Here</a></p>
  </div>
</div>
</body>
</html>
