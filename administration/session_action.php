<!-- début du code HTML de la page -->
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
        <style>
            legend {
                color: #9b59b6; /* Mauve - violet clair */
                font-weight: bold;
            }
        </style>

    </head>
    <body id="page-top">
        <?php
        // Ouverture d'une session
        session_start();

        /* Affectation dans des variables du pseudo/mot de passe s'ils existent, 
        affichage d'un message sinon */
        if (!empty($_POST["pseudo"]) && !empty($_POST["mdp"])) {
            $id = htmlspecialchars(addslashes($_POST['pseudo']));
            $motdepasse = htmlspecialchars(addslashes($_POST['mdp']));

            // Connexion à la base MariaDB
            $mysqli = new mysqli('localhost', 'e22308194sql', 'yzz8PBAQ', 'e22308194_db1');

            if ($mysqli->connect_errno) {
                // Affichage d'un message d'erreur
                echo "Error: Problème de connexion à la BDD \n";
                // Arrêt du chargement de la page
                exit();
            }else{
                //echo"connexion réussie à la BDD\n";
            }

            // Instruction à rajouter depuis PHP 8.1
            mysqli_report(MYSQLI_REPORT_OFF);

            // 1) Requête SQL n° 1) incomplète de recherche du compte utilisateur à partir des pseudo / mot de passe saisis
            $sql="SELECT cpt_pseudo,cpt_mot_de_passe,pfl_statut,pfl_validite FROM t_compte_cpt JOIN t_profil_pfl USING (cpt_pseudo)WHERE
            cpt_pseudo='" . $id . "' AND cpt_mot_de_passe=MD5('" . $motdepasse . "') AND pfl_validite='A';";
            //echo($sql);
            
            /* Exécution de la requête pour vérifier si le compte (=pseudo + mdp) existe ! */
            $resultat = $mysqli->query($sql);

            if ($resultat == false) {
                // La requête a échoué
                echo "Error: Problème d'accès à la base \n";
                exit();
            } else {
                // Récupération des résultats de la requête
                $ligne = $resultat->fetch_assoc();

                if ($resultat->num_rows == 1 && $ligne["pfl_validite"] == 'A') {
                    // Si l'utilisateur est trouvé et le profil est validé
                    $_SESSION['login'] = $id;
                    $_SESSION['role'] = $ligne["pfl_statut"]; // Utiliser 'pfl_statut' pour le rôle de l'utilisateur
                    header("Location: admin_accueil.php");
                    exit(); // Toujours ajouter exit() après header() pour arrêter l'exécution du script
                } else {
                    // Aucune ligne retournée ou profil non valide
                    echo '
                        <div class="container mt-5">
                            <div class="alert alert-danger" role="alert">
                                <h4 class="alert-heading">Erreur d\'authentification</h4>
                                <p>Pseudo/mot de passe incorrect(s) ou profil inconnu !</p>
                                <hr>
                                <a href="./session.php" class="btn btn-primary">Cliquez ici pour réafficher le formulaire</a>
                            </div>
                        </div>
                    ';
                }
            }

            // Fermeture de la communication avec la base MariaDB
            $mysqli->close();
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
    </body>
</html>
