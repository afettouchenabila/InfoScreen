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
            if($_POST['categoriesel']){
                $categorie_choisie=$_POST['categoriesel'];
            }else if ($_POST['categoriechoix']) {
                $categorie_choisie=$_POST['categoriechoix'];
            }
            $sql= "SELECT * FROM t_categorie_ctg WHERE ctg_numero='" . $categorie_choisie . "';";
            echo("<br>");
            //echo $sql;
            echo("<br>");
            //exécution de la requete pour supprimer la catégorie choisie  !
            if (!$resultat =$mysqli->query($sql)){
                //la requete a échoué
                echo "Error: Problème ! \n";
                echo "Query: " .$sql. " \n";
                echo "Errno: " .$mysqli->errno . "\n";
                echo "Error: " . $mysqli->error . "\n";
                exit();
            } else{
                $ligne=$resultat->fetch_assoc();
                //préparation de la requete pour supprimer l'association
                $sql2="DELETE FROM t_r_crl WHERE ctg_numero='" . $categorie_choisie . "';";
                if (!$resultat2 =$mysqli->query($sql2)){
                    //la requete a échoué
                    echo "Error: Problème ! \n";
                    echo "Query: " .$sql2. " \n";
                    echo "Errno: " .$mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                }
                //ensuite préparation de la requete pour la supression des informations de la catégorie choisie 
                $sql3 = "DELETE FROM t_information_nfr WHERE ctg_numero='" . $categorie_choisie . "';";
                if (!$resultat3 =$mysqli->query($sql3)){
                    //la requete a échoué
                    echo "Error: Problème ! \n";
                    echo "Query: " .$sql3. " \n";
                    echo "Errno: " .$mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                }
                //maintenant suppression de la catégorie elle-meme
                $sql4 = "DELETE FROM t_categorie_ctg WHERE ctg_numero='" . $categorie_choisie . "';";
                if (!$resultat4 =$mysqli->query($sql4)){
                    //la requete a échoué
                    echo "Error: Problème ! \n";
                    echo "Query: " .$sql4. " \n";
                    echo "Errno: " .$mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                }else{
                    header("Location:admin_categories.php");
                }


            }
            //maintenant on va faire le code pour ajouter une catégorie 
            //Au tout début je vais vérifier que le champ de saisi de l'intitulé de la catégorie est bien remplie 
            if (empty($_POST['categorieintitu'] ) || empty($_POST['categoriestat'])  ) {
                echo "Veuillez remplir  les champs de saisie s'il vous plait <br>";
                echo "<a href='admin_categories.php'>Retour</a>";
                exit();
            }else{
                //récupuration des données du formulaire 
                $intitule = htmlspecialchars(addslashes($_POST['categorieintitu']));
                $statut= htmlspecialchars(addslashes($_POST['categoriestat']));
                //maintenant on va insérer la nouvelle catégorie dans la table t_categorie_ctg
                $sql5 = "INSERT INTO t_categorie_ctg (ctg_numero ,ctg_intitule, ctg_statut, ctg_date)
                        VALUES (NULL,'$intitule','$statut', curdate())";
                $resultat5 = $mysqli->query($sql5); // Exécution de la requête
                if ($resultat5 == false) {  // Erreur d’exécution de la requête
                    echo "Error: La requête a échoué  \n";
                    echo "Errno: " . $mysqli->errno . "\n";
                    echo "Error: " . $mysqli->error . "\n";
                    exit();
                } else {  // Exécution de la requête réussie
            
                    
                            echo "La catégorie a été ajoutée avec succès !";
                            // Rediriger vers la page de gestion des catégories
                            header("Location: admin_categories.php");
                            exit();
                        }
            }
            $mysqli->close();
        ?>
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