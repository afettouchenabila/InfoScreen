
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Mon application web</title>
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
    <body id="page-top">
      <a class="menu-toggle rounded" href="#"><i class="fas fa-bars"></i></a>
        <nav id="sidebar-wrapper">
            <ul class="sidebar-nav">
                <li class="sidebar-nav-item"><a href="../index.php">Page d'accueil</a></li>

            </ul>
        </nav>
        <!-- Header-->
        <header class="masthead d-flex align-items-center">
            
        </header>
        <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <!-- Division avec couleur de fond et centrage du contenu -->
        <div class="card text-center" style="width: 30rem; background-color: #f8f9fa; padding: 20px;">
            <div class="card-body">
                <h5 class="card-title">Bonjour, <?php echo htmlspecialchars($_POST['pseudo']); ?> !</h5>
                <p class="card-text">
                    Votre nom est bien : <?php echo htmlspecialchars($_POST['nom']); ?><br>
                    Votre prénom est bien : <?php echo htmlspecialchars($_POST['prenom']); ?><br>
                    Votre mail est bien : <?php echo htmlspecialchars($_POST['mail']); ?><br>
                </p>
            </div>
        </div>
      </div>
        
        <?php
                if ($_POST['nom'] && $_POST['prenom'] && $_POST['mail'] && $_POST['pseudo'] && $_POST['mdp']  && $_POST['mdp2'] && $_POST['code']){
                        $nom = htmlspecialchars(addslashes($_POST['nom']));
                        $prenom = htmlspecialchars(addslashes($_POST['prenom']));
                        $mail = htmlspecialchars(addslashes($_POST['mail']));
                        $pseudo = htmlspecialchars(addslashes($_POST['pseudo']));
                        $mdp1 = htmlspecialchars(addslashes($_POST['mdp']));
                        $mdp2 = htmlspecialchars(addslashes($_POST['mdp2']));
                        $codedonne = htmlspecialchars(addslashes($_POST['code']));
                } else {
                    echo "
                        <div class='container my-3 d-flex justify-content-center'>
                            <div class='alert alert-danger text-center' role='alert' style='width: 50%; padding: 20px;'>
                                <strong>Veuillez remplir tous les champs.</strong>
                                <br>
                                <a href='inscription.php' class='btn btn-primary mt-3'>Veillez refaire</a>
                            </div>
                        </div>
                        ";
                        exit();
                }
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
                //Préparation de la requête à partir des chaînes saisies =>
                //concaténation (avec le point) des différents éléments composant la
                //requête
                $compte="INSERT INTO t_compte_cpt VALUES('" .$pseudo. "',MD5('" .$mdp1. "'));";
                $profil="INSERT INTO t_profil_pfl VALUES ('" . $nom . "','" . $prenom . "','" . $mail . "','D','R',curdate(),'" . $pseudo . "');";
                $code="SELECT cfg_codeinscription FROM t_configuration_cfg; ";
                $doublon="SELECT cpt_pseudo FROM `t_compte_cpt` WHERE cpt_pseudo='" . $pseudo . "';";


                $resultdoublon = $mysqli->query($doublon);
                if ($resultdoublon == false){
                        echo "Error: La requête a echoué \n";
                        echo "Errno: " . $mysqli->errno . "\n";
                        echo "Error: " . $mysqli->error . "\n";
                        exit();
                 }
                    
                if (($resultdoublon->fetch_assoc()) != null){
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond et centrage du contenu -->
                        <div class='alert alert-danger text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Ce pseudo existe déjà.</strong>
                            <br>
                            <a href='inscription.php' class='btn btn-primary mt-3'>Veillez refaire</a>
                        </div>
                    </div>
                    ";
                    exit();
                }
                if (strcmp($mdp1, $mdp2) !=0){
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond et centrage du contenu -->
                        <div class='alert alert-danger text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Les deux mots de passe ne sont pas identiques.</strong>
                            <br>
                            <a href='inscription.php' class='btn btn-primary mt-3'>Veillez refaire</a>
                        </div>
                    </div>
                    ";
                    exit();
                }
                 // Récupérer le code d'inscription depuis la base de données
                 $resultcode = $mysqli->query($code);
                 if ($resultcode == false) {
                 echo "Error: La requête a échoué \n";
                 echo "Errno: " . $mysqli->errno . "\n";
                 echo "Error: " . $mysqli->error . "\n";
                 exit();
                 } else {
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond verte pour succès et centrage du contenu -->
                        <div class='alert alert-success text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Le code d'inscription a bien été récupéré.</strong>
                        </div>
                    </div>
                    ";
                    // Extraire le code d'inscription depuis le résultat de la requête
                    $row = $resultcode->fetch_assoc(); // Récupère la première ligne
                    $code = $row['cfg_codeinscription']; // Récupère la valeur du code
                 }
 
                 // Comparer le code d'inscription avec celui saisi par l'utilisateur
                 if (strcmp($code, $codedonne) != 0) {
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond et centrage du contenu -->
                        <div class='alert alert-danger text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Le code saisi est incorrect.</strong>
                            <br>
                            <a href='inscription.php' class='btn btn-primary mt-3'>Veillez refaire</a>
                        </div>
                    </div>
                    ";
                    exit();
                 }
                $resultcompte = $mysqli->query($compte);

                if ($resultcompte == false){
                        echo "Error: La requête a echoué \n";
                        echo "Errno: " . $mysqli->errno . "\n";
                        echo "Error: " . $mysqli->error . "\n";
                        exit();
                } else {
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond verte pour succès et centrage du contenu -->
                        <div class='alert alert-success text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Insertion réussie.</strong>
                        </div>
                    </div>
                    ";
                }
                $resultprofil = $mysqli->query($profil);

                if ($resultprofil == false){
                        echo "Error: La requête a echoué \n";
                        echo "Errno: " . $mysqli->errno . "\n";
                        echo "Error: " . $mysqli->error . "\n";
                        $supprcompte="DELETE FROM t_compte_cpt WHERE cpt_pseudo = '" . $pseudo . "';";
                        $resultsupprcompte=$mysqli->query($supprcompte);
                        exit();
                } else {
                    echo "
                    <div class='container my-3 d-flex justify-content-center'>
                        <!-- Division avec couleur de fond verte pour succès et centrage du contenu -->
                        <div class='alert alert-success text-center' role='alert' style='width: 50%; padding: 20px;'>
                            <strong>Insertion réussie.</strong>
                        </div>
                    </div>
                    ";
                }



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
                            <img class="img-fluid" src=" ../assets/img/image1.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src=" ../assets/img/image2.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src=" ../assets/img/image3.jpeg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src=" ../assets/img/aussi.jpg" alt="..." />
                        </a>
                    </div>
                </div>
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
        <?php
            $mysqli->close();
        ?>
    </body>
</html>

