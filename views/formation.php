<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Nos Formations - Sabanix</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/templatemo-topic-listing.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <!-- FAVICON -->
    <link rel="icon" href="../images/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="../images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="../images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="../images/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="../images/android-chrome-512x512.png">

    <style>
        del {
            color: red;
            font-weight: 600;
        }
        .price-text {
            font-size: 18px;
        }
        .custom-btn {
            background: #0d6efd;
            color: #fff;
            border-radius: 30px;
            padding: 8px 20px;
            text-decoration: none;
            font-weight: 500;
        }
        .custom-btn:hover {
            background: #084298;
        }

        /* AMELIORATION AFFICHAGE DES IMAGES */

        /* Logo navbar : assez grand pour equilibrer avec le texte "Sabanix" */
        .navbar-brand img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            margin-right: 10px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        /* Logo footer : un peu plus discret */
        footer img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        /* Images des formations : taille coherente, jamais deformees */
        .custom-block-topics-listing img.custom-block-image {
            width: 220px;
            min-width: 220px;
            height: 160px;
            object-fit: contain;
            background: #f7f9fc;
            border-radius: 12px;
            padding: 12px;
            transition: transform 0.3s ease;
        }

        .custom-block-topics-listing:hover img.custom-block-image {
            transform: scale(1.04);
        }

        .custom-block-topics-listing {
            transition: box-shadow 0.3s ease;
        }

        .custom-block-topics-listing:hover {
            box-shadow: 0 14px 34px -10px rgba(11,30,61,0.18) !important;
        }

        @media (max-width: 768px) {
            .custom-block-topics-listing img.custom-block-image {
                width: 100%;
                min-width: 100%;
                height: 200px;
            }
        }
    </style>
</head>

<body class="topics-listing-page" id="top">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            
            <a class="navbar-brand" href="../index.php">
                <i class="">
                          <img src="../images/logo.png" alt="Logo Sabanix" width="100">
                        </i>
                <span>Sabanix</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false"
                aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-lg-5 me-lg-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="formation.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="mes-souscriptions.php">Mes souscriptions</a></li>
                    <li class="nav-item"><a class="nav-link" href="../rdv.php">Rendez-vous</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>

                <a href="../router.php?c=ClientController&a=connexion" class="navbar-icon bi-person d-none d-lg-block"></a>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="site-header d-flex flex-column justify-content-center align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <h1 class="text-white">Découvrez nos formations</h1>
                    <p class="text-white mt-2">Développez vos compétences dans le monde numérique.</p>
                </div>
            </div>
        </div>
    </header>

    <!-- SECTION FORMATIONS -->
    <section class="section-padding" id="formations">
        <div class="container">

            <div class="col-12 text-center mb-4">
                <h2>Nos Formations Certifiantes</h2>

                <!-- Barre de recherche -->
                <form class="d-flex justify-content-center mt-3 mb-4" role="search">
                    <input class="form-control w-75 w-md-50 shadow-sm"
                           type="search"
                           placeholder="Rechercher une formation..."
                           style="border-radius: 30px; padding: 12px;">
                    <button class="btn btn-primary ms-2 px-4"
                            style="border-radius: 30px;">
                        <i class="bi-search"></i>
                    </button>
                </form>

                <span class="text-danger fw-bold">🔥 Promotions limitées — Places réduites ! </span>
            </div>

            <div class="row justify-content-center" id="formations">

                <!-- FORMATION 1 : Développement Web -->
                <div class="col-lg-8 col-12 mb-4">
                    <div class="custom-block custom-block-topics-listing bg-white shadow-lg rounded-4 p-3">
                        <div class="d-flex flex-column flex-md-row">

                            <img src="../images/topics/programmation.png"
                                 class="custom-block-image img-fluid me-md-3 mb-3 mb-md-0" alt="Developpement">

                            <div class="custom-block-topics-listing-info w-100">
                                <div>
                                    <h5 class="fw-bold">Développement Web — Mobile & PC</h5>
                                    <p>Maîtrisez : HTML, CSS, JavaScript + projets modernes.</p>

                                    <!-- Prix -->
                                    <p class="price-text">
                                        💻📱 <strong>Disponible sur : Mobile & Desktop</strong><br>
                                        💰 <del>199 000 FCFA</del> ➝ <strong>149 000 FCFA</strong><br>
                                        🎓 Certificat inclus ✅
                                    </p>

                                    <a href="souscription.php" class="custom-btn mt-2 d-inline-block">Souscrire</a>
                                </div>

                                <span class="badge bg-music rounded-pill ms-md-auto mt-2 align-self-start align-self-md-end">Pro</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORMATION 2 : Initiation Informatique -->
                <div class="col-lg-8 col-12 mb-4">
                    <div class="custom-block custom-block-topics-listing bg-white shadow-lg rounded-4 p-3">
                        <div class="d-flex flex-column flex-md-row">

                            <img src="../images/topics/developpement.png"
                                 class="custom-block-image img-fluid me-md-3 mb-3 mb-md-0" alt="Initiation">

                            <div class="custom-block-topics-listing-info w-100">
                                <div>
                                    <h5 class="fw-bold">Initiation à l'informatique — Mobile & PC</h5>
                                    <p>Bases : Windows, fichiers, Internet, emails, sécurité.</p>

                                    <!-- Prix -->
                                    <p class="price-text">
                                        💻📱 <strong>Disponible sur : Mobile & Desktop</strong><br>
                                        💰 <del>50 000 FCFA</del> ➝ <strong>36 000 FCFA</strong><br>
                                        🎓 Certificat inclus ✅
                                    </p>

                                    <a href="souscription.php" class="custom-btn mt-2 d-inline-block">Souscrire</a>
                                </div>

                                <span class="badge bg-design rounded-pill ms-md-auto mt-2">Débutant</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FORMATION 3 : Pack Office -->
                <div class="col-lg-8 col-12 mb-5">
                    <div class="custom-block custom-block-topics-listing bg-white shadow-lg rounded-4 p-3">
                        <div class="d-flex flex-column flex-md-row">

                            <img src="../images/topics/office.png"
                                 class="custom-block-image img-fluid me-md-3 mb-3 mb-md-0" alt="Pack Office">

                            <div class="custom-block-topics-listing-info w-100">
                                <div>
                                    <h5 class="fw-bold">Pack Office + Initiation (Word, Excel, PowerPoint)</h5>
                                    <p>Devenez productif et polyvalent en entreprise.</p>

                                    <!-- Prix -->
                                    <p class="price-text">
                                        💻📱 <strong>Pack + Initiation</strong><br>
                                        💰 <del>10 000 FCFA</del> ➝ <strong>8 500 FCFA</strong><br>
                                        🎓 Certificat inclus ✅
                                    </p>

                                    <a href="souscription.php" class="custom-btn mt-2 d-inline-block">Souscrire</a>
                                </div>

                                <span class="badge bg-advertising rounded-pill ms-md-auto mt-2">Essentiel</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer section-padding" id="contact">
        <div class="container">
            <div class="row text-center text-md-start">

                <div class="col-lg-3 col-12 mb-4">
                    <a class="navbar-brand mx-auto mx-md-0" href="../index.php">
                        <i class="">
                          <img src="../images/logo.png" alt="Logo Sabanix" width="100">
                        </i>
                        <span>Sabanix</span>
                    </a>
                </div>

                <div class="col-lg-3 col-md-4 col-12">
                    <h6 class="fw-bold">Navigation</h6>
                    <ul class="site-footer-links list-unstyled">
                        <li><a href="../index.php">Accueil</a></li>
                        <li><a href="formation.php">Formations</a></li>
                        <li><a href="../rdv.php">Rendez-vous</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-4 col-12">
                    <h6 class="fw-bold">Contact</h6>
                    <p><a href="tel:+2250713698364">07-13-69-83-64</a></p>
                    <p><a href="mailto:sabanix0.1@gmail.com">sabanix0.1@gmail.com</a></p>
                </div>

                <div class="col-lg-3 col-md-4 col-12">
                    <p class="text-white">Innovant. Efficace. Certifiant.</p>
                    <p class="copyright-text mt-2">Copyright © <?php echo date('Y'); ?> Sabanix. Tous droits réservés.</p>
                </div>

            </div>
        </div>
    </footer>

    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery.sticky.js"></script>
    <script src="../js/custom.js"></script>

</body>
</html>