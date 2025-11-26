<?php
// patients/add.php — create a patient record
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $dob = $_POST['dob'];
  $contact = $_POST['contact'];
  $blood = $_POST['blood'];
  $sql = "INSERT INTO patient (Full_Name, Date_of_Birth, Contact_Number, Blood_Type)
          VALUES ('$name', '$dob', '$contact', '$blood')";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Add Patient</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container" style="width:420px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Add Patient</h2>
<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="date" name="dob" required>
  <input type="text" name="contact" placeholder="Contact Number" required>
  <input type="text" name="blood" placeholder="Blood Type" required>
  <button type="submit">Save</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
