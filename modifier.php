<?php
include("config/db.php");
$id = $_GET["id"];
$sql = "SELECT * FROM inscriptions WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if(isset($_POST["modifier"])){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $atelier = $_POST["atelier"];
    $niveau = $_POST["niveau"];
    $mode = $_POST["mode"];
    $commentaire = $_POST["commentaire"];
    $update = "UPDATE inscriptions SET
    nom='$nom',
    prenom='$prenom',
    email='$email',
    telephone='$telephone',
    atelier='$atelier',
    niveau='$niveau',
    mode_formation='$mode',
    commentaire='$commentaire'
    WHERE id=$id";
    if(mysqli_query($conn, $update)){
        header("Location: admin.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Réservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/scroll-animations.css">
    <style>
        body{
            min-height: 100vh;
            background:
            linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0.2)),
            url('https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=1400&auto=format&fit=crop');

         background-size: cover;
            background-position: center;

            display: flex;
            align-items: center;
            justify-content: center;

            font-family: Arial, sans-serif;
        }
        .glass-box{
            width: 100%;
            max-width: 850px;
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }

        .title{
            color: #ff2e7c;
            font-weight: bold;
        }

        .form-control,
        .form-select{

            border-radius: 14px;
            border: none;
            padding: 12px;
        }

        .btn-save{

            background: linear-gradient(135deg, #ff4f93, #ff85b3);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 12px;
            transition: 0.3s;
        }

        .btn-save:hover{
            transform: scale(1.02);
            color: white;
        }

        .btn-back{

            border-radius: 14px;
            padding: 12px;
        }

        label{
            font-weight: 600;
            margin-bottom: 8px;
        }

    </style>

</head>
<body>

<div class="glass-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="title">
            Modifier la Réservation
        </h2>
        <a href="admin.php" class="btn btn-dark btn-back">
            Retour
        </a>
    </div>
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nom</label>
                <input
                    type="text"
                    name="nom"
                    class="form-control"
                    value="<?php echo $row['nom']; ?>"
                >
            </div>
            <div class="col-md-6 mb-3">
                <label>Prénom</label>
                <input
                    type="text"
                    name="prenom"
                    class="form-control"
                    value="<?php echo $row['prenom']; ?>"
                >
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo $row['email']; ?>"
                >
            </div>
            <div class="col-md-6 mb-3">
                <label>Téléphone</label>
                <input
                    type="text"
                    name="telephone"
                    class="form-control"
                    value="<?php echo $row['telephone']; ?>"
                >
            </div>
        </div>
        <div class="mb-3">
            <label>Atelier</label>
            <select name="atelier" class="form-select">
                <option <?php if($row['atelier']=="Nail Art Professionnel") echo "selected"; ?>>
                    Nail Art Professionnel
                </option>
                <option <?php if($row['atelier']=="Maquillage Professionnel") echo "selected"; ?>>
                    Maquillage Professionnel
                </option>
                <option <?php if($row['atelier']=="Création de Bijoux") echo "selected"; ?>>
                    Création de Bijoux
                </option>
                <option <?php if($row['atelier']=="Instagram & Branding") echo "selected"; ?>>
                    Instagram & Branding
                </option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Niveau</label>
                <select name="niveau" class="form-select">
                    <option <?php if($row['niveau']=="Débutant") echo "selected"; ?>>
                        Débutant
                    </option>
                    <option <?php if($row['niveau']=="Intermédiaire") echo "selected"; ?>>
                        Intermédiaire
                    </option>
                    <option <?php if($row['niveau']=="Avancé") echo "selected"; ?>>
                        Avancé
                    </option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Mode</label>
                <select name="mode" class="form-select">
                    <option <?php if($row['mode_formation']=="Présentiel") echo "selected"; ?>>
                        Présentiel
                    </option>
                    <option <?php if($row['mode_formation']=="Distanciel") echo "selected"; ?>>
                        Distanciel
                    </option>
                </select>
            </div>
        </div>
        <div class="mb-4">
            <label>Commentaire</label>
            <textarea
                name="commentaire"
                rows="4"
                class="form-control"
            ><?php echo $row['commentaire']; ?></textarea>
        </div>
        <button
            type="submit"
            name="modifier"
            class="btn btn-save w-100"
        >
            Enregistrer les modifications
        </button>
    </form>
</div>
<script src="assets/js/scroll-animations.js"></script>
</body>
</html>
