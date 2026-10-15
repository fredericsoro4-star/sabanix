<?php
class client
{
    public $nom;
    public $email;
    public $password;
    public $role;
    public $token;
    public $con;

    public function __construct()
    {
        require "databases/connexion.php";
        
    
    }

    public function Ajouterclients()
    {
        $this->token = sprintf('%06d', random_int(0, 999999));
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        $req = $this->con->prepare('
            INSERT INTO utilisateurs (nom, email, mot_de_passe, token, role)
            VALUES (:nom, :email, :password, :token, :role)
        ');

        $req->bindParam(':nom', $this->nom);
        $req->bindParam(':email', $this->email);
        $req->bindParam(':password', $this->password);
        $req->bindParam(':token', $this->token);
        $req->bindParam(':role', $this->role);

        return $req->execute();
    }

   public function connexion()
{
    try {
        $req = $this->con->prepare('
    SELECT * FROM utilisateurs
    WHERE email = :email
    LIMIT 1
');

        
        $req->bindParam(':email', $this->email);
        $req->execute();
        
        $user = $req->fetch(PDO::FETCH_OBJ);
        
        if ($user) {
            if (password_verify($this->password, $user->mot_de_passe)
) {
                return $user;
            } else {
                error_log("Mot de passe incorrect pour l'utilisateur: " . $this->email);
            }
        } else {
            error_log("Aucun utilisateur trouvé avec cet email/téléphone: " . $this->email);
        }
    } catch (PDOException $e) {
        error_log("Erreur de base de données lors de la connexion: " . $e->getMessage());
    }
    
    return false;
}


public function connexionAfterRegister() {
    $req = $this->con->prepare("
        SELECT * FROM utilisateurs WHERE email = :email LIMIT 1
    ");
    $req->bindParam(':email', $this->email);
    $req->execute();
    return $req->fetch(PDO::FETCH_OBJ);
}


}
