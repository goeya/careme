<?php
// doctors/delete.php — remove a doctor by ID
include('../db.php');
$id = intval($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM doctor WHERE Doctor_ID=$id");
header("Location: list.php");
exit();
?>
