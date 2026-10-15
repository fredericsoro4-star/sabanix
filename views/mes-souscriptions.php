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
        }
        footer {
           
            border-top-left-radius:40px;
            border-top-right-radius:40px;
            color:white;
            padding:18px;
            margin-top:40px;
            text-align:center;
        }
    </style>
</head>

<body id="top">

<!-- NAVBAR -->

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

          <!-- Souscription 1 -->
          <div class="training-item d-flex justify-content-between align-items-center">
            <div>
              <h6 class="fw-bold mb-1">Développement Web</h6>
              <small class="text-muted">Accès : Mobile & PC</small><br>
              <small>Paiement : Compte</small>
            </div>
            <span class="certif-badge">🎓 Certificat</span>
          </div>

          <!-- Souscription 2 -->
          <div class="training-item d-flex justify-content-between align-items-center">
            <div>
              <h6 class="fw-bold mb-1">Initiation à l’informatique</h6>
              <small class="text-muted">Accès : Mobile & PC</small><br>
              <small>Paiement : Espèces</small>
            </div>
            <span class="certif-badge">🎓 Certificat</span>
          </div>

          <!-- Souscription 3 -->
          <div class="training-item d-flex justify-content-between align-items-center">
            <div>
              <h6 class="fw-bold mb-1">Pack Office</h6>
              <small class="text-muted">Word, Excel, PowerPoint</small><br>
              <small>Paiement : Compte</small>
            </div>
            <span class="certif-badge">🎓 Certificat</span>
          </div>

          <!-- Exemple si aucune souscription -->
          <!--
          <p class="text-center text-muted fs-5 mt-4">Vous n’avez encore souscrit à aucune formation 😕</p>
          -->

        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <p class="mb-0 fw-semibold">Sabanix · Innovant · Certifiant 🚀</p>
</footer>

</body>
</html>
