<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <style>
        :root {
            --white: #ffffff;
            --primary-color: #13547a;
            --secondary-color: #80d0c7;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            font-family: Arial, sans-serif;
        }

        .form-container {
            max-width: 310px;
            margin: 80px auto;
            padding: 25px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .form-container h3 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-container label {
            font-size: 14px;
            color: var(--primary-color);
        }

        .form-container input {
            width: 95%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 2px solid var(--secondary-color);
            border-radius: 5px;
            outline: none;
            transition: 0.3s;
        }

        .form-container input:focus {
            border-color: var(--primary-color);
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-container button:hover {
            background: var(--secondary-color);
            color: var(--primary-color);
        }

        .link-signup {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .link-signup a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .link-signup a:hover {
            color: var(--secondary-color);
        }
    </style>

</head>

<body>

    <form class="form-container" action="#" method="POST">
        <h3>Connexion</h3>

        <?php if (!empty($message)): ?>
            <p style="background:#fff0f0; color:#c0392b; font-size:13px; padding:10px; border-radius:6px; margin-bottom:15px;">
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <label>Email</label>
        <input type="email" name="sai-identifiant" placeholder="Entrez votre email" required>

        <label>Mot de passe</label>
        <input type="password" name="sai_password" required>

        <button type="submit" name="btn_connexion">Se connecter</button>

        <div class="link-signup">
            Pas encore de compte ? <a href="<?php echo BASE_URL; ?>/router.php?c=ClientController&a=inscription">Créer un compte</a>
        </div>

        <div class="link-signup">
            <a href="<?php echo BASE_URL; ?>/index.php">← Retour à l'accueil</a>
        </div>
    </form>

</body>
</html>
