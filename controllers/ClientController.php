<?php
require_once 'Models/clients.php'; 

class ClientController {

    public $client;
    public $message = '';
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->client = new Client();
    }
public function inscription() {

    if (isset($_POST['btn_inscription'])) {

        $this->client->nom      = $_POST['sai_nom'] ?? '';
        $this->client->email    = $_POST['sai_email'] ?? '';
        $this->client->password = $_POST['sai_password'] ?? '';
        $this->client->role     = $_POST['sai_role'] ?? 'utilisateur';

        $this->client->token = bin2hex(random_bytes(32));

        if (empty($this->client->nom) || empty($this->client->email) || empty($this->client->password)) {
            $this->message = "❌ Tous les champs obligatoires doivent être remplis";

        } else {

            if ($this->client->Ajouterclients()) {

                // ✔️ On récupère l'utilisateur nouvellement inscrit
                $user = $this->client->connexionAfterRegister();

                if ($user && is_object($user)) {

                    $_SESSION['user'] = [
                        'id'    => $user->id,
                        'nom'   => $user->nom,
                        'email' => $user->email,
                        'role'  => $user->role,
                        'token' => $user->token
                    ];

                    $_SESSION['success_message'] = "✅ Inscription réussie !";

                    // ✔️ Redirection
                    $this->redirect('../index.php');

                } else {
                    $this->message = "Inscription OK mais connexion automatique impossible.";
                }

            } else {
                $this->message = "❌ Email déjà utilisé.";
            }
        }
    }

    include "views/authantification/inscription.php";
}

    public function connexion() {

        if (isset($_POST['btn_connexion'])) {

            $email = $_POST['sai-identifiant'] ?? '';
            $password = $_POST['sai_password'] ?? '';

            if (empty($email) || empty($password)) {
                $this->message = "❌ Tous les champs sont obligatoires";
            } else {

                $this->client->email = $email;
                $this->client->password = $password;

                $user = $this->client->connexion();

                if ($user && is_object($user)) {

                    $_SESSION['user'] = [
                        'id'    => $user->id,
                        'nom'   => $user->nom,
                        'email' => $user->email,
                        'role'  => $user->role,
                        'token' => $user->token
                    ];

                    if ($user->role == 'admin') {
                        $this->redirect('../Admin/dashboard.php');
                    } else {
                        $this->redirect('../index.php');
                    }

                } else {
                    $this->message = "❌ Identifiants incorrects";
                }
            }
        }

        include "views/authantification/connexion.php";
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

        $this->redirect('../views/authantification/connexion.php');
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
