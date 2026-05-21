<?php
include("config/db.php");
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $sql = "DELETE FROM inscriptions WHERE id = $id";
    if(mysqli_query($conn, $sql)){
        header("Location: admin.php");
        exit();
    }else{
        echo "Erreur lors de la suppression";
    }
}
?>