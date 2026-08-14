<?php
include "auth.php";
include "config.php";
requireAdmin();

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");

header("Location:index.php");
?>
