<?php

session_start();

if(!isset($_SESSION["admin"])){

    header("Location: login.php");
    exit();
}

include("config/db.php");

if(isset($_POST["ajouter"])){

    $titre = $_POST["titre"];
    $date = $_POST["date_atelier"];
    $duree = $_POST["duree"];
    $places = $_POST["places"];
    $image = $_POST["image"];

    $sqlAjout = "INSERT INTO ateliers
    (titre, date_atelier, duree, places, image)

    VALUES
    ('$titre','$date','$duree','$places','$image')";

    mysqli_query($conn, $sqlAjout);
}

$sql = "SELECT * FROM ateliers ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">

<title>Gestion Ateliers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#fcf8f9;
    font-family:Poppins;
}

.sidebar{
    width: 270px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: white;
    padding: 40px 30px;
    border-right: 1px solid #f1e4e8;
}

.logo{
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    margin-bottom: 60px;
    color: #c89daa;
}

.menu-link{
    display: block;
    text-decoration: none;
    color: #666;
    margin-bottom: 20px;
    padding: 14px 18px;
    border-radius: 14px;
    transition: 0.3s;
}

.menu-link:hover{
    background: #f8e7ec;
    color: #2d2d2d;
}
.main-content{
    margin-left:270px;
    padding:40px;
}

.table-box{
    background:white;
    padding:30px;
    border-radius:20px;
    
}
table td,
table th{
    vertical-align: middle;
}
img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:12px;
}

.btn-edit{
    background:#f3d6df;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    color:black;
}

.btn-delete{
    background:black;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    color:white;
}
.actions{
    display:flex;
    gap:12px;
    align-items:center;
}

</style>

</head>
<body>

<div class="sidebar">

    <h2 class="logo">
        Beauty Academy
    </h2>

    <a href="index.php" class="menu-link">
        Home
    </a>

    <a href="admin.php" class="menu-link">
        Dashboard
    </a>

    <a href="ateliers_admin.php" class="menu-link">
        Ateliers
    </a>

    <a href="inscription.php" class="menu-link">
        Nouvelle réservation
    </a>

    <a href="logout.php" class="menu-link">
        Logout
    </a>

</div>

<div class="main-content">

<div class="table-box">

<h2 class="mb-4">
Ajouter Atelier
</h2>

<form method="POST" class="mb-5">

<div class="row g-3">

<div class="col-md-4">
<input
type="text"
name="titre"
class="form-control"
placeholder="Titre"
required
>
</div>

<div class="col-md-2">
<input
type="date"
name="date_atelier"
class="form-control"
required
>
</div>

<div class="col-md-2">
<input
type="text"
name="duree"
class="form-control"
placeholder="Durée"
required
>
</div>

<div class="col-md-2">
<input
type="number"
name="places"
class="form-control"
placeholder="Places"
required
>
</div>

<div class="col-md-6">
<input
type="text"
name="image"
class="form-control"
placeholder="assets/images/photo.jpg"
required
>
</div>

<div class="col-md-3">
<button
type="submit"
name="ajouter"
class="btn-edit border-0"
>
Ajouter Atelier
</button>
</div>

</div>

</form>

<hr class="mb-5">

<h2 class="mb-4">
Liste des ateliers
</h2>

<table class="table">

<thead>

<tr>

<th>Image</th>
<th>Titre</th>
<th>Date</th>
<th>Durée</th>
<th>Places</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($atelier = mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<img src="<?php echo $atelier['image']; ?>">
</td>

<td>
<?php echo $atelier['titre']; ?>
</td>

<td>
<?php echo $atelier['date_atelier']; ?>
</td>

<td>
<?php echo $atelier['duree']; ?>
</td>

<td>
<?php echo $atelier['places']; ?>
</td>
<td>

<a
href="modifier_atelier.php?id=<?php echo $atelier['id']; ?>"
class="btn-edit"
>
Modifier
</a>

<a
href="supprimer_atelier.php?id=<?php echo $atelier['id']; ?>"
class="btn-delete"
onclick="return confirm('Supprimer atelier ?')"
>
Supprimer
</a>

</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>