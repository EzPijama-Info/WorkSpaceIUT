<?php
session_start();
// Garder les en-têtes disponibles pour les réponses 404 du contrôleur.
ob_start();
// import de la classe RecetteController
require_once(__DIR__.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.'RecetteController.php');
// import de la classe ContactController
require_once(__DIR__.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.'ContactController.php');
// import de la classe HomeController
require_once(__DIR__.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.'HomeController.php');
// import de la classe UserController
require_once(__DIR__.DIRECTORY_SEPARATOR.'src'.DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR.'UserController.php');
require_once __DIR__ . '/src/Controllers/FavoriController.php';
require_once __DIR__ . '/src/Controllers/CommentaireController.php';
// routage simple
$controller = isset($_GET['c'])? $_GET['c'] : 'Home';
$action = isset($_GET['a'])? $_GET['a'] : 'index';
$reponseJson = isset($_GET['x']) || ($controller === 'Favori' && $action === 'getFavoris');
$pageTrouvee = true;
switch ($controller) {
    case 'Commentaire':
        $commentaireController = new CommentaireController();
        switch ($action) {
            case 'index':
                $commentaireController->index();
                break;
            case 'ajouter':
                $commentaireController->ajouter($_GET['id'] ?? null);
                break;
            case 'supprimer':
                $commentaireController->supprimer($_GET['id'] ?? null);
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
    case 'Favori':
        $favoriController = new FavoriController();
        switch ($action) {
            case 'ajouter':
                $favoriController->ajouter($_GET['id'] ?? null);
                break;
            case 'getFavoris':
                $favoriController->getFavoris($_GET['id'] ?? null);
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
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
            case 'profil':
                $userController->profil();
                break;
            case 'favoris':
                $userController->favoris();
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
    case 'Recette':
        $recetteController = new RecetteController();
        switch ($action) {
            case 'index':
                $recetteController->index();
                break;
            case 'ajouter':
                $recetteController->ajouter();
                break;
            case 'enregistrer':
                $recetteController->enregistrer();
                break;
            case 'detail':
                $recetteController->detail($_GET['id'] ?? null);
                break;
            case 'modifier':
                $recetteController->modifier($_GET['id'] ?? null);
                break;
            case 'supprimer':
                $recetteController->supprimer($_GET['id'] ?? null);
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
    case 'Contact':
        $ContactController = new ContactController();
        switch ($action) {
            case 'contacter':
                $ContactController->contacter();
                break;
            case 'enregistrer':
                $ContactController->enregistrer();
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
