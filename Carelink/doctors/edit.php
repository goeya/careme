<?php
// doctors/edit.php — edit an existing doctor record
include('../db.php');
$id = intval($_GET['id'] ?? 0);
$record = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM doctor WHERE Doctor_ID=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $spec = $_POST['spec'];
  $contact = $_POST['contact'];
  $license = $_POST['license'];
  $sql = "UPDATE doctor SET Full_Name='$name', Specialty='$spec', Contact_Number='$contact', License_Number='$license' WHERE Doctor_ID=$id";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Doctor</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container" style="width:420px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Edit Doctor</h2>
<form method="POST">
  <input type="text" name="name" value="<?= htmlspecialchars($record['Full_Name']) ?>" required>
  <input type="text" name="spec" value="<?= htmlspecialchars($record['Specialty']) ?>" required>
  <input type="text" name="contact" value="<?= htmlspecialchars($record['Contact_Number']) ?>" required>
  <input type="text" name="license" value="<?= htmlspecialchars($record['License_Number']) ?>" required>
  <button type="submit">Update</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
