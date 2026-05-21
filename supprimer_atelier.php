<?php

include("config/db.php");

$id = $_GET["id"];

$sql = "DELETE FROM ateliers WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: ateliers_admin.php");

?>