<?php

include("config/db.php");

$id = $_GET["id"];

$sql = "SELECT * FROM ateliers WHERE id=$id";

$result = mysqli_query($conn, $sql);

$atelier = mysqli_fetch_assoc($result);

if(isset($_POST["modifier"])){

    $titre = $_POST["titre"];
    $date = $_POST["date_atelier"];
    $duree = $_POST["duree"];
    $places = $_POST["places"];
    $image = $_POST["image"];

    $update = "UPDATE ateliers SET

    titre='$titre',
    date_atelier='$date',
    duree='$duree',
    places='$places',
    image='$image'

    WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: ateliers_admin.php");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">

<title>Modifier Atelier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#fcf8f9;
    font-family:Poppins;
}

.box{
    max-width:700px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:20px;
}

.btn-save{
    background:#f3d6df;
    border:none;
    padding:12px 20px;
    border-radius:12px;
}

img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:20px;
}

</style>

</head>
<body>

<div class="box">

<h2 class="mb-4">
Modifier Atelier
</h2>

<img src="<?php echo $atelier['image']; ?>">

<form method="POST">

<div class="mb-3">
<label>Titre</label>
<input
type="text"
name="titre"
class="form-control"
value="<?php echo $atelier['titre']; ?>"
required
>
</div>

<div class="mb-3">
<label>Date</label>
<input
type="date"
name="date_atelier"
class="form-control"
value="<?php echo $atelier['date_atelier']; ?>"
required
>
</div>

<div class="mb-3">
<label>Durée</label>
<input
type="text"
name="duree"
class="form-control"
value="<?php echo $atelier['duree']; ?>"
required
>
</div>

<div class="mb-3">
<label>Places</label>
<input
type="number"
name="places"
class="form-control"
value="<?php echo $atelier['places']; ?>"
required
>
</div>

<div class="mb-3">
<label>Image</label>
<input
type="text"
name="image"
class="form-control"
value="<?php echo $atelier['image']; ?>"
required
>
</div>

<button
type="submit"
name="modifier"
class="btn-save"
>
Enregistrer
</button>

</form>

</div>

</body>
</html>