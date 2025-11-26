<?php
// records/add.php — Add new medical record
include('../db.php');

// Get lists for dropdowns
$doctors = mysqli_query($conn, "SELECT Doctor_ID, Full_Name FROM doctor ORDER BY Full_Name ASC");
$patients = mysqli_query($conn, "SELECT Patient_ID, Full_Name FROM patient ORDER BY Full_Name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pid = $_POST['patient'];
  $did = $_POST['doctor'];
  $diag = $_POST['diagnosis'];
  $treat = $_POST['treatment'];

  $sql = "INSERT INTO medical_record (Patient_ID, Doctor_ID, Diagnosis, Treatment)
          VALUES ('$pid', '$did', '$diag', '$treat')";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Record</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container" style="width:460px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Add Medical Record</h2>
<form method="POST">
  <label>Patient</label>
  <select name="patient" required>
    <option value="">Select patient...</option>
    <?php while($p = mysqli_fetch_assoc($patients)) { ?>
      <option value="<?= $p['Patient_ID'] ?>"><?= htmlspecialchars($p['Full_Name']) ?></option>
    <?php } ?>
  </select>

  <label>Doctor</label>
  <select name="doctor" required>
    <option value="">Select doctor...</option>
    <?php while($d = mysqli_fetch_assoc($doctors)) { ?>
      <option value="<?= $d['Doctor_ID'] ?>"><?= htmlspecialchars($d['Full_Name']) ?></option>
    <?php } ?>
  </select>

  <textarea name="diagnosis" placeholder="Diagnosis" required></textarea>
  <textarea name="treatment" placeholder="Treatment" required></textarea>
  <button type="submit">Save</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
