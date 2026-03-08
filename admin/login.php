<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  if ($username == "admin" && $password == "12345") {
    $_SESSION["admin"] = true;
    header("Location: dashboard.php");
  } else {
    echo "<script>alert('Login gagal');</script>";
  }
}
?>

<form method="POST">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>
