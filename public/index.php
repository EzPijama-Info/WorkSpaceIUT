<?php
session_start();
ob_start();
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'controllers'.DIRECTORY_SEPARATOR.'UserController.php');
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'controllers'.DIRECTORY_SEPARATOR.'homeController.php');
$pageTrouvee = true;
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
        $HomeController = new \App\R301\Controller\homeController();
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
    $_SESSION['message'] = ['danger' => 'Page non trouvée'];
    header('Location: ?c=Home&a=index');
    exit;
}
$contenu = ob_get_clean();
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'header.php');
echo $contenu;
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'footer.php');
