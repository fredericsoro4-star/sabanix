<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$souscriptions = $_SESSION['souscriptions'] ?? [];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Souscriptions - Sabanix</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/templatemo-topic-listing.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <style>
        body { background: #f8f9fa; }
        .subs-card {
            border-radius: 22px;
            padding: 24px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.10);
            animation: fade 0.5s ease-out;
        }
        @keyframes fade {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .training-item {
            border-radius: 16px;
            padding: 18px;
            background: #eef5ff;
            margin-bottom: 16px;
            transition: 0.25s;
        }
        .training-item:hover { transform: translateY(-3px); }
        .certif-badge {
            background: #0d6efd;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            white-space: nowrap;
        }
        .mode-badge {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>
</head>

<body id="top">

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
                <li class="nav-item"><a class="nav-link" href="formation.php">Formations</a></li>
                <li class="nav-item"><a class="nav-link" href="souscription.php">Souscrire</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="mes-souscriptions.php">Mes souscriptions</a></li>
                <li class="nav-item"><a class="nav-link" href="../rdv.php">Rendez-vous</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>

            <a href="../router.php?c=ClientController&a=connexion" class="navbar-icon bi-person d-none d-lg-block"></a>
        </div>
    </div>
</nav>

<!-- HEADER -->
<header class="site-header text-center py-5 bg-primary">
  <h1 class="text-white fw-bold">Mes souscriptions</h1>
  <p class="text-white opacity-75 fs-5">Historique de vos formations achetées ✅</p>
</header>

<section class="section-padding">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-12">
        <div class="subs-card">

          <div class="text-center mb-4">
            <i class="bi-journal-check main-icon" style="font-size:42px; color:#0d6efd;"></i>
            <h3 class="mt-2 fw-bold">Formations déjà souscrites</h3>
            <p class="text-muted">Voici toutes les formations que vous avez achetées</p>
          </div>

          <?php if (empty($souscriptions)): ?>
              <p class="text-center text-muted fs-5 mt-4 mb-2">Vous n'avez encore souscrit à aucune formation 😕</p>
              <div class="text-center mb-2">
                  <a href="formation.php" class="btn btn-primary rounded-pill px-4">Découvrir nos formations</a>
              </div>
          <?php else: ?>
              <?php foreach ($souscriptions as $sub): ?>
                  <div class="training-item d-flex justify-content-between align-items-center">
                      <div>
                          <h6 class="fw-bold mb-1"><?php echo e($sub['formation']); ?></h6>
                          <small class="text-muted">Accès : Mobile &amp; PC</small><br>
                          <span class="mode-badge mb-1"><?php echo e($sub['mode']); ?></span><br>
                          <small class="text-muted">Souscrit le <?php echo e($sub['date']); ?></small>
                      </div>
                      <span class="certif-badge">🎓 Certificat</span>
                  </div>
              <?php endforeach; ?>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="site-footer section-padding">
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
