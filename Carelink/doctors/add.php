<?php
// doctors/add.php — create a new doctor entry
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $spec = $_POST['spec'];
  $contact = $_POST['contact'];
  $license = $_POST['license'];
  $sql = "INSERT INTO doctor (Full_Name, Specialty, Contact_Number, License_Number)
          VALUES ('$name', '$spec', '$contact', '$license')";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><title>Add Doctor</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container" style="width:420px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Add Doctor</h2>
<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="text" name="spec" placeholder="Specialty" required>
  <input type="text" name="contact" placeholder="Contact Number" required>
  <input type="text" name="license" placeholder="License Number" required>
  <button type="submit">Save</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
