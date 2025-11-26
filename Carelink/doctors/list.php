<?php
// doctors/list.php — displays all doctors
include('../db.php');
$result = mysqli_query($conn, "SELECT * FROM doctor ORDER BY Doctor_ID ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctors | CareLink</title>
<link rel="stylesheet" href="../style.css">
<style>
.container { width: 90%; margin: 40px auto; }
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom:15px; }
h2 { color: #1e88e5; }
table { width: 100%; border-collapse: collapse; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.08); }
th, td { padding: 12px; border-bottom:1px solid #eee; text-align:center; }
th { background:#1e88e5; color:#fff; }
tr:hover { background:#f4f9ff; }
</style>
</head>
<body>
<div class="container">
  <div class="topbar">
    <h2>Doctors List</h2>
    <a href="add.php" class="btn">+ Add Doctor</a>
  </div>

  <table>
    <tr>
      <th>ID</th><th>Full Name</th><th>Specialty</th><th>Contact</th><th>License</th><th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['Doctor_ID'] ?></td>
      <td><?= htmlspecialchars($row['Full_Name']) ?></td>
      <td><?= htmlspecialchars($row['Specialty']) ?></td>
      <td><?= htmlspecialchars($row['Contact_Number']) ?></td>
      <td><?= htmlspecialchars($row['License_Number']) ?></td>
      <td>
        <a href="edit.php?id=<?= $row['Doctor_ID'] ?>" class="btn">Edit</a>
        <a href="delete.php?id=<?= $row['Doctor_ID'] ?>" class="btn" style="background:#e53935;">Delete</a>
      </td>
    </tr>
    <?php } ?>
  </table>
  <br><a href="../dashboard.php" class="btn">← Back to Dashboard</a>
</div>
</body>
</html>
