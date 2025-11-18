<?php
require_once 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $contact  = $_POST['contact'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($name) && !empty($email) && !empty($contact) && !empty($password)) {
        $stmt = $conn->prepare("INSERT INTO users (name, email, contact, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $contact, $password);

        if ($stmt->execute()) {
            echo "<p style='color:green'>Registration successful! <a href='login.php'>Click here to login</a></p>";
        } else {
            echo "<p style='color:red'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color:red'>All fields are required.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Register - Cloud Based Bus Pass System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2>Register as New User</h2>
  <form method="post" class="p-4 bg-light border rounded">
    <div class="form-group">
      <label for="name">Full Name</label>
      <input required type="text" name="name" id="name" class="form-control">
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input required type="email" name="email" id="email" class="form-control">
    </div>
    <div class="form-group">
      <label for="contact">Contact Number</label>
      <input required type="text" name="contact" id="contact" class="form-control">
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input required type="password" name="password" id="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-success mt-3">Register</button>
  </form>
</div>
</body>
</html>
