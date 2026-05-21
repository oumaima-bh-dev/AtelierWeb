<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation Atelier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/scroll-animations.css">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{

            min-height: 100vh;
            background:
            linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0.2)),
            url('https://images.unsplash.com/photo-1515377905703-c4788e51af15?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            padding: 40px 15px;
        }

        .reservation-container{

            width: 100%;
            max-width: 1200px;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(12px);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
        }

        .left-side{

            background:
            linear-gradient(rgba(216,182,195,0.55), rgba(216,182,195,0.55)),
            url('https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            min-height: 100%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
        }

        .left-side h1{
            font-family: 'Playfair Display', serif;
            font-size: 58px;
            margin-bottom: 25px;
        }

        .left-side p{

            line-height: 2;
            font-size: 15px;
        }

        .right-side{

            padding: 50px;
        }

        .form-title{

            font-family: 'Playfair Display', serif;
            color: #2d2d2d;
            margin-bottom: 35px;
            font-size: 42px;
        }

        .form-control,
        .form-select{

            border: 1px solid #eee;
            border-radius: 14px;
            padding: 14px;
            background: rgba(255,255,255,0.8);
        }

        .form-control:focus,
        .form-select:focus{
            border-color: #d9b6c3;
            box-shadow: 0 0 0 0.2rem rgba(217,182,195,0.25);
        }

        label{

            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        .btn-soft{

            background: #d9b6c3;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 14px;
            width: 100%;
            transition: 0.4s;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .btn-soft:hover{
            background: #c89daa;
            color: white;
            transform: translateY(-2px);
        }

        .back-link{
            text-decoration: none;
            color: #b68fa0;
            font-size: 14px;
        }

        .alert{
            border-radius: 14px;
            border: none;
        }

        @media(max-width:991px){

            .left-side{
                min-height: 350px;
            }
            .left-side h1{
                font-size: 42px;
            }
            .right-side{
                padding: 35px;
            }
        }

    </style>
</head>
<body>

<div class="reservation-container">
    <div class="row g-0">
        <div class="col-lg-5">
            <div class="left-side">
                <h1>
                    Join Our Premium Workshops
                </h1>
                <p>
                    Découvrez des expériences uniques autour de la beauté,
                    de la créativité et du lifestyle féminin moderne.
                </p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="right-side">
                <a href="index.php" class="back-link">
                     Retour à l’accueil
                </a>
                <h2 class="form-title">
                    Réserver votre place
                </h2>
                <?php
                if(isset($_SESSION["message"])){
                ?>
                <div class="alert alert-<?php echo $_SESSION["type"]; ?>">

                    <?php echo $_SESSION["message"]; ?>
                </div>
                <?php
                unset($_SESSION["message"]);
                unset($_SESSION["type"]);
                }
                ?>
                <form
                    action="traitement_inscription.php"
                    method="POST"
                    onsubmit="return validerFormulaire()"
                >
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label>Nom</label>
                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                class="form-control"
                            >
                        </div>
                        <div class="col-md-6 mb-4">
                            <label>Prénom</label>
                            <input
                                type="text"
                                name="prenom"
                                id="prenom"
                                class="form-control"
                            >
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label>Email</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                            >
                        </div>
                        <div class="col-md-6 mb-4">
                            <label>Téléphone</label>
                            <input
                                type="text"
                                name="telephone"
                                id="telephone"
                                class="form-control"
                            >
                        </div>
                    </div>
                    <div class="mb-4">
                        <label>Atelier choisi</label>
                        <select
                            name="atelier"
                            class="form-select"
                        >
                            <option>
                                Nail Art Professionnel
                            </option>
                            <option>
                                Maquillage Professionnel
                            </option>
                            <option>
                                Création de Bijoux
                            </option>
                            <option>
                                Instagram & Branding
                            </option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label>Niveau</label>
                            <select
                                name="niveau"
                                class="form-select"
                            >
                                <option>
                                    Débutant
                                </option>
                                <option>
                                    Intermédiaire
                                </option>
                                <option>
                                    Avancé
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label>Mode</label>
                             <select
                                name="mode"
                                class="form-select"
                            >
                                    <option>
                                        Présentiel
                                    </option>
                                    <option>
                                         Distanciel
                                    </option>
                             </select>
                        </div>

                        </div>
                    <div class="mb-4">
                        <label>Commentaire</label>
                        <textarea
                            name="commentaire"
                            id="commentaire"
                            rows="4"
                            class="form-control"
                        ></textarea>
                    </div>
                    <button
                        type="submit"
                        class="btn-soft"
                    >
                        Confirmer la réservation
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/script.js"></script>
<script src="assets/js/scroll-animations.js"></script>
</body>
</html>
