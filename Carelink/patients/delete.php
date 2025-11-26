<?php
// patients/delete.php — delete patient record
include('../db.php');
$id = intval($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM patient WHERE Patient_ID=$id");
header("Location: list.php");
exit();
?>
