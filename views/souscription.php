<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Paiement en Espèces - Sabanix</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/templatemo-topic-listing.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <style>
        .custom-card {
            border-radius: 20px;
            padding: 1.5rem;
            background: white;
            box-shadow: 0 0 15px rgba(0,0,0,0.12);
            margin-bottom: 1rem;
        }

        .card-presentiel {
            border: 2px solid #198754;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 10px;
            background: #f8fff9;
        }

        .card-online {
            border: 2px solid #0d6efd;
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 10px;
            background: #f0f5ff;
        }

        .badge-rec {
            display: inline-block;
            background: #198754;
            color: white;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .badge-online {
            display: inline-block;
            background: #0d6efd;
            color: white;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .card-title-custom {
            font-size: 15px;
            font-weight: 500;
            color: #212529;
            margin-bottom: 5px;
        }

        .card-desc {
            font-size: 13px;
            color: #6c757d;
            line-height: 1.55;
            margin: 0;
        }

        .step-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 10px;
        }

        .step-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 500;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .step-text {
            font-size: 13px;
            color: #495057;
            line-height: 1.5;
            margin: 0;
        }

        .btn-confirmer {
            display: block;
            width: 100%;
            padding: 12px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 1rem;
            text-align: center;
            text-decoration: none;
        }

        .btn-confirmer:hover {
            background: #146c43;
            color: white;
        }

        .alerte-success {
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-top: 10px;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .alerte-info {
            background: #cfe2ff;
            color: #084298;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-top: 8px;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .form-label-custom {
            display: block;
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 4px;
            font-weight: 500;
        }
    </style>
</head>

<body class="topics-listing-page" id="top">

    <!-- HEADER -->
    <header class="site-header d-flex flex-column justify-content-center align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="text-white">Paiement en espèces</h1>
                    <p class="text-white mt-2">Complétez votre souscription en quelques étapes simples</p>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-12">

                    <!-- BLOC CHOIX DE FORMATION -->
                    <div class="custom-card text-center">
                        <i class="bi-mortarboard-fill text-primary" style="font-size: 36px;"></i>
                        <p class="fs-5 fw-500 mt-2 mb-3">Quelle formation vous correspond ?</p>

                        <div class="card-presentiel text-start">
                            <span class="badge-rec"><i class="bi-star-fill me-1"></i> Recommandé</span>
                            <p class="card-title-custom">Formation présentielle</p>
                            <p class="card-desc">
                                Pour une vraie maîtrise, rien ne vaut le présentiel. Suivi personnalisé,
                                exercices pratiques en direct, accès immédiat au formateur.
                                <strong>C'est le format idéal pour progresser rapidement.</strong>
                            </p>
                        </div>

                        <div class="card-online text-start">
                            <span class="badge-online"><i class="bi-wifi me-1"></i> Disponible</span>
                            <p class="card-title-custom">Formation en ligne</p>
                            <p class="card-desc">
                                Accessible depuis n'importe où, à votre rythme. Idéal si vous êtes hors
                                de la ville ou avec un emploi du temps chargé. Contenu identique avec
                                support par messagerie.
                            </p>
                        </div>
                    </div>

                    <!-- FORMULAIRE -->
                    <div class="custom-card">
                        <p class="fs-6 fw-bold mb-3">Vos informations</p>

                        <form action="" method="POST">

                            <div class="mb-3">
                                <label class="form-label-custom">Nom complet</label>
                                <input type="text" name="nom" class="form-control" placeholder="Ex : Koné Mamadou" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Numéro de téléphone</label>
                                <input type="tel" name="telephone" class="form-control" placeholder="Ex : +225 07 00 00 00 00" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Formation choisie</label>
                                <select name="formation" class="form-select" required>
                                    <option value="">-- Sélectionner une formation --</option>
                                    <option value="dev-web">Développement web</option>
                                    <option value="compta">Comptabilité informatisée</option>
                                    <option value="bureautique">Bureautique &amp; Outils Office</option>
                                    <option value="reseaux">Réseaux &amp; Sécurité</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Mode de formation</label>
                                <select name="mode" class="form-select" required>
                                    <option value="presentiel">Présentielle (recommandée)</option>
                                    <option value="ligne">En ligne</option>
                                </select>
                            </div>

                            <hr class="my-4">

                            <p class="fw-bold mb-3">Comment ça se passe ?</p>

                            <div class="step-row">
                                <div class="step-num">1</div>
                                <p class="step-text">Remplissez le formulaire et confirmez votre souscription.</p>
                            </div>
                            <div class="step-row">
                                <div class="step-num">2</div>
                                <p class="step-text">Vous êtes contacté(e) pour fixer le rendez-vous de paiement.</p>
                            </div>
                            <div class="step-row">
                                <div class="step-num">3</div>
                                <p class="step-text">Remise des espèces, vérification, accès activé immédiatement + reçu remis.</p>
                            </div>
                            <div class="step-row">
                                <div class="step-num">4</div>
                                <p class="step-text">Certificat officiel remis à la fin de la formation.</p>
                            </div>

                            <button type="submit" class="btn-confirmer">
                                <i class="bi-check-circle-fill me-2"></i> Confirmer ma souscription
                            </button>

                        </form>

                        <div class="alerte-success mt-3">
                            <i class="bi-lightning-charge-fill" style="font-size: 16px; flex-shrink: 0;"></i>
                            Après paiement, vous recevez votre accès immédiatement.
                        </div>
                        <div class="alerte-info">
                            <i class="bi-award-fill" style="font-size: 16px; flex-shrink: 0;"></i>
                            Certificat officiel remis à la fin de la formation.
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer section-padding">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <p class="text-white">Innovant. Efficace. Certifiant.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.bundle.min.js"></script>

</body>
</html>