<?php

namespace App\R301\Controller;

use App\R301\Model\User;

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    function inscription() {
        require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'User' . DIRECTORY_SEPARATOR . 'inscription.php';
    }

    function connexion() {
        require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'User' . DIRECTORY_SEPARATOR . 'connexion.php';
    }

    function profil() {
        $user = [
            'id' => $_SESSION['id'],
            'identifiant' => $_SESSION['identifiant'],
            'mail' => $_SESSION['mail']
        ];

        require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'User' . DIRECTORY_SEPARATOR . 'profil.php';
    }

    function modifierMail() {
        $mail = $_POST['mail'];

        if ($this->userModel->updateMail($_SESSION['id'], $mail)) {
            $_SESSION['mail'] = $mail;
            echo '<script>window.location.href = "?c=User&a=profil";</script>';
        } else {
            echo 'Erreur lors de la modification du profil.';
        }
    }

    function deconnexion() {
        session_destroy();
        echo '<script>window.location.href = "?c=home";</script>';
    }

    function verifieConnexion() {
        $identifiant = $_POST['identifiant'];
        $password = $_POST['pwd'];
        $user = $this->userModel->findByIdentifiant($identifiant);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['identifiant'] = $user['identifiant'];
            $_SESSION['mail'] = $user['mail'];
            $_SESSION['isAdmin'] = (int) $user['isAdmin'];
            echo '<script>window.location.href = "?c=home";</script>';
            exit;
        }

        echo 'Identifiant ou mot de passe incorrect.';
    }

    function enregistrer() {
        $identifiant = $_POST['identifiant'];
        $mail = $_POST['mail'];
        $password = password_hash($_POST['pwd'], PASSWORD_DEFAULT);

        $enregistrementOk = $this->userModel->add($identifiant, $password, $mail);

        if ($enregistrementOk) {
            require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'User' . DIRECTORY_SEPARATOR . 'enregistrement.php';
        } else {
            echo 'Erreur lors de l\'enregistrement de l\'utilisateur.';
        }
    }
}