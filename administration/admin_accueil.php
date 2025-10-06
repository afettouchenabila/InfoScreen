  
<?php
/* Vérification ci-dessous à faire sur toutes les pages dont l'accès est
autorisé à un utilisateur connecté. */
session_start();
if(!isset($_SESSION['login']) || !isset($_SESSION['role'])) { //A COMPLETER pour tester aussi le rôle...
//Si la session n'est pas ouverte, redirection vers la page du formulaire
  header("Location:session.php");
  exit();
}
?>
<html>
<head>
<!--entête du fichier HTML-->
  <meta charset="utf-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
          <meta name="description" content="" />
          <meta name="author" content="" />
          <title>Mon application web</title>
          <!-- Favicon-->
          <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
          <!-- Font Awesome icons (free version)-->
          <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
          <!-- Simple line icons-->
          <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.min.css" rel="stylesheet" />
          <!-- Google fonts-->
          <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />
          <!-- Core theme CSS (includes Bootstrap)-->
          <link href="../css/styles.css" rel="stylesheet" />
</head>
<body id="page-top">
<!--contenu du fichier HTML-->
<h1 style="text-align: center; color: black; font-weight: bold; margin-top: 40px;">
  ESPACE ADMINISTRATION
</h1>
<!--Suite du contenu du fichier HTML-->
<?php
/* Code PHP permettant de souhaiter la bienvenue à l’utilisateur connecté et
d’afficher le détail de son profil. */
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
      // Instructions PHP à ajouter pour l'encodage utf8 du jeu de caractères
      if (!$mysqli->set_charset("utf8")) {
              printf("Pb de chargement du jeu de car. utf8 : %s\n", $mysqli->error);
              exit();
      }
      //echo ("Connexion BDD réussie !");
      mysqli_report(MYSQLI_REPORT_OFF);
      if($_SESSION['role']=='G'){
        echo '
          <div style="margin: 20px 0;">
            <a href="admin_accueil.php" class="btn btn-primary" style="margin-right: 10px;">Accueil et mon profil</a>
            <a href="comptes.php" class="btn btn-primary" style="margin-right: 10px;">Comptes</a>
            <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
          </div>
        ';
        $requete = "SELECT * FROM t_profil_pfl WHERE cpt_pseudo='" . $_SESSION['login'] . "';";
        //echo($requete);
        $resultat = $mysqli->query($requete);
        if ($resultat == false) {
          // La requête a échoué
          echo "Error: Problème d'accès à la base \n";
          exit();
        } else{
          //echo"requete réussie";
          $profil = $resultat->fetch_assoc(); // récupère le profil sous forme de tableau associatif
          echo "<div class='container mt-5 text-center p-4 border rounded shadow bg-light'>";

              echo "<h2 class='mb-4 text-success'>Espace gestionnaire</h2>";
              echo "<h4 class='mb-3'>Bienvenue " . htmlspecialchars($profil['pfl_nom']) . " " . htmlspecialchars($profil['pfl_prenom']) . " dans ton espace privé</h4>";
              echo "<h4 class='mb-2'>Votre pseudo est bien : " . htmlspecialchars($profil['cpt_pseudo']) . "</h4>";
              echo "<h4 class='mb-2'>Votre email est bien : " . htmlspecialchars($profil['pfl_email']) . "</h4>";
              echo "<h4 class='mb-2'>La validité de votre profil est : " . htmlspecialchars($profil['pfl_validite']) . "</h4>";
              echo "<h4 class='mb-2'>Votre statut est : " . htmlspecialchars($profil['pfl_statut']) . "</h4>";
              echo "<h4 class='mb-0'>La date de création de votre profil est : " . htmlspecialchars($profil['pfl_date']) . "</h4>";

          echo "</div>";
       }
       $requete2="SELECT COUNT(*) AS Nombredecomptes FROM t_compte_cpt ;";
       //echo($requete2);
       $resultat2 = $mysqli->query($requete2);
        if ($resultat2 == false) {
          // La requête a échoué
          echo "Error: Problème d'accès à la base \n";
          exit();
        }else{
          $ligne = $resultat2->fetch_assoc();
          $nombre_de_comptes = $ligne['Nombredecomptes'];
          echo "<h5>Le nombre de comptes dans la base est : " . $nombre_de_comptes . "</h5>";
        }
        $requete3="SELECT COUNT(*) AS Nombredeprofils FROM t_profil_pfl ;";
        //echo($requete3);
        $resultat3 = $mysqli->query($requete3);
        if ($resultat3 == false) {
          // La requête a échoué
          echo "Error: Problème d'accès à la base \n";
          exit();
        }else{
          $ligne = $resultat3->fetch_assoc();
          $nombre_de_profils = $ligne['Nombredeprofils'];
          echo "<h5>Le nombre de profils dans la base est : " . $nombre_de_profils . "</h5>";
          //balak attetudh attqadedh le nombre de comptes et de profils à cause la requete 'ni n delete nelhara avant
          //demander à Valérie si on doit bien vérifier ici que le nombre de comptes et de profils est bien le meme 
        }


      }elseif($_SESSION['role']=='R'){
        echo '
          <div style="margin: 20px 0;">
            <a href="admin_accueil.php" class="btn btn-primary" style="margin-right: 10px;">Accueil et mon profil</a>
            <a href="admin_categories.php" class="btn btn-primary" style="margin-right: 10px;">Catégories/informations</a>
            <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
          </div>
        ';
        $requete = "SELECT * FROM t_profil_pfl WHERE cpt_pseudo='" . $_SESSION['login'] . "';";
        //echo($requete);
        $resultat = $mysqli->query($requete);
        if ($resultat == false) {
          // La requête a échoué
          echo "Error: Problème d'accès à la base \n";
          exit();
        } else{
          //echo"requete réussie";
          $profil = $resultat->fetch_assoc(); // récupère le profil sous forme de tableau associatif
          echo "<div class='container mt-5 text-center p-4 border rounded shadow bg-light'>";

              echo "<h2 class='mb-4 text-success'>Espace rédacteur</h2>";
              echo "<h4 class='mb-3'>Bienvenue " . htmlspecialchars($profil['pfl_nom']) . " " . htmlspecialchars($profil['pfl_prenom']) . " dans ton espace privé</h4>";
              echo "<h4 class='mb-2'>Votre pseudo est bien : " . htmlspecialchars($profil['cpt_pseudo']) . "</h4>";
              echo "<h4 class='mb-2'>Votre email est bien : " . htmlspecialchars($profil['pfl_email']) . "</h4>";
              echo "<h4 class='mb-2'>La validité de votre profil est : " . htmlspecialchars($profil['pfl_validite']) . "</h4>";
              echo "<h4 class='mb-2'>Votre statut est : " . htmlspecialchars($profil['pfl_statut']) . "</h4>";
              echo "<h4 class='mb-0'>La date de création de votre profil est : " . htmlspecialchars($profil['pfl_date']) . "</h4>";

          echo "</div>";
       }

      }else{
        echo "<h4 style='text-align: center; color: red;'>Statut non valide</h4>";
      }
      $mysqli->close();
  
?>
<!-- Portfolio-->
<section class="content-section" id="portfolio">
            <div class="container px-4 px-lg-5">
                <div class="content-section-heading text-center">
                    <h3 class="text-secondary mb-0"></h3>
                    <h2 class="mb-5"></h2>
                </div>
                <div class="row gx-0">
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                </div>
                            </div>
                            <img class="img-fluid" src="../assets/img/image1.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="../assets/img/image2.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="../assets/img/image3.jpeg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="../assets/img/aussi.jpg" alt="..." />
                        </a>
                    </div>
                </div>
            </div>
        </section>
<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="../js/scripts.js"></script>
</body>
</html>

https://obiwan.univ-brest.fr/~e22308194/v2/administration/comptes.php