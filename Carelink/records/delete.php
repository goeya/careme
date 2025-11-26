<?php
// records/delete.php — Delete a record
include('../db.php');
$id = intval($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM medical_record WHERE Record_ID=$id");
header("Location: list.php");
exit();
?>
