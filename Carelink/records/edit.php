<?php
// records/edit.php — Edit an existing medical record
include('../db.php');
$id = intval($_GET['id'] ?? 0);

// Get lists for dropdowns
$doctors = mysqli_query($conn, "SELECT Doctor_ID, Full_Name FROM doctor ORDER BY Full_Name ASC");
$patients = mysqli_query($conn, "SELECT Patient_ID, Full_Name FROM patient ORDER BY Full_Name ASC");

// Get current record
$record = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM medical_record WHERE Record_ID=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pid = $_POST['patient'];
  $did = $_POST['doctor'];
  $diag = $_POST['diagnosis'];
  $treat = $_POST['treatment'];

  $sql = "UPDATE medical_record 
          SET Patient_ID='$pid', Doctor_ID='$did', Diagnosis='$diag', Treatment='$treat'
          WHERE Record_ID=$id";
  mysqli_query($conn, $sql);
  header("Location: list.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Edit Record</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container" style="width:460px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#1e88e5;">Edit Medical Record</h2>
<form method="POST">
  <label>Patient</label>
  <select name="patient" required>
    <?php while($p = mysqli_fetch_assoc($patients)) { ?>
      <option value="<?= $p['Patient_ID'] ?>" <?= $p['Patient_ID']==$record['Patient_ID'] ? 'selected':'' ?>>
        <?= htmlspecialchars($p['Full_Name']) ?>
      </option>
    <?php } ?>
  </select>

  <label>Doctor</label>
  <select name="doctor" required>
    <?php while($d = mysqli_fetch_assoc($doctors)) { ?>
      <option value="<?= $d['Doctor_ID'] ?>" <?= $d['Doctor_ID']==$record['Doctor_ID'] ? 'selected':'' ?>>
        <?= htmlspecialchars($d['Full_Name']) ?>
      </option>
    <?php } ?>
  </select>

  <textarea name="diagnosis" required><?= htmlspecialchars($record['Diagnosis']) ?></textarea>
  <textarea name="treatment" required><?= htmlspecialchars($record['Treatment']) ?></textarea>
  <button type="submit">Update</button>
</form>
<br><a href="list.php" class="btn" style="background:#ccc;color:#333;">Back</a>
</div>
</body>
</html>
