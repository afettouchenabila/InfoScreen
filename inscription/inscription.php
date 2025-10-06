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
       <?php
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
        ?>
        <!-- Navigation-->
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
        <div class="text-center">
            <h5 class="text-info">Pour que vous fassiez votre inscription, veillez remplir le formulaire ci-dessous :</h5>
            <form action="action.php" method="post">
                <p>Votre nom : <input type="text" name="nom" class="form-control" /></p>
                <p>Votre prénom : <input type="text" name="prenom" class="form-control" /></p>
                <p>Votre adresse mail : <input type="text" name="mail" class="form-control" /></p>
                <p>Votre pseudo : <input type="text" name="pseudo" class="form-control" /></p>
                <p>Votre mot de passe : <input type="text" name="mdp" class="form-control" /></p>
                <p>Confirmation du mot de passe : <input type="text" name="mdp2" class="form-control" /></p>
                <p>Saisir le code donné :  <input type="text" name="code" class="form-control" /></p>
                <p><input type="submit" value="Valider" class="btn btn-primary" /></p>
            </form>
        </div>
     </div>

        
        
        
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

