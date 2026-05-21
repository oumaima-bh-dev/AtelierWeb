<?php
session_start();
include("config/db.php");
if(isset($_POST["login"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $sql = "SELECT * FROM admin
    WHERE email='$email'
    AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        $_SESSION["admin"] = $email;
        header("Location: admin.php");
        exit();
    }else{
        $erreur = "Email ou mot de passe incorrect";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/scroll-animations.css">

<style>

body{

    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
    linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0.2)),
    url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1600&auto=format&fit=crop');

    background-size: cover;
    background-position: center;
    font-family: 'Poppins', sans-serif;
}

.login-box{

    width: 100%;
    max-width: 450px;
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(12px);
    border-radius: 30px;
    padding: 45px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}

.login-title{

    font-family: 'Playfair Display', serif;
    text-align: center;
    margin-bottom: 35px;
    color: #2d2d2d;
}

.form-control{

    border-radius: 14px;
    padding: 14px;
    border: 1px solid #eee;
}

.form-control:focus{

    border-color: #d9b6c3;
    box-shadow: 0 0 0 0.2rem rgba(217,182,195,0.25);
}

.btn-login{

    background: #d9b6c3;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 14px;
    width: 100%;
    transition: 0.3s;
}

.btn-login:hover{

    background: #c89daa;
    color: white;
}

.alert{
    border-radius: 14px;
}

.back-link{

    text-decoration: none;
    color: #b68fa0;
    font-size: 14px;
}
</style>
</head>
<body>
<div class="login-box">
    <a href="index.php" class="back-link">
         Retour à l’accueil
    </a>
    <h1 class="login-title">
        Admin Login
    </h1>
    <?php if(isset($erreur)){ ?>

        <div class="alert alert-danger">
            <?php echo $erreur; ?>
        </div>

    <?php } ?>
    <form method="POST">
        <div class="mb-4">

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Email admin"
                required
            >
        </div>
        <div class="mb-4">
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Mot de passe"
                required
            >
        </div>
        <button
            type="submit"
            name="login"
            class="btn-login"
        >
            Se connecter
        </button>

    </form>

</div>

<script src="assets/js/scroll-animations.js"></script>
</body>
</html>
