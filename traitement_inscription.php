<?php
session_start();
include("config/db.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $telephone = htmlspecialchars(trim($_POST["telephone"]));
    $atelier = htmlspecialchars(trim($_POST["atelier"]));
    $niveau = htmlspecialchars(trim($_POST["niveau"]));
    $mode = htmlspecialchars(trim($_POST["mode"]));
    $commentaire = htmlspecialchars(trim($_POST["commentaire"]));
    if(
        empty($nom) ||
        empty($prenom) ||
        empty($email) ||
        empty($telephone)
    ){
        $_SESSION["message"] = "Veuillez remplir tous les champs";
        $_SESSION["type"] = "danger";
        header("Location: inscription.php");
        exit();
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION["message"] = "Adresse email invalide";
        $_SESSION["type"] = "danger";
        header("Location: inscription.php");
        exit();
    }
    $checkPlaces = "SELECT places
    FROM ateliers
    WHERE titre = '$atelier'";
    $resultPlaces = mysqli_query($conn, $checkPlaces);
    $atelierData = mysqli_fetch_assoc($resultPlaces);
    if($atelierData["places"] <= 0){
        $_SESSION["message"] = "Plus de places disponibles";
        $_SESSION["type"] = "danger";
        header("Location: inscription.php");
        exit();
    }
    $sql = "INSERT INTO inscriptions
    (
        nom,
        prenom,
        email,
        telephone,
        atelier,
        niveau,
        mode_formation,
        commentaire
    )
    VALUES
    (
        '$nom',
        '$prenom',
        '$email',
        '$telephone',
        '$atelier',
        '$niveau',
        '$mode',
        '$commentaire'
    )";
    if(mysqli_query($conn, $sql)){
        $updatePlaces = "UPDATE ateliers
        SET places = places - 1
        WHERE titre = '$atelier'";
        mysqli_query($conn, $updatePlaces);
        $_SESSION["message"] = "Réservation ajoutée avec succès";
        $_SESSION["type"] = "success";
    }else{
        $_SESSION["message"] = "Erreur lors de l'ajout";
        $_SESSION["type"] = "danger";
    }

    header("Location: inscription.php");
    exit();
}

?>