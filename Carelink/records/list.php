<?php
// records/list.php — Display all medical records
include('../db.php');

// Get records with doctor and patient names
$sql = "SELECT m.Record_ID, p.Full_Name AS patient, d.Full_Name AS doctor,
               m.Diagnosis, m.Treatment
        FROM medical_record m
        LEFT JOIN patient p ON m.Patient_ID = p.Patient_ID
        LEFT JOIN doctor d ON m.Doctor_ID = d.Doctor_ID
        ORDER BY m.Record_ID DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Medical Records | CareLink</title>
<link rel="stylesheet" href="../style.css">
<style>
.container { width: 92%; margin: 40px auto; }
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
h2 { color: #1e88e5; }
table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.08); }
th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; }
th { background: #1e88e5; color: #fff; }
tr:hover { background: #f4f9ff; }
</style>
</head>
<body>
<div class="container">
  <div class="topbar">
    <h2>Medical Records</h2>
    <a href="add.php" class="btn">+ Add Record</a>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Patient</th>
      <th>Doctor</th>
      <th>Diagnosis</th>
      <th>Treatment</th>
      <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['Record_ID'] ?></td>
      <td><?= htmlspecialchars($row['patient']) ?></td>
      <td><?= htmlspecialchars($row['doctor']) ?></td>
      <td><?= htmlspecialchars($row['Diagnosis']) ?></td>
      <td><?= htmlspecialchars($row['Treatment']) ?></td>
      <td>
        <a href="edit.php?id=<?= $row['Record_ID'] ?>" class="btn">Edit</a>
        <a href="delete.php?id=<?= $row['Record_ID'] ?>" class="btn" style="background:#e53935;">Delete</a>
      </td>
    </tr>
    <?php } ?>
  </table>

  <br><a href="../dashboard.php" class="btn">← Back to Dashboard</a>
</div>
</body>
</html>
