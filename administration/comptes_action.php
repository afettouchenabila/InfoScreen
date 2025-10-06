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
<!--Suite du contenu du fichier HTML-->
        <!--vérification des informations du formulaire -->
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
            if($_POST['pseudosel']){
                $pseudo_choisi=$_POST['pseudosel'];
            }
            $sql="SELECT * FROM t_profil_pfl WHERE cpt_pseudo='".$pseudo_choisi."';";
            echo("<br>");
            //echo $sql;
            echo("<br>");
            //exécution de la requete pour modifier la validité du profil choisi !
            if (!$resultat =$mysqli->query($sql)){
                //la requete a échoué
                echo "Error: Problème ! \n";
                echo "Query: " .$sql. " \n";
                echo "Errno: " .$mysqli->errno . "\n";
                echo "Error: " . $mysqli->error . "\n";
                exit();
            } else{
                $ligne=$resultat->fetch_assoc();
                //ensuite préparation de la requete de modification de la validité du profil
                if ($ligne['pfl_validite']=='A'){
                    $sql2="UPDATE t_profil_pfl SET pfl_validite='D' WHERE cpt_pseudo='".$pseudo_choisi."';";
                }else{
                    $sql2="UPDATE t_profil_pfl SET pfl_validite='A' WHERE cpt_pseudo='".$pseudo_choisi."';";
                }
                //echo $sql2;
                //exécution de la requete de modification de la validité du profil 
                if (!$resultat2 =$mysqli->query($sql2)){
                    //la requete a échoué
                    echo "Error: Problème ! \n";
                    echo "Query: " .$sql. " \n";
                    echo "Errno: " .$mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                }else{
                    header("Location:comptes.php");
                }

                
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
    