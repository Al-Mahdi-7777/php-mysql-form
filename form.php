<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>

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
  $new_nom = trim($_POST['nom']);

  // Check if another user already has this name (ignore yourself)
  $check_stmt = $conn->prepare("SELECT id FROM users WHERE nom = ? AND id != ?");
  $check_stmt->bind_param("si", $new_nom, $id_to_update);
  $check_stmt->execute();
  $check = $check_stmt->get_result();
  $check_stmt->close();

  if ($check->num_rows > 0) {
    // Don't update, go back with error in URL
    header("Location: form.php?error=exists");
    exit();
  }

  $update_stmt = $conn->prepare("UPDATE users SET nom = ? WHERE id = ?");
  $update_stmt->bind_param("si", $new_nom, $id_to_update);
  $update_stmt->execute();
  $update_stmt->close();

  // If I renamed myself, update my session too
  if ($id_to_update == $_SESSION['user_id']) {
    $_SESSION['user_nom'] = $new_nom;
  }

  header("Location: form.php");
  exit();
}

// INSERT - when user clicks Send button
if (isset($_POST['nom']) && $_POST['nom'] != "" && !isset($_POST['update'])) {
  $nom = trim($_POST['nom']);
  $pass = $_POST['password'] ?? '1234';
  $hashed = password_hash($pass, PASSWORD_DEFAULT);

  $check_stmt = $conn->prepare("SELECT id FROM users WHERE nom = ?");
  $check_stmt->bind_param("s", $nom);
  $check_stmt->execute();
  $check = $check_stmt->get_result();
  $check_stmt->close();

  if ($check->num_rows > 0) {
    echo "<div class='error'>User '" . htmlspecialchars($nom) . "' already exists ❌</div>";
  } else {
    $stmt = $conn->prepare("INSERT INTO users (nom, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $nom, $hashed);
    if ($stmt->execute()) {
      echo "<div class='success'>Salam, " . htmlspecialchars($nom) . " ! Saved ✅</div>";
    } else {
      echo "<div class='error'>SQL Error: " . $conn->error . "</div>";
    }
    $stmt->close();
  }
}
?>

<style>
    * { box-sizing: border-box; }
  body { font-family: Arial; background: #f0f2f5; margin: 0; padding: 30px; }
  .container { max-width: 550px; margin: 0 auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
  h1 { text-align: center; margin-top: 0; }
  .form-box { display: flex; gap: 10px; margin-bottom: 25px; }
  input[type="text"] { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 10px; font-size: 16px; }
  button { padding: 12px 22px; background: #007bff; color: white; border: none; border-radius: 10px; font-size: 16px; cursor: pointer; }
  button:hover { background: #0056b3; }
  .cancel { padding: 12px; color: #666; text-decoration: none; }
  .user-card { display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; padding: 12px 15px; border-radius: 12px; margin-bottom: 10px; }
  .user-name { font-weight: bold; }
  .btn-edit { background: #ffc107; color: black; padding: 7px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; }
  .btn-delete { background: #dc3545; color: white; padding: 7px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; margin-left: 5px; }
  .success { background: #d4edda; padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 15px; }
  .error { background: #f8d7da; padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 15px; }
  h3 { margin-top: 25px; }
</style>

<div class="container">
  <h1>👥 My Users</h1>
  <p style="text-align:center;">Salam, <?php echo htmlspecialchars($_SESSION['user_nom']); ?>! <a href="logout.php">Logout 🚪</a></p>
  <?php if (isset($_GET['error']) && $_GET['error'] == 'exists') { ?>
  <div class='error'>That name already exists ❌</div>
  <?php } ?>

  <form method="POST" class="form-box">
    <input type="text" name="nom" required placeholder="Your name..." value="<?php echo $edit_nom; ?>">
    <?php if ($edit_id == 0) { ?>
      <input type="password" name="password" required placeholder="Password...">
    <?php } ?>
    <?php if ($edit_id > 0) { ?>
      <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
      <button type="submit" name="update">Update</button>
      <a class="cancel" href="form.php">Cancel</a>
    <?php } else { ?>
      <button type="submit">Send</button>
    <?php } ?>
  </form>

  <?php $count = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c']; ?>
  <form method="GET" style="margin-bottom:15px;">
  <input type="text" name="search" placeholder="Search user..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
  <button>🔍 Search</button>
  </form>
  <h3>All users (<?php echo $count; ?>):</h3>
  <?php
  $search = $_GET['search'] ?? '';
  if ($search) {
    $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
    $like = "%" . $escaped . "%";
    $search_stmt = $conn->prepare("SELECT * FROM users WHERE nom LIKE ? ESCAPE '\\\\'");
    $search_stmt->bind_param("s", $like);
    $search_stmt->execute();
    $result = $search_stmt->get_result();
  } else {
    $result = $conn->query("SELECT * FROM users");
  }
  if ($result) {
    while ($row = $result->fetch_assoc()) {
      echo '<div class="user-card">';
      echo '<span class="user-name">' . $row['id'] . ' - ' . htmlspecialchars($row['nom']) . '</span>';
      echo '<span><a class="btn-edit" href="?edit=' . $row['id'] . '">✏️ Edit</a><a class="btn-delete" onclick="return confirm(\'Delete ' . htmlspecialchars(addslashes($row['nom']), ENT_QUOTES) . ' ?\')" href="?delete=' . $row['id'] . '">❌ Delete</a></span>';
      echo '</div>';
    }
  } else {
    echo "Select Error: " . $conn->error;
  }
  ?>
</div>