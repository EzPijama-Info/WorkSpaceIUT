<?php

require_once __DIR__ . '/../Models/User.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    function inscription()
    {
        require __DIR__ . '/../Views/User/inscription.php';
    }

    function enregistrer()
    {
        $identifiant = trim($_POST['identifiant'] ?? '');
        $mail = trim($_POST['mail'] ?? '');
        $pwd = $_POST['pwd'] ?? '';

        if ($identifiant === '' || !filter_var($mail, FILTER_VALIDATE_EMAIL) || $pwd === '') {
            $erreur = 'Veuillez remplir tous les champs avec une adresse mail valide.';
            require __DIR__ . '/../Views/User/inscription.php';
            return;
        }

        if ($this->userModel->findBy(['identifiant' => $identifiant]) || $this->userModel->findBy(['mail' => $mail])) {
            $erreur = 'Cet identifiant ou cette adresse mail est déjà utilisé.';
            require __DIR__ . '/../Views/User/inscription.php';
            return;
        }

        $password = password_hash($pwd, PASSWORD_DEFAULT);
        $enregistrementOk = $this->userModel->add($identifiant, $mail, $password);
        require __DIR__ . '/../Views/User/enregistrement.php';
    }

    function connexion()
    {
        require __DIR__ . '/../Views/User/connexion.php';
    }

    function verifieConnexion()
    {
        $identifiant = $_POST['identifiant'] ?? '';
        $pwd = $_POST['pwd'] ?? '';
        $user = $this->userModel->findBy(['identifiant' => $identifiant])[0] ?? null;

        if ($user && password_verify($pwd, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['identifiant'] = $user['identifiant'];
            $_SESSION['mail'] = $user['mail'];
            $_SESSION['isAdmin'] = $user['isAdmin'];
            header('Location: ?c=Home&a=index');
            exit;
        }

        $erreur = 'Identifiant ou mot de passe incorrect.';
        require __DIR__ . '/../Views/User/connexion.php';
    }

    function deconnexion()
    {
        session_destroy();
        header('Location: ?c=Home&a=index');
        exit;
    }

    function favoris()
    {
        if (!isset($_SESSION['id'])) {
            header('Location: ?c=User&a=connexion');
            exit;
        }
        require __DIR__ . '/../Views/User/favoris.php';
    }

    function profil()
    {
        if (!isset($_SESSION['id'])) {
            header('Location: ?c=User&a=connexion');
            exit;
        }

        $user = $this->userModel->find($_SESSION['id']);
        if (!$user) {
            $this->deconnexion();
        }
        require __DIR__ . '/../Views/User/profil.php';
    }
}
