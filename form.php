<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$conn = new mysqli("localhost", "root", "", "test_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// DELETE
if (isset($_GET['delete'])){
  $id_to_delete = intval($_GET['delete']);
  $conn->query("DELETE FROM users WHERE id = $id_to_delete");
  header("Location: form.php");
  exit();
}

// GET USER TO EDIT
$edit_id = 0;
$edit_nom = "";
if (isset($_GET['edit'])){
  $edit_id = intval($_GET['edit']);
  $res = $conn->query("SELECT * FROM users WHERE id = $edit_id");
  if ($row = $res->fetch_assoc()) {
    $edit_nom = $row['nom'];
  }
}

// UPDATE - when user clicks Update button
if (isset($_POST['update'])){
  $id_to_update = intval($_POST['id']);
  $new_nom = $_POST['nom'];
  $conn->query("UPDATE users SET nom = '$new_nom' WHERE id = $id_to_update");
  header("Location: form.php");
  exit();
}

// INSERT - when user clicks Send button
if (isset($_POST['nom']) && $_POST['nom'] != "" && !isset($_POST['update'])) {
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
  <input type="text" name="nom" required value="<?php echo $edit_nom; ?>">
  <?php if ($edit_id > 0) { ?>
    <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
    <button type="submit" name="update">Update</button>
    <a href="form.php">Cancel</a>
  <?php } else { ?>
    <button type="submit">Send</button>
  <?php } ?>
</form>

<h3>All users in database:</h3>
<?php
$result = $conn->query("SELECT * FROM users");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    echo $row['id'] . " - " . $row['nom'] . ' <a href="?edit=' . $row['id'] . '">✏️ Edit</a> ' . ' <a href="?delete=' . $row['id'] . '">❌ Delete</a><br>';
  }
} else {
  echo "Select Error: " . $conn->error;
}
?>