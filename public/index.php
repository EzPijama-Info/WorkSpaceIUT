<?php
session_start();
// Garder les en-têtes disponibles pour les réponses 404 du contrôleur.
ob_start();
// import de la classe UserController
require_once(__DIR__.DIRECTORY_SEPARATOR.'Control'.DIRECTORY_SEPARATOR.'UserController.php');
// routage simple
$controller = isset($_GET['c'])? $_GET['c'] : 'Home';
$action = isset($_GET['a'])? $_GET['a'] : 'index';
switch ($controller) {
    case 'User':
        $userController = new UserController();
        switch ($action) {
            case 'inscription':
                $userController->inscription();
                break;
            case 'inscrire':
            case 'enregistrer':
                $userController->enregistrer();
                break;
            case 'connexion':
                $userController->connexion();
                break;
            case 'verifieConnexion':
                $userController->verifieConnexion();
                break;
            case 'deconnexion':
                $userController->deconnexion();
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
    case 'Home':
        $HomeController = new HomeController();
        switch ($action) {
            case 'index':
                $HomeController->home();
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
    default:
        $pageTrouvee = false;
        break;
}
if (!$pageTrouvee) {
    // Code du TP07 : message d'erreur et retour à l'accueil.
    $_SESSION['message'] = ['danger' => 'Page non trouvée'];
    header('Location: ?c=Home&a=index');
    exit;
}
// Afficher le menu après le traitement : il utilise la session à jour.
$contenu = ob_get_clean();
if (!$reponseJson) {
    require_once(__DIR__.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Views'.DIRECTORY_SEPARATOR.'header.php');
}
echo $contenu;
// chargement du footer
if (!$reponseJson) {
    require_once(__DIR__.DIRECTORY_SEPARATOR."src".DIRECTORY_SEPARATOR."Views".DIRECTORY_SEPARATOR."footer.php");
}
