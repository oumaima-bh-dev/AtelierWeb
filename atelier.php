<?php
include("config/db.php");
$id = $_GET["id"];
$sql = "SELECT * FROM ateliers WHERE id=$id";
$result = mysqli_query($conn, $sql);
$atelier = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>
<?php echo $atelier["titre"]; ?>
</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/scroll-animations.css">
<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    background:#fcf8f9;
    font-family:'Poppins', sans-serif;
    color:#2d2d2d;
}

.hero{

    min-height:100vh;
    display:flex;
    align-items:center;
    padding:60px 0;
}

.hero-image img{
    width:100%;
    height:700px;
    object-fit:cover;
    border-radius:30px;
}

.hero-content{

    padding-left:50px;
}

.category{

    display:inline-block;
    background:#f3d6df;
    color:#2d2d2d;
    padding:10px 18px;
    border-radius:30px;
    font-size:14px;
    margin-bottom:20px;
}

.hero-content h1{

    font-family:'Playfair Display', serif;
    font-size:62px;
    margin-bottom:25px;
}

.description{

    color:#666;
    line-height:2;
    margin-bottom:35px;
}

.info-box{

    background:white;
    border-radius:20px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.04);
}

.info-box h5{

    margin-bottom:15px;
    color:#c89daa;
}

.btn-reserver{

    display:inline-block;
    background:#d9b6c3;
    color:white;
    padding:16px 35px;
    border-radius:16px;
    text-decoration:none;
    transition:0.3s;
}

.btn-reserver:hover{

    background:#c89daa;
    color:white;
    transform:translateY(-2px);
}

.back-link{

    display:inline-block;
    margin-bottom:25px;
    text-decoration:none;
    color:#b68fa0;
}

@media(max-width:991px){

    .hero-content{
        padding-left:0;
        margin-top:40px;
    }

    .hero-content h1{

        font-size:42px;
    }

    .hero-image img{

        height:450px;
    }
}

</style>

</head>
<body>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-image">
                    <img
                    src="<?php echo $atelier["image"]; ?>"
                    alt="atelier"
                    >
                </div>

            </div>
            <div class="col-lg-6">
                <div class="hero-content">
                    <a href="index.php" class="back-link">
                        Retour à l’accueil
                    </a>
                    <div class="category">
                        Atelier Premium
                    </div>
                    <h1>
                        <?php echo $atelier["titre"]; ?>
                    </h1>
                    <p class="description">

                        Découvrez une expérience immersive dédiée
                        à la beauté, à la créativité et au lifestyle féminin.
                        Cet atelier vous permettra de développer
                        vos compétences dans une ambiance moderne,
                        élégante et inspirante.

                    </p>
                    <div class="info-box">
                        <h5>
                            Informations
                        </h5>
                        <p>
                            <strong>Date :</strong>
                            <?php echo $atelier["date_atelier"]; ?>
                        </p>
                        <p>
                            <strong>Durée :</strong>
                            <?php echo $atelier["duree"]; ?>
                        </p>
                        <p>
                            <strong>Places restantes :</strong>
                            <?php echo $atelier["places"]; ?>
                        </p>
                    </div>
                    <div class="info-box">
                        <h5>
                            Programme
                        </h5>
                        <p>
                            • Introduction professionnelle<br>

                            • Techniques modernes & tendances<br>

                            • Conseils experts beauté<br>

                            • Atelier pratique interactif<br>

                            • Questions / réponses
                        </p>
                    </div>
                    <a
                    href="inscription.php"
                    class="btn-reserver"
                    >
                        Réserver maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="assets/js/scroll-animations.js"></script>
</body>
</html>
