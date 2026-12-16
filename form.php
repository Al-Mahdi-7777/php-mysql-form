<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = new mysqli("localhost", "root", "", "test_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// DELETE - if user clicked Delete
if (isset($_GET['delete'])){
  $id_to_delete = intval($_GET['delete']);
  $conn->query("DELETE FROM users WHERE id = $id_to_delete");
  header("Location: form.php");
  exit();
}

if (isset($_POST['nom']) && $_POST['nom'] != "") {
  $nom = $_POST['nom'];
  $sql = "INSERT INTO users (nom) VALUES ('$nom')";
  if ($conn->query($sql) === TRUE) {
    echo "<h2>Salam, $nom ! Saved ✅</h2>";
  } else {
    echo "<h2>SQL Error: " . $conn->error . "</h2>";
  }
}
?>

<style>
  body { font-family: Arial; text-align: center; }
  input { padding: 10px; border-radius: 8px; }
  button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 8px; }
</style>

<form method="POST">
  <label>Your name:</label>
  <input type="text" name="nom" required>
  <button type="submit">Send</button>
</form>

<h3>All users in database:</h3>
<?php
$result = $conn->query("SELECT * FROM users");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " - " . $row['nom'] . ' <a href="?delete=' . $row['id'] . '">❌ Delete</a><br>';
  }
} else {
  echo "Select Error: " . $conn->error;
}
?>