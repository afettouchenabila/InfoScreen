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
    session_start();
    //destruction de la session
    session_destroy();
    // libération des variables globales associées à la session
    unset($_SESSION);
    //Redirection vers la page de connexion
    header("Location:session.php");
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