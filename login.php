<?php
session_start();
$conn = new mysqli("localhost", "root", "", "test_db");
$error = "";

if (isset($_POST['nom'])) {
  $nom = $_POST['nom'];
  $pass = $_POST['password'];

  $result = $conn->query("SELECT * FROM users WHERE nom = '$nom'");
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Check hashed password OR old plain password
    if (password_verify($pass, $row['password']) || $pass == $row['password']) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['user_nom'] = $row['nom'];
      header("Location: form.php");
      exit();
    } else {
      $error = "Wrong name or password ❌";
    }
  } else {
    $error = "Wrong name or password ❌";
  }
}
?>

<style>
  body { font-family: Arial; background: #f0f2f5; padding: 30px; }
  .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; }
  input { width: 100%; padding: 12px; margin-bottom: 12px; border: 1px solid #ddd; border-radius: 10px; font-size: 16px; box-sizing: border-box; }
  button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 10px; font-size: 16px; cursor: pointer; }
  .error { background: #f8d7da; padding: 12px; border-radius: 10px; margin-bottom: 15px; }
</style>

<div class="container">
  <h1>🔐 Login</h1>
  <p style="text-align:center;">No account? <a href="register.php">Register</a></p>
  <?php if ($error) echo "<div class='error'>$error</div>"; ?>
  <form method="POST">
    <input type="text" name="nom" placeholder="Your name..." required>
    <input type="password" name="password" placeholder="Password..." required>
    <button type="submit">Login</button>
  </form>
</div>