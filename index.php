<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    
}
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Sabanix — Développement, matériel informatique & formations</title>
        <meta name="description" content="Sabanix, ESN basée à Bouaké : création de sites web, logiciels sur mesure, vente de matériel informatique et formations certifiantes.">

        <!-- CSS FILES -->        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
                        
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/templatemo-topic-listing.css" rel="stylesheet">  

        <link href="css/style.css" rel="stylesheet">  

        <!-- FAVICON -->
        <link rel="icon" href="images/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
        <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="192x192" href="images/android-chrome-192x192.png">
        <link rel="icon" type="image/png" sizes="512x512" href="images/android-chrome-512x512.png">

        <!-- AMELIORATION AFFICHAGE DES IMAGES -->
        <style>
            /* Toutes les images dans les cartes : comportement de base propre */
            .custom-block img,
            .custom-block-image {
                width: 100%;
                object-fit: cover;
                border-radius: 14px;
                display: block;
                transition: transform 0.35s ease, box-shadow 0.35s ease;
            }

            /* Empeche les images de deborder ou de s'etirer bizarrement */
            .custom-block {
                overflow: hidden;
            }

            /* Photos "vraies" (bureau, femme avec tablette, faq) : hauteur fixe genereuse */
            .custom-block-image.img-fluid,
            .custom-block-overlay .custom-block-image {
                height: 260px;
                object-fit: cover;
            }

            /* Illustrations undraw (fond transparent) : on les laisse "respirer", pas de crop agressif */
            .image-mobile,
            .image-shoping,
            .image-mise-a-jour,
            .image-maintenace-logiciel,
            .image-maintenace-materiel,
            img[src*="undraw"] {
                height: 220px;
                width: 100%;
                object-fit: contain;
                padding: 18px;
                background: #f7f9fc;
                border-radius: 14px;
            }

            /* Image vedette "Materiels informatiques" */
            .image-cervau {
                height: 220px;
                object-fit: cover;
                border-radius: 14px;
                margin-top: 16px;
            }

            /* Leger zoom au survol pour donner vie aux cartes */
            .custom-block:hover img,
            .custom-block:hover .custom-block-image {
                transform: scale(1.04);
            }

            /* Image FAQ : on l'encadre proprement, sans l'etirer trop grand */
            .faq-section img.img-fluid {
                border-radius: 16px;
                width: 100%;
                max-height: 380px;
                object-fit: cover;
                box-shadow: 0 10px 30px -10px rgba(11,30,61,0.15);
            }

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

            @media (max-width: 768px) {
                .custom-block-image.img-fluid,
                .custom-block-overlay .custom-block-image,
                .image-mobile,
                .image-shoping,
                .image-mise-a-jour,
                .image-maintenace-logiciel,
                .image-maintenace-materiel,
                img[src*="undraw"] {
                    height: 200px;
                }
            }
        </style>

<!--

TemplateMo 590 topic listing

https://templatemo.com/tm-590-topic-listing

-->
    </head>
    
    <body id="top">

        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <i class="">
                          <img src="images/logo.png" alt="Logo Sabanix" width="100">
                        </i>

                        <span>Sabanix</span>
                    </a>

                    <div class="d-lg-none ms-auto me-4">
                        <a href="router.php?c=ClientController&a=connexion" class="navbar-icon bi-person"></a>
                    </div>
    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
    
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-lg-5 me-lg-auto">
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_1">Accueil</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_2">Services</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link" href="views/formation.php">Formations</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_3">Comment ça marche ?</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_4">FAQs</a>
                            </li>
    
                            <li class="nav-item">
                                <a class="nav-link click-scroll" href="#section_5">Contact</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="rdv.php">Rendez-vous</a>
                            </li>
                        </ul>

                        <div class="dropdown">
                            <a class="navbar-icon bi-person dropdown-toggle" href="#" id="navbarAccountMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false"></a>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarAccountMenu">
                                <?php if (!empty($_SESSION['user'])): ?>
                                    <li><span class="dropdown-item-text fw-bold">Bonjour, <?php echo htmlspecialchars($_SESSION['user']['nom'], ENT_QUOTES, 'UTF-8'); ?></span></li>
                                    <li><a class="dropdown-item" href="views/mes-souscriptions.php">Mes souscriptions</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="router.php?c=ClientController&a=deconnexion">Déconnexion</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="router.php?c=ClientController&a=inscription">Créer un compte</a></li>
                                    <li><a class="dropdown-item" href="router.php?c=ClientController&a=connexion">Connexion</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        </div>
                </div>
            </nav>

            <?php if (!empty($_SESSION['success_message'])): ?>
                <div class="container mt-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            

            <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-8 col-12 mx-auto text-center">
                            <h1 class="text-white text-center"></h1>

                            <h6 class="text-center">Entreprise de services numériques (ESN) spécialisée en développement d’applications et solutions informatiques.</h6>
                              <h6 class="text-center">Entreprise de services numériques (ESN) spécialisée en développement d’applications et solutions informatiques.</h6>
                              <h6 class="text-center">Entreprise de services numériques (ESN) spécialisée en développement d’applications et solutions informatiques.</h6>
                            <div class="mt-4 d-flex flex-wrap justify-content-center gap-3">
                                <a href="views/formation.php" class="btn custom-btn">Nos formations</a>
                                <a href="rdv.php" class="btn custom-btn custom-border-btn">Prendre rendez-vous</a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            <section class="featured-section">
                <div class="container">
                    <div class="row justify-content-center">

                        <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                            <div class="custom-block bg-white shadow-lg">
                                <a href="views/contact.php">
                                    <div class="d-flex">
                                        <div>
                                            <h5 class="mb-2">Materiels informatiques</h5>

                                            <p class="mb-0">Pour vos besoins en ordinateurs, téléphones et périphériques, découvrez notre espace de vente entièrement équipé pour vous satisfaire. </p>
                                        </div>

                                        <span class="badge bg-design rounded-pill ms-auto">14</span>
                                    </div>

                                    <img src="images/topics/cervau2.jpg" class="image-cervau" alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-12">
                            <div class="custom-block custom-block-overlay">
                                <div class="d-flex flex-column h-100">
                                    <img src="images/businesswoman-using-tablet-analysis.jpg" class="custom-block-image img-fluid" alt="">

                                    <div class="custom-block-overlay-text d-flex">
                                        <div>
                                            <h5 class="text-white mb-2">Qui sommes-nous ?</h5>

                                            <p class="text-white">Nous sommes une entreprise innovante spécialisée dans le développement d’applications web et mobiles, la création de solutions informatiques sur mesure, et la vente de matériel informatique. Notre objectif est de vous fournir des services numériques complets et fiables, adaptés à vos besoins professionnels et personnels.</p>
                                        </div>

                                        <span class="badge bg-finance rounded-pill ms-auto">25</span>
                                    </div>

                                    <div class="social-share d-flex">
                                        <p class="text-white me-4">Suivez-nous </p>

                                        <ul class="social-icon">
                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                            </li>

                                            <li class="social-icon-item">
                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="section-overlay"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            <section class="explore-section section-padding" id="section_2">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="mb-4">Nos services</h2>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="row">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="design-tab" data-bs-toggle="tab" data-bs-target="#design-tab-pane" type="button" role="tab" aria-controls="design-tab-pane" aria-selected="true">creation de site</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="marketing-tab" data-bs-toggle="tab" data-bs-target="#marketing-tab-pane" type="button" role="tab" aria-controls="marketing-tab-pane" aria-selected="false">conception de logiciel</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance-tab-pane" type="button" role="tab" aria-controls="finance-tab-pane" aria-selected="false">Vente de Materiels informatiques</button>
                            </li>

                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="music-tab" data-bs-toggle="tab" data-bs-target="#music-tab-pane" type="button" role="tab" aria-controls="music-tab-pane" aria-selected="false">Mise à jour et corrections</button>
                            </li>

                             <li class="nav-item" role="presentation">
                                <button class="nav-link" id="education-tab" data-bs-toggle="tab" data-bs-target="#education-tab-pane" type="button" role="tab" aria-controls="education-tab-pane" aria-selected="false">Maintenance</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="formation-tab" data-bs-toggle="tab" data-bs-target="#formation-tab-pane" type="button" role="tab" aria-controls="formation-tab-pane" aria-selected="false">Formation</button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="container">
                    <div class="row">

                        <div class="col-12">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="design-tab-pane" role="tabpanel" aria-labelledby="design-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                               
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">web</h5>

                                                            <p class="mb-0">Creation de site en ligne </p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">14</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Remote_design_team_re_urdx.png" class="custom-block-image img-fluid" alt="">
                                                
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                               
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2"> Mobile</h5>

                                                                <p class="mb-0">Creation d'application mobile</p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">75</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Redesign_feedback_re_jvm0.png" class="image-mobile" alt="">
                                               
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                              
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Desktop</h5>

                                                                <p class="mb-0">Création d'applications pour ordinateurs</p>
                                                        </div>

                                                        <span class="badge bg-design rounded-pill ms-auto">100</span>
                                                    </div>

                                                    <img src="images/topics/colleagues-working-cozy-office-medium-shot.png" class="custom-block-image img-fluid" alt="">
                                              
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="marketing-tab-pane" role="tabpanel" aria-labelledby="marketing-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                                <div class="custom-block bg-white shadow-lg">
                                                  
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">Logiciels applicatifs</h5>

                                                                <p class="mb-0">Logiciels conçus pour réaliser des tâches spécifiques pour l’utilisateur.</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">30</span>
                                                        </div>

                                                        <img src="images/topics/undraw_online_ad_re_ol62.png" class="custom-block-image img-fluid" alt="">
                                                    
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                                <div class="custom-block bg-white shadow-lg">
                                                    
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">Logiciels de gestion</h5>

                                                                <p class="mb-0">« Logiciels permettant d’organiser, contrôler et automatiser les activités et ressources d’une entreprise. »</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">65</span>
                                                        </div>

                                                        <img src="images/topics/undraw_Group_video_re_btu7.png" class="custom-block-image img-fluid" alt="">
                                                    
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 col-12">
                                                <div class="custom-block bg-white shadow-lg">
                                                   
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">Logiciels de développement</h5>

                                                                <p class="mb-0">« Logiciels permettant de concevoir, développer et mettre en œuvre des programmes informatiques, des applications et des sites web. »</p>
                                                            </div>

                                                            <span class="badge bg-advertising rounded-pill ms-auto">50</span>
                                                        </div>

                                                        <img src="images/topics/undraw_viral_tweet_gndb.png" class="custom-block-image img-fluid" alt="">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                  </div>

                                <div class="tab-pane fade" id="finance-tab-pane" role="tabpanel" aria-labelledby="finance-tab" tabindex="0">   <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                              
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Vente de Materiels</h5>

                                                            <p class="mb-0">Nous vendons du matériel informatique, comprenant les ordinateurs, portables et périphériques nécessaires au traitement et à la gestion des données.</p>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">30</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Finance_re_gnv2.png" class="image-shoping" alt="">
                                              
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block custom-block-overlay">
                                                <div class="d-flex flex-column h-100">
                                                    <img src="images/businesswoman-using-tablet-analysis.jpg" class="custom-block-image img-fluid" alt="Vente de matériel informatique">

                                                    <div class="custom-block-overlay-text d-flex">
                                                        <div>
                                                            <h5 class="text-white mb-2">Sabanix</h5>

                                                            <p class="text-white">Nous vendons aussi des composants de matériel informatique tels que téléphones, ordinateurs et autres.</p>
                                                            <a href="rdv.php" class="btn custom-btn mt-2 mt-lg-3">Voir plus</a>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">25</span>
                                                    </div>

                                                    <div class="social-share d-flex">
                                                        <p class="text-white me-4">Nos sites</p>

                                                        <ul class="social-icon">
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-pinterest"></a>
                                                            </li>
                                                        </ul>

                                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                                    </div>

                                                    <div class="section-overlay"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="formation-tab-pane" role="tabpanel" aria-labelledby="formation-tab" tabindex="0">   <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                              
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Formation</h5>

                                                            <p class="mb-0">Nous proposons des formations complètes et accessibles à tous, conçues pour vous donner les compétences essentielles dans le monde de l’informatique. Que vous soyez débutant ou que vous souhaitiez renforcer vos connaissances, nos programmes vous accompagnent pas à pas vers la maîtrise des outils numériques modernes.</p>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">30</span>
                                                    </div>

                                                    <img src="images/topics/formation.png" class="image-shoping" alt="">
                                              
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block custom-block-overlay">
                                                <div class="d-flex flex-column h-100">
                                                    <img src="images/rear-view-young-college-student.jpg" class="custom-block-image img-fluid" alt="Formation informatique">

                                                    <div class="custom-block-overlay-text d-flex">
                                                        <div>
                                                            <h5 class="text-white mb-2">Sabanix</h5>

                                                            <p class="text-white">Cliquez sur voir plus pour découvrir toutes nos formations</p>

                                                            <a href="views/formation.php" class="btn custom-btn mt-2 mt-lg-3">Voir plus</a>
                                                        </div>

                                                        <span class="badge bg-finance rounded-pill ms-auto">25</span>
                                                    </div>

                                                    <div class="social-share d-flex">
                                                        <p class="text-white me-4">Nos sites</p>

                                                        <ul class="social-icon">
                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-twitter"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-facebook"></a>
                                                            </li>

                                                            <li class="social-icon-item">
                                                                <a href="#" class="social-icon-link bi-pinterest"></a>
                                                            </li>
                                                        </ul>

                                                        <a href="#" class="custom-icon bi-bookmark ms-auto"></a>
                                                    </div>

                                                    <div class="section-overlay"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="music-tab-pane" role="tabpanel" aria-labelledby="music-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Mise à jour et corrections</h5>

                                                            <p class="mb-0">Actions visant à améliorer un logiciel en corrigeant ses erreurs et en ajoutant de nouvelles fonctionnalités.</p>
                                                        </div>

                                                        <span class="badge bg-music rounded-pill ms-auto">45</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Compose_music_re_wpiw.png" class="image-mise-a-jour" alt="">
                                              
                                            </div>
                                        </div>

                                       
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="education-tab-pane" role="tabpanel" aria-labelledby="education-tab" tabindex="0">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-12 mb-4 mb-lg-3">
                                            <div class="custom-block bg-white shadow-lg">
                                                
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Maintenance Logiciels</h5>

                                                            <p class="mb-0">La maintenance logicielle est l’ensemble des actions permettant de corriger, améliorer et mettre à jour un logiciel afin qu’il reste fonctionnel, performant et adapté aux besoins.</p>
                                                        </div>

                                                        <span class="badge bg-education rounded-pill ms-auto">80</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Graduation_re_gthn.png" class="image-maintenace-logiciel" alt="">
                                               
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6 col-12">
                                            <div class="custom-block bg-white shadow-lg">
                                               
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">Maintenance Matériels</h5>

                                                            <p class="mb-0">La maintenance matérielle est l’ensemble des actions qui permettent d’entretenir, réparer et mettre à jour les équipements informatiques afin qu’ils restent fonctionnels, fiables et performants.</p>
                                                        </div>

                                                        <span class="badge bg-education rounded-pill ms-auto">75</span>
                                                    </div>

                                                    <img src="images/topics/undraw_Educator_re_ju47.png" class="image-maintenace-materiel" alt="">
                                             
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>

                <div class="container text-center mt-5">
                    <a href="views/contact.php" class="btn custom-btn">Intéressé ? Contactez-nous</a>
                </div>
            </section>
            
<section class="timeline-section section-padding" id="section_3">
    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">

            <div class="col-12 text-center">
                <h2 class="text-white mb-4">Comment ça marche ?</h2>
            </div>

            <div class="col-lg-10 col-12 mx-auto">
                <div class="timeline-container">
                    <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                        <div class="list-progress">
                            <div class="inner"></div>
                        </div>

                        <li>
                            <h4 class="text-white mb-3">Découvrez nos services</h4>

                            <p class="text-white">Parcourez notre catalogue d'appareils informatiques (ordinateurs, accessoires) et nos services de développement d'applications web, mobile, desktop et logiciels sur mesure. Trouvez la solution technologique adaptée à vos besoins.</p>

                            <div class="icon-holder">
                              <i class="bi-laptop"></i>
                            </div>
                        </li>
                        
                        <li>
                            <h4 class="text-white mb-3">Faites votre choix et contactez-nous</h4>

                            <p class="text-white">Sélectionnez les produits ou services qui vous intéressent et laissez-nous un message via notre formulaire de contact. Décrivez votre projet ou vos besoins en matériel informatique pour que nous puissions mieux vous accompagner.</p>

                            <div class="icon-holder">
                              <i class="bi-chat-dots"></i>
                            </div>
                        </li>

                        <li>
                            <h4 class="text-white mb-3">Nous vous appelons pour finaliser</h4>

                            <p class="text-white">Notre équipe d'experts vous contactera rapidement pour discuter de votre projet de développement ou de vos besoins en équipement informatique, établir un devis détaillé et fixer un rendez-vous. Nous vous accompagnons de A à Z.</p>

                            <div class="icon-holder">
                              <i class="bi-telephone"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-12 text-center mt-5">
                <p class="text-white">
                    Prêt à démarrer votre projet ?
                    <a href="views/contact.php" class="btn custom-btn custom-border-btn ms-3">Contactez-nous</a>
                </p>
            </div>
        </div>
    </div>
</section>

            <section class="faq-section section-padding" id="section_4">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 col-12">
                <h2 class="mb-4">Foire Aux Questions</h2>
            </div>

            <div class="clearfix"></div>

            <div class="col-lg-5 col-12">
                <img src="images/faq_graphic.jpg" class="img-fluid" alt="FAQs">
            </div>

            <div class="col-lg-6 col-12 m-auto">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Où vous trouvez-vous ?
                            </button>
                        </h2>

                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Nous sommes basés à <strong>Bouaké</strong> et servons toute la région. Vous pouvez visiter notre showroom pour découvrir nos appareils informatiques ou nous contacter pour discuter de votre projet de développement.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Comment commander ou demander un devis ?
                        </button>
                        </h2>

                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Utilisez notre <strong>formulaire de contact</strong>  pour nous décrire vos besoins en matériel informatique ou votre projet de développement. Vous pouvez également nous appeler directement. Nous vous répondrons rapidement avec un devis détaillé.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Quels types d'applications développez-vous ?
                        </button>
                        </h2>

                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Nous créons des <strong>applications web, mobiles (iOS & Android), desktop et des logiciels sur mesure</strong>. Que ce soit pour la gestion d'entreprise, le e-commerce, ou tout autre besoin spécifique, nous développons des solutions adaptées à votre activité.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Offrez-vous un service après-vente ?
                        </button>
                        </h2>

                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Oui ! Nous assurons la <strong>maintenance, le support technique et les mises à jour</strong> pour tous nos produits et applications. Nous offrons également des garanties sur nos appareils informatiques et un support continu pour vos projets de développement.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            Quel est le délai de livraison ?
                        </button>
                        </h2>

                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Pour les <strong>appareils informatiques</strong>, la livraison dépend de la disponibilité en stock. Pour les <strong>projets de développement</strong>, le délai varie selon la complexité du projet. Nous vous fournirons un calendrier précis après analyse de vos besoins.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


            <section class="contact-section section-padding section-bg" id="section_5">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-12 col-12 text-center">
                            <h2 class="mb-5">Adresse</h2>
                        </div>

                        <!-- <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                            <iframe class="google-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2595.065641062665!2d-122.4230416990949!3d37.80335401520422!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858127459fabad%3A0x808ba520e5e9edb7!2sFrancisco%20Park!5e1!3m2!1sen!2sth!4v1684340239744!5m2!1sen!2sth" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div> -->

                        <div class="col-lg-3 col-md-6 col-12 mb-3 mb-md-0 ms-auto">
                            <h4 class="mb-3">Bureau central </h4>

                            <p>Bouaké, Côte d'Ivoire</p>

                            <hr>

                            <p class="d-flex align-items-center mb-1">
                                <span class="me-2">Numero</span>

                                <a href="tel:+2250713698364" class="site-footer-link">
                                    07-13-69-83-64  
                                </a>
                            </p>

                            <p class="d-flex align-items-center">
                                <span class="me-2">Email</span>

                                <a href="mailto:sabanix0.1@gmail.com" class="site-footer-link">
                                    sabanix0.1@gmail.com
                                </a>
                            </p>
                        </div>

                    </div>
                </div>
            </section>
        </main>

<footer class="site-footer section-padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-12 mb-4 pb-2">
                        <a class="navbar-brand mb-2" href="index.php">
                            <i class="">
                          <img src="images/logo.png" alt="Logo Sabanix" width="100">
                        </i>
                            <span>Sabanix</span>
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <h6 class="site-footer-title mb-3">Navigation</h6>

                        <ul class="site-footer-links">
                            <li class="site-footer-link-item">
                                <a href="index.php" class="site-footer-link">Accueil</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="index.php#section_3" class="site-footer-link">Comment ça marche</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="views/formation.php" class="site-footer-link">Formations</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="rdv.php" class="site-footer-link">Rendez-vous</a>
                            </li>

                            <li class="site-footer-link-item">
                                <a href="index.php#section_5" class="site-footer-link">Contact</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                        <h6 class="site-footer-title mb-3">Information</h6>

                        <p class="text-white d-flex mb-1">
                            <a href="tel:+2250713698364" class="site-footer-link">
                                07-13-69-83-64
                            </a>
                        </p>

                        <p class="text-white d-flex">
                            <a href="mailto:sabanix0.1@gmail.com" class="site-footer-link">
                                sabanix0.1@gmail.com
                            </a>
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                        <p>Innovant. Efficace. Puissant.</p>

                        <p class="copyright-text mt-3">Copyright © <?php echo date('Y'); ?> Sabanix. Tous droits réservés.</p>
                    </div>

                </div>
            </div>
        </footer>


        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/custom.js"></script>

    </body>
</html>