<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    function inscription()
    {
        require __DIR__ . '/../views/User/inscription.php';
    }

    function enregistrer()
    {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pwd = $_POST['pwd'] ?? '';

        if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $pwd === '') {
            $erreur = 'Veuillez remplir tous les champs avec une adresse mail valide.';
            require __DIR__ . '/../views/User/inscription.php';
            return;
        }

        if ($this->userModel->findBy(['email' => $email])) {
            $erreur = 'Cette adresse mail est déjà utilisée.';
            require __DIR__ . '/../views/User/inscription.php';
            return;
        }

        $password = password_hash($pwd, PASSWORD_DEFAULT);
        $enregistrementOk = $this->userModel->add($nom, $email, $password);
        require __DIR__ . '/../views/User/enregistrement.php';
    }

    function connexion()
    {
        require __DIR__ . '/../views/User/connexion.php';
    }

    function verifieConnexion()
    {
        $email = $_POST['email'] ?? '';
        $pwd = $_POST['pwd'] ?? '';
        $user = $this->userModel->findBy(['email' => $email])[0] ?? null;

        if ($user && password_verify($pwd, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['isAdmin'] = false;
            header('Location: ?c=Home&a=index');
            exit;
        }

        $erreur = 'Adresse mail ou mot de passe incorrect.';
        require __DIR__ . '/../views/User/connexion.php';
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
        require __DIR__ . '/../views/User/favoris.php';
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
        require __DIR__ . '/../views/User/profil.php';
    }
}
