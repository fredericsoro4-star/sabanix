<?php
require_once __DIR__ . '/../models/clients.php';

class ClientController {

    public $client;
    public $message = '';
    public $linkBase = 'router.php?c=ClientController&a=';

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Le modèle (et donc la BDD) n'est chargé que lorsqu'une action en a réellement besoin.
        $this->client = null;
    }

    private function model() {
        if ($this->client === null) {
            $this->client = new Client();
        }
        return $this->client;
    }
public function inscription() {

    if (isset($_POST['btn_inscription'])) {

        $client = $this->model();

        $client->nom      = trim($_POST['sai_nom'] ?? '');
        $client->email    = trim($_POST['sai_email'] ?? '');
        $client->password = $_POST['sai_password'] ?? '';
        $client->role     = $_POST['sai_role'] ?? 'utilisateur';

        $confirmation = $_POST['password_confirm'] ?? '';

        if ($client->nom === '' || $client->email === '' || $client->password === '') {
            $this->message = "❌ Tous les champs obligatoires doivent être remplis";

        } elseif (!filter_var($client->email, FILTER_VALIDATE_EMAIL)) {
            $this->message = "❌ L'adresse email n'est pas valide";

        } elseif (strlen($client->password) < 6) {
            $this->message = "❌ Le mot de passe doit contenir au moins 6 caractères";

        } elseif ($client->password !== $confirmation) {
            $this->message = "❌ Les deux mots de passe ne correspondent pas";

        } else {

            $client->token = bin2hex(random_bytes(32));

            if ($client->Ajouterclients()) {

                // ✔️ On récupère l'utilisateur nouvellement inscrit
                $user = $client->connexionAfterRegister();

                if ($user && is_object($user)) {

                    $_SESSION['user'] = [
                        'id'    => $user->id,
                        'nom'   => $user->nom,
                        'email' => $user->email,
                        'role'  => $user->role,
                        'token' => $user->token
                    ];

                    $_SESSION['success_message'] = "✅ Inscription réussie ! Bienvenue " . htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') . ".";

                    // ✔️ Redirection vers l'accueil
                    $this->redirect(BASE_URL . '/index.php');

                } else {
                    $this->message = "Inscription OK mais connexion automatique impossible.";
                }

            } else {
                $this->message = "❌ Email déjà utilisé.";
            }
        }
    }

    $message = $this->message;
    include ROOT_PATH . "/views/authantification/inscription.php";
}

    public function connexion() {

        if (isset($_POST['btn_connexion'])) {

            $email = trim($_POST['sai-identifiant'] ?? '');
            $password = $_POST['sai_password'] ?? '';

            if ($email === '' || $password === '') {
                $this->message = "❌ Tous les champs sont obligatoires";
            } else {

                $client = $this->model();
                $client->email = $email;
                $client->password = $password;

                $user = $client->connexion();

                if ($user && is_object($user)) {

                    $_SESSION['user'] = [
                        'id'    => $user->id,
                        'nom'   => $user->nom,
                        'email' => $user->email,
                        'role'  => $user->role,
                        'token' => $user->token
                    ];

                    $_SESSION['success_message'] = "✅ Bon retour parmi nous, " . htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') . " !";

                    // Pas encore de tableau de bord admin dans le projet : on renvoie tout le monde à l'accueil.
                    $this->redirect(BASE_URL . '/index.php');

                } else {
                    $this->message = "❌ Identifiants incorrects";
                }
            }
        }

        $message = $this->message;
        include ROOT_PATH . "/views/authantification/connexion.php";
    }

    public function deconnexion() {

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        // On renvoie vers la page de connexion via le contrôleur (pas la vue brute)
        $this->redirect(BASE_URL . '/router.php?c=ClientController&a=connexion');
    }

    private function redirect($url) {
        if (ob_get_length()) {
            ob_end_clean();
        }
        header("Location: $url");
        exit();
    }
}
?>
