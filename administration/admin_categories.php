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
<?php
    echo '
    <div style="margin: 20px 0;">
      <a href="admin_accueil.php" class="btn btn-primary" style="margin-right: 10px;">Accueil et mon profil</a>
      <a href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
    </div>
  ';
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
      $requete = "SELECT ctg_numero,ctg_intitule,ctg_statut,nfr_texte,cpt_pseudo,url_chaine FROM t_categorie_ctg LEFT JOIN t_information_nfr USING(ctg_numero)LEFT JOIN t_r_crl USING (ctg_numero) LEFT JOIN t_url_url USING(url_numero);";
      //echo($requete);
      $resultat = $mysqli->query($requete);
      if ($resultat == false) {
        // La requête a échoué
        echo "Error: Problème d'accès à la base \n";
        exit();
      } else{
        //utiliser un formulaire pour supprimer une catégorie et ses informations associées 
        echo "<fieldset class='p-3 mb-4 border rounded bg-light'>";
                echo "  <legend class='mb-2'>La catégorie à supprimer :</legend>";
                echo "  <form action='categories_action.php' method='post'>";
                echo "    <div class='mb-3'>";
                echo "      <input type='text' class='form-control' name='categoriechoix' placeholder='Numéro de la catégorie'><br>";
                echo "    </div>";
                echo "    <button type='submit' class='btn btn-danger' name='desactive'>Supprimer</button>";
                echo "  </form>";
        echo "</fieldset>";

        //utiliser un formulaire pour ajouter une catégorie
        echo "<fieldset class='p-3 mb-4 border rounded bg-light'>";
                echo "  <legend class='mb-2'>La catégorie à ajouter :</legend>";
                echo "  <form action='categories_action.php' method='post'>";
                echo "    <div class='mb-3'>";
                echo "      <input type='text' class='form-control' name='categorieintitu' placeholder='Intitulé de la catégorie'><br>";
                echo "      <input type='text' class='form-control' name='categoriestat' placeholder='Statut de la catégorie'><br>";
                echo "    </div>";
                echo "    <button type='submit' class='btn btn-primary' name='desactive'>Ajouter</button>";
                echo "  </form>";
        echo "</fieldset>";

        echo "<div class='container mt-4'>";
        echo "<h3 class='text-center mb-4'>Liste complète des catégories avec leur informations associèes :</h3>";
        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered table-striped text-center align-middle'>";
        echo "<thead class='table-dark'>";
        echo "<tr>
            <th>Numéro de la catégorie</th>
            <th>Intitulé de la catégorie</th>
            <th>Son statut</th>
            <th>Information associée</th>
            <th>Auteur</th>
            <th>Les urls</th>
            <th>Actions</th>
          </tr>";
        echo "</thead><tbody>";
        while ($ligne = $resultat->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($ligne['ctg_numero']) . "</td>";
            echo "<td>" . htmlspecialchars($ligne['ctg_intitule']) . "</td>";
            echo "<td>" . htmlspecialchars($ligne['ctg_statut']) . "</td>";
            echo "<td>" . htmlspecialchars($ligne['nfr_texte']) . "</td>";
            echo "<td>" . htmlspecialchars($ligne['cpt_pseudo']) . "</td>";
            echo "<td>" . htmlspecialchars($ligne['url_chaine']) . "</td>";
            echo "<td>";
                echo "<form action='categories_action.php' method='POST'>";
                echo "<input type='hidden' name='categoriesel' value='".$ligne['ctg_numero']."'/>";
                echo "<button type='submit' class='btn btn-danger' 
                    name='desactive'>Supprimer</button>";
                echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
        echo "</div></div>";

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