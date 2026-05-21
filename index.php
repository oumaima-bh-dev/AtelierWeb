<?php

include("config/db.php");

$sql = "SELECT * FROM ateliers";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Beauty Academy</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/scroll-animations.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#fcf8f9;
    font-family:'Poppins',sans-serif;
    color:#2d2d2d;
}

.top-bar{
    background:#f3d6df;
    text-align:center;
    padding:8px;
    font-size:13px;
    letter-spacing:1px;
}

.navbar{
    background:white;
    padding:22px 0;
    border-bottom:1px solid #f1e4e8;
}

.navbar-brand{
    font-family:'Playfair Display',serif;
    font-size:34px;
    color:#2d2d2d !important;
    letter-spacing:3px;
}

.nav-link{
    color:#555 !important;
    margin-left:20px;
    font-size:14px;
    text-transform:uppercase;
    letter-spacing:1px;
}

.hero{
    height:90vh;
    background:
    linear-gradient(rgba(255,255,255,0.15), rgba(255,255,255,0.15)),
    url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1600&auto=format&fit=crop');

    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
}

.hero-content{
    background:rgba(255,255,255,0.65);
    padding:50px;
    max-width:520px;
    margin-left:8%;
    backdrop-filter:blur(6px);
}

.hero-content h1{
    font-family:'Playfair Display',serif;
    font-size:68px;
    margin-bottom:20px;
    color:#2d2d2d;
}

.hero-content p{
    color:#666;
    line-height:1.9;
    margin-bottom:30px;
}

.btn-soft{
    background:#d9b6c3;
    color:white;
    padding:14px 35px;
    border:none;
    text-decoration:none;
    transition:0.4s;
}

.btn-soft:hover{
    background:#c89daa;
    color:white;
}

.section-title{
    text-align:center;
    margin-top:90px;
    margin-bottom:60px;
}

.section-title h2{
    font-family:'Playfair Display',serif;
    font-size:42px;
    color:#2d2d2d;
}

.section-title p{
    color:#888;
    margin-top:10px;
}

.atelier-card{
    background:white;
    overflow:hidden;
    transition:0.4s;
    border:none;
}

.atelier-card:hover{
    transform:translateY(-8px);
}

.atelier-card img{
    width:100%;
    height:320px;
    object-fit:cover;
}

.atelier-content{
    padding:25px;
}

.atelier-content h4{
    font-family:'Playfair Display',serif;
    margin-bottom:15px;
}

.atelier-content p{
    color:#777;
    font-size:15px;
    line-height:1.8;
}

.places{
    color:#c89daa;
    font-weight:600;
}

.stats{
    margin-top:100px;
    background:#f8e7ec;
    padding:80px 0;
}

.stat-box h1{
    font-family:'Playfair Display',serif;
    font-size:55px;
    color:#c89daa;
}

.stat-box p{
    color:#666;
    letter-spacing:1px;
}

footer{
    background:white;
    padding:80px 0 40px;
}

.footer-title{
    font-family:'Playfair Display',serif;
    font-size:30px;
    margin-bottom:20px;
}

.footer-text{
    color:#777;
    line-height:1.8;
}

</style>

</head>

<body>

<div class="top-bar">
ATELIERS BEAUTÉ POUR FEMMES MODERNES
</div>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="#">
BEAUTY ACADEMY
</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu"
>
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#">
Accueil
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#ateliers">
Ateliers
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="login.php">
Admin
</a>
</li>

</ul>

</div>

</div>

</nav>

<section class="hero">

<div class="hero-content">

<h1>
Beauté & Créativité
</h1>

<p>
Découvrez des ateliers premium dédiés à la beauté,
au bien-être féminin et à la créativité moderne.
</p>

<a href="#ateliers" class="btn-soft">
Découvrir les ateliers
</a>

</div>

</section>

<section id="ateliers">

<div class="container">

<div class="section-title">

<h2>
Ateliers Populaires
</h2>

<p>
Découvrez nos ateliers les plus demandés
</p>

</div>

<div class="row g-4">

<?php while($atelier = mysqli_fetch_assoc($result)){ ?>

<div class="col-md-6 col-lg-3">

<div class="atelier-card shadow-sm h-100">

<img
src="<?php echo $atelier['image']; ?>"
alt="atelier"
>

<div class="atelier-content">

<h4>
<?php echo $atelier['titre']; ?>
</h4>

<p>
Date :
<?php echo $atelier['date_atelier']; ?>
</p>

<p>
Durée :
<?php echo $atelier['duree']; ?>
</p>

<p class="places">
Places restantes :
<?php echo $atelier['places']; ?>
</p>

<a
href="atelier.php?id=<?php echo $atelier["id"]; ?>"
class="btn-soft d-block text-center mt-4"
>
Découvrir
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</section>

<section class="stats">

<div class="container">

<div class="row text-center">

<div class="col-md-4 stat-box">
<h1>500+</h1>
<p>CLIENTES SATISFAITES</p>
</div>

<div class="col-md-4 stat-box">
<h1>15</h1>
<p>ATELIERS PREMIUM</p>
</div>

<div class="col-md-4 stat-box">
<h1>98%</h1>
<p>TAUX DE SATISFACTION</p>
</div>

</div>

</div>

</section>

<footer>

<div class="container text-center">

<h2 class="footer-title">
Beauty Academy
</h2>

<p class="footer-text">
Formations premium autour de la beauté,
du bien-être féminin et de la créativité moderne.
</p>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/scroll-animations.js"></script>

</body>
</html>