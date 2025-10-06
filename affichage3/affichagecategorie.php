<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>InfoScreen</title>
	<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    #navigation {
        font-size: 28pt;
        color: #003366;
        background-color: #ffffff;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 30px;
    }

    #contenu {
        background-color: #ffffff;
        padding: 20px;
        margin-top: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 90%;
        margin: 0 auto;
    }

    h1, h3 {
        color: #006EFF;
        text-align: center;
    }

    p {
        color: #333333;
        background-color: #fff;
        padding: 15px;
        border-left: 4px solid #006EFF;
        margin-top: 15px;
        border-radius: 4px;
    }
</style>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <!-- Favicon-->
        
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Simple line icons-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.min.css" rel="stylesheet" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="../css/styles.css" rel="stylesheet" />
</head>
<body>
<a class="menu-toggle rounded" href="#"><i class="fas fa-bars"></i></a>
        <nav id="sidebar-wrapper">
            <ul class="sidebar-nav">
                <li class="sidebar-nav-item"><a href="../index.php">Page d'accueil</a></li>

            </ul>
        </nav>

<div id="navigation">
        Affichage des catégories

</div>

<div id="contenu">
<?php
  

// Niveau 3 de difficulté ==> récupération du paramètre passé dans l'URL de la page Web + test

$mysqli = new mysqli('localhost','e22308194sql','yzz8PBAQ','e22308194_db1');
                if ($mysqli->connect_errno)
                {
                // Affichage d'un message d'erreur
                echo "Error: Problème de connexion à la BDD \n";
                echo "Errno: " . $mysqli->connect_errno . "\n";
                echo "Error: " . $mysqli->connect_error . "\n";
                // Arrêt du chargement de la page
                exit();
                }
                if (!$mysqli->set_charset("utf8")) {
                    printf("Pb de chargement du jeu de car. utf8 : %s\n", $mysqli->error);
                    exit();
                    }
                //echo ("Connexion BDD réussie !");
				mysqli_report(MYSQLI_REPORT_OFF);

// Préparation de la 1ère requête SQL pour récupérer l'identifiant et l'intitulé de toutes les catgories (8 maximum)
// A COMPLETER
$requete1="SELECT ctg_numero,ctg_intitule FROM t_categorie_ctg; ";

//echo ($requete1);

// Exécution de la 1ère requête SQL
$result1 = $mysqli->query($requete1);

// Traitement suite à l'exécution de la 1ère requête SQL
if( $result1 == false ) //Erreur lors de l’exécution de la requête
{
// La requête a echoué (<=> couleur rouge dans phpmyadmin)
    echo "Error: La requête a échoué \n";
    echo "Errno: " . $mysqli->errno . "\n";
    echo "Error: " . $mysqli->error . "\n";
    exit();
}
else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
{
	// Si aucune ligne de résultat
	if( $result1->num_rows == 0 ){
		echo("Aucune catégorie \n");
	}
	else{
		$id = array();
        $titre = array();
		$i = 0;
        if(isset($_GET['indice']))
		{
			echo ("Valeur de indice : ");
			echo ($_GET['indice']);
			echo ("<br />");
		}else{
			echo ("Vous avez oublié le paramètre !");
			exit();
		}
		
		// Boucle de remplissage
		while( $row = $result1->fetch_assoc() ){
		// du tableau PHP $id pour stocker les identifiants des catégories existantes
		 $id[$i] = $row['ctg_numero'];
		// et du tableau $titre pour récupérer les intitulés des catégories
		$titre[$i] = $row['ctg_intitule'];
		//echo "ID: " . $id[$_GET['indice']] . " - Intitulé: " . $titre[$_GET['indice']] . "<br />";
            $i++;

		}

		// Affichage de l'intitulé de la catégorie
		echo "<h3> " . $titre[$_GET['indice']] . "</h3>";
	}
    $nbcat=$result1->num_rows;

}

// Préparation de la 2ème requête SQL pour récupérer les informations de la catégorie dont on connaît l'identifiant


$requete2="SELECT nfr_texte FROM t_categorie_ctg JOIN t_information_nfr USING (ctg_numero) WHERE ctg_numero ='" . $id[$_GET['indice']] . "'; ";

// Niveau 1 de difficulté ==> identifiant stocké dans la case $id[0] pour le fichier affichagecategorie.php
// Niveau 2 de difficulté ==> identifiant stocké dans la case $id[0] pour le fichier affichagecategorie.php
// Niveau 3 de difficulté ==> identifiant stocké dans la case $id[$_GET['indice']]


//echo ($requete2);

// Exécution de la 2ème requête SQL
$result2 = $mysqli->query($requete2);

// Traitement suite à l'exécution de la 1ère requête SQL
if( $result2 == false ) //Erreur lors de l’exécution de la requête
{
// La requête a echoué (<=> couleur rouge dans phpmyadmin)
	echo "Error: La requête a échoué \n";
	echo "Errno: " . $mysqli->errno . "\n";
	echo "Error: " . $mysqli->error . "\n";
	exit();
}
else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
{

	// Si aucune ligne de résultat
	if( $result2->num_rows == 0 ){
		echo"Aucune information\n";
	}
	else{

		// Boucle de récupération et d'affichage des textes des informations de la catégorie
		while ($row = $result2->fetch_assoc()) {
            // Affichage du texte de l'information
            echo "<p>" . htmlspecialchars($row['nfr_texte']) . "</p>";
        }
		
	}
	$numero=$_GET['indice']+1;
}

// Fermeture de la connexion avec la base de données MariaDB
$mysqli->close();

// Redirection automatique vers la page de catégorie suivante
if($nbcat>$numero){
    header("refresh:3;url=affichagecategorie.php?indice=".$numero.""); // ==> Depuis le fichier affichagecategorie.php, aux niveaux 1 et 2 de difficulté
  
  }else{
	header("refresh:3;url=affichagecategorie.php?indice=0");

  }

?>
</div>
    <!-- Footer-->
	<footer class="footer text-center">

	</footer>
	<!-- Scroll to Top Button-->
	<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
	<!-- Bootstrap core JS-->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
	<!-- Core theme JS-->
	<script src="../js/scripts.js"></script>
</body>
</html>
