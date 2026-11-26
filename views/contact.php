<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors  = [];
$success = '';

function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

$services = [
    'Création de site web',
    'Conception de logiciel',
    'Vente de matériels informatiques',
    'Mises à jour & corrections',
    'Maintenance',
    'Formation',
];

// ── PHPMailer ──
require __DIR__ . '/../phpmailer/src/Exception.php';
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

// ── Identifiants SMTP ──
// Remplis ces 2 valeurs avec ton adresse Gmail et le mot de passe d'application (16 caractères, sans espaces).
define('SMTP_USER', 'sabanix0.1@gmail.com');
define('SMTP_PASS', 'COLLE_ICI_TON_MOT_DE_PASSE_APPLICATION');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'Jeton de sécurité invalide. Rechargez la page et réessayez.';
    } else {
        $prenom  = trim($_POST['prenom']  ?? '');
        $nom     = trim($_POST['nom']     ?? '');
        $email   = trim($_POST['email']   ?? '');
        $phone   = trim($_POST['phone']   ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $service = trim($_POST['service'] ?? '');

        if ($prenom  === '') $errors[] = 'Le prénom est requis.';
        if ($nom     === '') $errors[] = 'Le nom est requis.';
        if ($email   === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors[] = 'Un email valide est requis.';
        if ($phone   === '') $errors[] = 'Le numéro de téléphone est requis.';
        if ($adresse === '') $errors[] = "L'adresse est requise.";

        if (empty($errors)) {
            $to          = 'sabanix0.1@gmail.com';
            $mailSubject = "Nouveau rendez-vous : " . $prenom . " " . $nom;

            $bodyText  = "Nouveau rendez-vous reçu via le site Sabanix.\n\n";
            $bodyText .= "Prénom    : " . $prenom  . "\n";
            $bodyText .= "Nom       : " . $nom     . "\n";
            $bodyText .= "Email     : " . $email   . "\n";
            $bodyText .= "Téléphone : " . $phone   . "\n";
            $bodyText .= "Adresse   : " . $adresse . "\n";
            if ($service !== '') $bodyText .= "Service   : " . $service . "\n";

            $bodyHtml  = "<h2>Nouveau rendez-vous reçu via le site Sabanix</h2>";
            $bodyHtml .= "<p><strong>Prénom :</strong> " . e($prenom)  . "<br>";
            $bodyHtml .= "<strong>Nom :</strong> "       . e($nom)     . "<br>";
            $bodyHtml .= "<strong>Email :</strong> "     . e($email)   . "<br>";
            $bodyHtml .= "<strong>Téléphone :</strong> " . e($phone)   . "<br>";
            $bodyHtml .= "<strong>Adresse :</strong> "   . e($adresse) . "</p>";
            if ($service !== '') $bodyHtml .= "<p><strong>Service :</strong> " . e($service) . "</p>";

            $sent      = false;
            $mailError = '';

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = SMTP_USER;
                $mail->Password   = SMTP_PASS;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom(SMTP_USER, 'Sabanix - Site web');
                $mail->addAddress($to);
                $mail->addReplyTo($email, $prenom . ' ' . $nom);

                $mail->isHTML(true);
                $mail->Subject = $mailSubject;
                $mail->Body    = $bodyHtml;
                $mail->AltBody = $bodyText;

                $mail->send();
                $sent = true;
            } catch (PHPMailerException $ex) {
                $mailError = $mail->ErrorInfo;
            }

            if ($sent) {
                $success = 'Votre demande de rendez-vous a été envoyée avec succès. Nous vous contacterons très bientôt !';
            } else {
                // Garde une trace locale même si l'envoi échoue, pour ne perdre aucune demande.
                $logLine = '[' . date('Y-m-d H:i:s') . '] ' . $prenom . ' ' . $nom
                    . ' | ' . $email . ' | ' . $phone . ' | ' . $adresse
                    . ($service !== '' ? ' | ' . $service : '')
                    . ($mailError !== '' ? ' | Erreur: ' . $mailError : '')
                    . "\n";
                file_put_contents(__DIR__ . '/rdv-log.txt', $logLine, FILE_APPEND | LOCK_EX);

                $errors[] = "L'email n'a pas pu être envoyé pour le moment, mais votre demande a bien été enregistrée. Nous vous contacterons quand même.";
            }

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_POST = [];
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact — Sabanix</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/templatemo-topic-listing.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <style>
        :root {
            --sb-teal:  #22aba2;
            --sb-blue:  #0f3460;
            --sb-accent:#e94560;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background: #eef2f7;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
        }
        .navbar .navbar-brand span { color: var(--sb-blue); font-weight: 700; }
        .navbar .nav-link { color: #444 !important; }
        .navbar .nav-link.active,
        .navbar .nav-link:hover { color: var(--sb-teal) !important; }

        /* ── Page wrapper ── */
        .rdv-page {
            padding: 56px 16px 72px;
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }

        /* ── Big card container ── */
        .rdv-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0,0,0,.10);
            overflow: hidden;
            width: 100%;
            max-width: 960px;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left panel ── */
        .rdv-left {
            background: linear-gradient(160deg, #1a4a8a 0%, #0f3460 100%);
            padding: 56px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .rdv-left .brand {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .rdv-left .brand img { width: 34px; }
        .rdv-left h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            line-height: 1.35;
            margin-bottom: 12px;
        }
        .rdv-left p.intro {
            color: rgba(255,255,255,.70);
            font-size: 14px;
            line-height: 1.75;
            margin-bottom: 36px;
        }

        .info-list { list-style: none; padding: 0; margin: 0 0 40px; }
        .info-list li {
            display: flex; align-items: flex-start; gap: 14px;
            color: rgba(255,255,255,.85); font-size: 13.5px; margin-bottom: 18px;
        }
        .info-list li .ico {
            width: 36px; height: 36px; flex-shrink: 0;
            background: rgba(255,255,255,.12); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: #fff;
        }
        .info-list li div strong { display: block; color: #fff; font-size: 12.5px; margin-bottom: 2px; }

        .badge-accent {
            display: inline-block;
            background: var(--sb-accent);
            color: #fff;
            font-size: 11px; font-weight: 700; letter-spacing: .06em;
            padding: 4px 12px; border-radius: 20px; text-transform: uppercase;
        }

        /* ── Right panel (form) ── */
        .rdv-right { background: #fff; padding: 56px 44px; }
        .rdv-right h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px; font-weight: 700;
            color: #1a1a2e; margin-bottom: 4px;
        }
        .rdv-right .form-sub {
            font-size: 13px; color: #aaa; margin-bottom: 24px;
        }

        /* Input style */
        .field-group { position: relative; margin-bottom: 18px; }
        .field-group .field-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #b0b8c1; font-size: 16px; pointer-events: none;
        }
        .field-group input,
        .field-group select {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1.5px solid #e4e9ef;
            border-radius: 12px;
            font-size: 14px; color: #222;
            background: #f8fafc;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
            appearance: none;
        }
        .field-group input:focus,
        .field-group select:focus {
            border-color: var(--sb-teal);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(34,171,162,.10);
        }
        .field-group input::placeholder { color: #c5cdd6; }

        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .btn-sabanix {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #22aba2 0%, #0f3460 100%);
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer; margin-top: 8px;
            box-shadow: 0 6px 20px rgba(34,171,162,.30);
            transition: opacity .2s, transform .15s;
            letter-spacing: .03em;
        }
        .btn-sabanix:hover { opacity: .88; transform: translateY(-1px); }
        .btn-sabanix:active { transform: translateY(0); }

        .alert-custom {
            padding: 12px 16px; border-radius: 10px;
            font-size: 13px; margin-bottom: 20px;
        }
        .alert-danger  { background: #fff0f0; border: 1px solid #fcc; color: #c0392b; }
        .alert-success { background: #f0fff5; border: 1px solid #b2eac7; color: #1a7a45; }
        .alert-custom ul { margin: 0; padding-left: 16px; }

        .footer-note {
            text-align: center; font-size: 12px; color: #bbb; margin-top: 18px;
        }
        .footer-note a { color: var(--sb-teal); text-decoration: none; }

        /* ── Footer ── */
        .site-footer { background: #1a2a4a; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .rdv-card { grid-template-columns: 1fr; }
            .rdv-left { padding: 40px 28px; }
            .rdv-right { padding: 40px 28px; }
            .field-row { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body id="top">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class=""><img src="../images/logo.png" alt="Logo Sabanix" width="80"></i>
                <span>Sabanix</span>
            </a>
            <div class="d-lg-none ms-auto me-4">
                <a href="../router.php?c=ClientController&a=connexion" class="navbar-icon bi-person"></a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-lg-5 me-lg-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php#section_2">Nos services</a></li>
                    <li class="nav-item"><a class="nav-link" href="formation.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../rdv.php">Rendez-vous</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ══════════════ FORMULAIRE RDV ══════════════ -->
    <div class="rdv-page">
        <div class="rdv-card">

            <!-- Panneau gauche -->
            <div class="rdv-left">
                <div>
                    <a href="../index.php" class="brand">
                        <img src="../images/logo.png" alt="Logo Sabanix">
                        Sabanix
                    </a>

                    <span class="badge-accent">Contact</span>

                    <h2 style="margin-top:18px;">Contactons-nous<br>ensemble.</h2>
                    <p class="intro">Remplissez le formulaire et notre équipe vous contactera rapidement pour confirmer votre créneau.</p>

                    <ul class="info-list">
                        <li>
                            <div class="ico"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <strong>Notre adresse</strong>
                                Bouaké, Côte d'Ivoire
                            </div>
                        </li>
                        <li>
                            <div class="ico"><i class="bi bi-telephone-fill"></i></div>
                            <div><strong>Téléphone</strong>07-13-69-83-64</div>
                        </li>
                        <li>
                            <div class="ico"><i class="bi bi-envelope-fill"></i></div>
                            <div><strong>Email</strong>sabanix0.1@gmail.com</div>
                        </li>
                        <li>
                            <div class="ico"><i class="bi bi-clock-fill"></i></div>
                            <div><strong>Horaires</strong>Lun – Ven : 08h00 – 18h00</div>
                        </li>
                    </ul>
                </div>

                <p style="color:rgba(255,255,255,.30);font-size:12px;margin:0;">
                    © <?php echo date('Y'); ?> Sabanix. Tous droits réservés.
                </p>
            </div>

            <!-- Panneau droit -->
            <div class="rdv-right">
                <h3>Vos informations</h3>
                <p class="form-sub">Tous les champs sont obligatoires.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert-custom alert-danger" role="alert">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo e($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert-custom alert-success" role="alert">
                        <?php echo e($success); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                    <div class="field-row">
                        <div class="field-group">
                            <i class="bi bi-person field-icon"></i>
                            <input type="text" name="prenom" placeholder="Prénom"
                                value="<?php echo e($_POST['prenom'] ?? ''); ?>" required>
                        </div>
                        <div class="field-group">
                            <i class="bi bi-person field-icon"></i>
                            <input type="text" name="nom" placeholder="Nom"
                                value="<?php echo e($_POST['nom'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="field-group">
                        <i class="bi bi-envelope field-icon"></i>
                        <input type="email" name="email" placeholder="Adresse email"
                            value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                    </div>

                    <div class="field-group">
                        <i class="bi bi-telephone field-icon"></i>
                        <input type="tel" name="phone" placeholder="Numéro de téléphone"
                            value="<?php echo e($_POST['phone'] ?? ''); ?>" required>
                    </div>

                    <div class="field-group">
                        <i class="bi bi-geo-alt field-icon"></i>
                        <input type="text" name="adresse" placeholder="Adresse complète"
                            value="<?php echo e($_POST['adresse'] ?? ''); ?>" required>
                    </div>

                    <div class="field-group">
                        <i class="bi bi-grid field-icon"></i>
                        <select name="service">
                            <option value="">-- Service concerné (optionnel) --</option>
                            <?php foreach ($services as $svc): ?>
                                <option value="<?php echo e($svc); ?>"
                                    <?php echo (($_POST['service'] ?? '') === $svc) ? 'selected' : ''; ?>>
                                    <?php echo e($svc); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn-sabanix">
                        <i class="bi bi-send me-2"></i> Envoyer ma demande
                    </button>
                </form>

                <div class="footer-note">
                    Vous préférez un échange direct ? <a href="../rdv.php">Prenez rendez-vous</a>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="site-footer section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-12 mb-4 pb-2">
                    <a class="navbar-brand mb-2" href="../index.php">
                        <i class=""><img src="../images/logo.png" alt="Logo Sabanix" width="60"></i><span>Sabanix</span>
                    </a>
                </div>
                <div class="col-lg-3 col-md-4 col-6">
                    <h6 class="site-footer-title mb-3">Navigation</h6>
                    <ul class="site-footer-links">
                        <li class="site-footer-link-item"><a href="../index.php" class="site-footer-link">Accueil</a></li>
                        <li class="site-footer-link-item"><a href="formation.php" class="site-footer-link">Formations</a></li>
                        <li class="site-footer-link-item"><a href="../rdv.php" class="site-footer-link">Rendez-vous</a></li>
                        <li class="site-footer-link-item"><a href="contact.php" class="site-footer-link">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                    <h6 class="site-footer-title mb-3">Information</h6>
                    <p class="text-white d-flex mb-1">
                        <a href="tel:+2250713698364" class="site-footer-link">07-13-69-83-64</a>
                    </p>
                    <p class="text-white d-flex">
                        <a href="mailto:sabanix0.1@gmail.com" class="site-footer-link">sabanix0.1@gmail.com</a>
                    </p>
                </div>
                <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                    <p>Innovant. Efficace. Puissant.</p>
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
