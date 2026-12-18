<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = new mysqli("localhost", "root", "", "test_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$msg = "";
if (isset($_POST['register'])) {
  $nom = $_POST['nom'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (nom, password) VALUES ('$nom', '$pass')";
  if ($conn->query($sql) === TRUE) {
    header("Location: login.php");
    exit();
  } else {
    $msg = "Error: " . $conn->error;
  }
}
?>
<style>
  body { font-family: Arial; background: #f0f2f5; display:flex; justify-content:center; padding-top:80px; }
  .box { background:white; padding:30px; border-radius:16px; width:350px; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
  input { width:100%; padding:12px; margin-bottom:12px; border:1px solid #ddd; border-radius:10px; box-sizing:border-box; }
  button { width:100%; padding:12px; background:#28a745; color:white; border:none; border-radius:10px; font-size:16px; cursor:pointer; }
</style>
<div class="box">
  <h2 style="text-align:center;">📝 Register</h2>
  <?php if($msg) echo "<p style='color:red;text-align:center;'>$msg</p>"; ?>
  <form method="POST">
    <input type="text" name="nom" required placeholder="Your name...">
    <input type="password" name="password" required placeholder="Choose password...">
    <button type="submit" name="register">Create Account</button>
  </form>
  <p style="text-align:center;">Already have account? <a href="login.php">Login</a></p>
</div>