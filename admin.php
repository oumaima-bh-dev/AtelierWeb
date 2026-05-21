<?php
session_start();
if(!isset($_SESSION["admin"])){
    header("Location: login.php");
    exit();
}
?>
<?php
include("config/db.php");
$sql = "SELECT * FROM inscriptions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);
$presentiel = mysqli_query(
$conn,
"SELECT * FROM inscriptions WHERE mode_formation='Présentiel'"
);
$totalPresentiel = mysqli_num_rows($presentiel);
$distanciel = mysqli_query(
$conn,
"SELECT * FROM inscriptions WHERE mode_formation='Distanciel'"
);
$totalDistanciel = mysqli_num_rows($distanciel);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/scroll-animations.css">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body{
            background: #fcf8f9;
            font-family: 'Poppins', sans-serif;
            color: #2d2d2d;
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
            margin-left: 270px;
            padding: 40px;
        }
        .page-title{
            font-family: 'Playfair Display', serif;
            font-size: 50px;
            margin-bottom: 10px;
        }
        .subtitle{
            color: #888;
            margin-bottom: 40px;
        }
        .stat-card{
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            transition: 0.4s;
            height: 100%;
        }
        .stat-card:hover{
            transform: translateY(-6px);
        }
        .stat-card h1{
            font-size: 52px;
            color: #c89daa;
            font-family: 'Playfair Display', serif;
        }
        .stat-card p{
            color: #888;
            letter-spacing: 1px;
        }
        .table-box{
            margin-top: 45px;
            background: white;
            border-radius: 30px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }
        .table-title{
            font-family: 'Playfair Display', serif;
            margin-bottom: 30px;
        }
        .search-input{
            border-radius: 14px;
            border: 1px solid #eee;
            padding: 14px;
        }
        .search-input:focus{
            border-color: #d9b6c3;
            box-shadow: 0 0 0 0.2rem rgba(217,182,195,0.2);
        }
        .table{

            vertical-align: middle;
        }
        .table thead{
            background: #f8e7ec;
        }
        .table th{

            border: none;
            color: #555;
            font-size: 14px;
            padding: 18px;
        }

        .table td{

            border-color: #f3f3f3;
            padding: 18px;
        }

        .badge-soft{

          
            padding: 10px 14px;
            border-radius: 30px;
            font-size: 13px;
        }

.actions{

    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.btn-edit{

    background: #f3d6df;
    color: #2d2d2d;
    border: none;
    padding: 10px 18px;
    border-radius: 14px;
    text-decoration: none;
    transition: 0.3s;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 110px;
}

.btn-edit:hover{

    background: #e7becb;
    transform: translateY(-2px);
    color: #2d2d2d;
}

.btn-delete{

    background: #2d2d2d;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 14px;
    text-decoration: none;
    transition: 0.3s;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 110px;
}

.btn-delete:hover{

    background: #111;
    transform: translateY(-2px);
    color: white;
}

        .btn-edit{

            background: #f3d6df;
            color: #2d2d2d;
            border: none;
            padding: 10px 16px;
            border-radius: 12px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-edit:hover{

            background: #e8c2ce;
        }

        .btn-delete{

            background: #2d2d2d;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 12px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-delete:hover{

            background: black;
            color: white;
        }

        @media(max-width:991px){

            .sidebar{

                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content{
                margin-left: 0;
            }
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

    <h1 class="page-title">
        Admin Dashboard
    </h1>
    <p class="subtitle">
        Gérez les réservations et les ateliers premium
    </p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <h1>
                    <?php echo $total; ?>
                </h1>
                <p>
                    TOTAL RÉSERVATIONS
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h1>
                    <?php echo $totalPresentiel; ?>
                </h1>
                <p>
                    PRÉSENTIEL
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <h1>
                    <?php echo $totalDistanciel; ?>
                </h1>
                <p>
                    DISTANCIEL
                </p>
            </div>
        </div>
    </div>
    <div class="table-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="table-title">
                Réservations récentes
            </h3>

            <input
                type="text"
                id="recherche"
                class="form-control search-input w-25"
                placeholder="Rechercher..."
                onkeyup="rechercherTableau()"
            >
        </div>
        <div class="table-responsive">
            <table
                class="table align-middle"
                id="tableInscriptions"
            >
                <thead>
               <tr>
                   
                        <th>Cliente</th>
                        <th>Email</th>
                        <th>Atelier</th>
                        <th>Niveau</th>
                        <th>Mode</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                       
                        <td>
                            <strong>
                                <?php
                                echo $row["nom"] . " " . $row["prenom"];
                                ?>
                            </strong>
                        </td>
                        <td>
                            <?php echo $row["email"]; ?>
                        </td>
                        <td>
                            <?php echo $row["atelier"]; ?>
                        </td>
                        <td>
                            <?php echo $row["niveau"]; ?>
                        </td>
                        <td>
                            <span class="badge-soft">4                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  
                                <?php
                                echo $row["mode_formation"];
                                ?>

                            </span>
                        </td>
                        <td>
                            <?php echo $row["date_inscription"]; ?>
                        </td>
                       <td>
    <div class="actions">
        <a
            href="modifier.php?id=<?php echo $row['id']; ?>"
            class="btn-edit"
        >
            Modifier
        </a>
        <a
            href="supprimer.php?id=<?php echo $row['id']; ?>"
            class="btn-delete"
            onclick="return confirm('Supprimer cette réservation ?')"
        >
            Supprimer
        </a>
    </div>
</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
function rechercherTableau(){
    let input = document.getElementById("recherche");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("tableInscriptions");
    let tr = table.getElementsByTagName("tr");
    for(let i = 1; i < tr.length; i++){
        let texte = tr[i].textContent.toLowerCase();
        if(texte.indexOf(filter) > -1){
            tr[i].style.display = "";
        }else{
            tr[i].style.display = "none";
        }
    }
}
</script>
<script src="assets/js/scroll-animations.js"></script>
</body>
</html>
