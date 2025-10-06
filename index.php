<!-- Afettouche Nabila / 24/03/2025 / Boulangerie Paul / une application d'affichage Infoscreen qui affiche des informations sur la boulangerie -->
<!DOCTYPE html>
<html lang="en">
    <head>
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
        <link href="css/styles.css" rel="stylesheet" />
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
                <li class="sidebar-brand"><a href="#page-top">Paul</a></li>
                <li class="sidebar-nav-item"><a href="#page-top">Page d'accueil</a></li>
                <li class="sidebar-nav-item"><a href="#about">Nos actualités</a></li>
                <li class="sidebar-nav-item"><a href="#services">Nos services</a></li>
                <li class="sidebar-nav-item"><a href="#portfolio">Quelques images</a></li>
                <li class="sidebar-nav-item"><a href="inscription/inscription.php">Page inscription</a></li>
                <li class="sidebar-nav-item"><a href="affichage3/affichagecategorie.php?indice=0">Affichage des catégories</a></li>
                <li class="sidebar-nav-item"><a href="administration/session.php">Connexion</a></li>
            </ul>
        </nav>
        <header class="masthead d-flex align-items-center justify-content-center" style="height: 100vh;">
            <h1 class="display-1 text-center font-weight-bold" style="color: white;">
                <?php
                    $mysqli = new mysqli('localhost','e22308194sql','yzz8PBAQ','e22308194_db1');
                    $requete2="SELECT cfg_theme FROM t_configuration_cfg;";
                    if($result3=$mysqli->query($requete2)){
                        while($row = $result3->fetch_assoc()){
                            printf("%s \n", $row["cfg_theme"]);
                        }
                        $result3->free();
                    }
                ?>
            </h1>
        </header>

        <!-- About-->
        <section class="content-section bg-light" id="about">
            <div class="container px-4 px-lg-5 text-center">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-10">
                    <div class="container">
                        <h2>Nos Actualités</h2>
                        <p>Le nombre d'actualités actuelles en ligne  est :
                            <?php
                            
                                    
                                    $mysqli = new mysqli('localhost','e22308194sql','yzz8PBAQ','e22308194_db1');
                                    $requete1="SELECT COUNT(*) AS Nombre_Actualites_Actives FROM t_actualite_ctl WHERE ctl_etat='L';";
                                    if($result2=$mysqli->query($requete1)){
                                     while($row = $result2->fetch_assoc()){
                                        printf("%s \n",$row["Nombre_Actualites_Actives"]);
                                     }
                                     $result2->free();
                                }
                                   
                                   
                            ?>            

                        </p>
                        <?php
                            $requete="SELECT * FROM t_actualite_ctl Where ctl_etat='L' ORDER BY ctl_numero DESC LIMIT 10;";
                            //echo ($requete);
                            $result1 = $mysqli->query($requete);
                            if ($result1 == false) //Erreur lors de l’exécution de la requête
                            { // La requête a echoué
                                echo "Error: La requête a echoué \n";
                                echo "Errno: " . $mysqli->errno . "\n";
                                echo "Error: " . $mysqli->error . "\n";
                                exit();
                            } else //La requête s’est bien exécutée (<=> couleur verte dans phpmyadmin)
                            {   if ($result1->num_rows == 0) {
                                        echo "Aucune actualité n'est en ligne pour l'instant !\n";
                                    } else {
                                    echo "<br />";
                                    echo "<table class='table table-hover'>
                                    <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Texte</th>
                                        <th>Auteur</th>
                                        <th>Date de publication</th>
                                    </tr>
                            
                                    </thead>
                                        <tbody>";
                                        
                                                while ($actu = $result1->fetch_assoc())
                                                {echo "<tr> ";
                                                echo ("<td>".$actu['ctl_titre'] . '</td><td>' . $actu['ctl_texte'] . ' </td><td>');
                                                echo ($actu['cpt_pseudo'] . '</td><td>' . $actu['ctl_date']."</td>");
                                                echo "</tr>";
                                                }
                                            
                                    echo "</tbody>
                                    </table>";
                                            }
                            }
                        ?>
                </div>
                    
                        
                       
                
                </div>
            </div>
        </section>
        <!-- Services-->
        <section class="content-section bg-primary text-white text-center" id="services">
           
            <div class="container px-4 px-lg-5">
                <div class="content-section-heading">
                    <h3 class="text-secondary mb-0">Services</h3>
                    <h2 class="mb-5">Quels sont nos offres ?</h2>
                </div>
            <?php
             //echo("Test du serveur PHP");
                
            ?>

                <div class="row gx-4 gx-lg-5">
                    <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                    <img class="img-fluid" src="assets/img/vinnoiserie.webp" alt="..." />
                        <h4><strong>Petit_déjeuner</strong></h4>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-5 mb-lg-0">
                        <img class="img-fluid" src="assets/img/salés.webp" alt="..." />
                        <h4><strong>Cocktails et Apéritifs</strong></h4>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-5 mb-md-0">
                        <img class="img-fluid" src="assets/img/fraisier.webp" alt="..." />
                        <h4><strong>Patisserie</strong></h4>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <img class="img-fluid" src="assets/img/latecaramel.webp" alt="..." />
                        <h4><strong>Boissons</strong></h4>
                    </div>
                </div>
                
            </div>
        </section>
        <!-- Callout-->
        <section class="callout">
            <?php
            /*
                //...
                echo ("Connexion BDD réussie !");
                //On insère une ligne dans la table gérant les comptes des utilisateurs
                $requete4="INSERT INTO t_compte_cpt VALUES ('tuxx',MD5('tux1235'));";
                echo ($requete4);
                $result5 = $mysqli->query($requete4); //Exécution de la requête
                if ($result5 == false) //Erreur d’exécution de la requête
                { // La requête a echoué
                echo "Error: La requête a echoué \n";
                echo "Errno: " . $mysqli->errno . "\n";
                echo "Error: " . $mysqli->error . "\n";
                exit();
                }
                else //Exécution de la requête réussie
                {
                echo "<br />";
                echo "Insertion réussie" . "\n";
                echo "<br />";
                }
                //Ferme la connexion avec la base MariaDB
                $mysqli->close();
            */
            ?>
            
            <div class="container px-4 px-lg-5 text-center">
                <h2 class="mx-auto mb-5">
                    
                    <em></em>
                </h2>
                
            </div>
        </section>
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
                            <img class="img-fluid" src="assets/img/image1.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/image2.png" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/image3.jpeg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="#!">
                            <div class="caption">
                                <div class="caption-content">
                                    
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/aussi.jpg" alt="..." />
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="footer text-center">
            <?php
                                    
                $mysqli = new mysqli('localhost','e22308194sql','yzz8PBAQ','e22308194_db1');
                $requete3="SELECT cfg_datecreation , cfg_nomdeveloppeur FROM t_configuration_cfg ;";
                if($result4=$mysqli->query($requete3)){
                    while($row = $result4->fetch_assoc()){
                        printf("%s (%s) \n",$row["cfg_datecreation"],$row["cfg_nomdeveloppeur"]);
                    }
                    $result4->free();
                }
                            
                           
            ?>

        </footer>
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <?php
            $mysqli->close();
        ?>
    </body>
</html>
