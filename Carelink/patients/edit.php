<?php
// patients/edit.php — update patient information
include('../db.php');
$id = intval($_GET['id'] ?? 0);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patient WHERE Patient_ID=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $dob = $_POST['dob'];
  $contact = $_POST['contact'];
  $blood = $_POST['blood'];
  $sql = "UPDATE patient SET Full_Name='$name', Date_of_Birth='$dob', Contact_Number='$contact', Blood_Type='$blood' WHERE Patient_ID=$id";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Patient</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container" style="width:420px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Edit Patient</h2>
<form method="POST">
  <input type="text" name="name" value="<?= htmlspecialchars($row['Full_Name']) ?>" required>
  <input type="date" name="dob" value="<?= htmlspecialchars($row['Date_of_Birth']) ?>" required>
  <input type="text" name="contact" value="<?= htmlspecialchars($row['Contact_Number']) ?>" required>
  <input type="text" name="blood" value="<?= htmlspecialchars($row['Blood_Type']) ?>" required>
  <button type="submit">Update</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
