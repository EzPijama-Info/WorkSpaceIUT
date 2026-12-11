<?php
session_start();
ob_start();
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'controllers'.DIRECTORY_SEPARATOR.'UserController.php');
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'controllers'.DIRECTORY_SEPARATOR.'homeController.php');
require_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'controllers'.DIRECTORY_SEPARATOR.'ReservationController.php');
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

    case 'Reservation':
        $reservationController = new \App\Controllers\ReservationController();
        switch ($action) {
            case 'ajouter':
                $reservationController->ajouter($id);
                break;

            case 'enregistrer':
                $reservationController->enregistrer();
                break;

            default:
                $_SESSION['message'] = ['danger' => 'Page de réservation non trouvée'];
                header('Location: ?c=home');
                break;
        }
        break;

    case 'Home':
        $HomeController = new \App\Controller\homeController();
        switch ($action) {
            case 'index':
                $HomeController->home();
                break;
            default:
                $pageTrouvee = false;
                break;
        }
        break;
    case 'Reservation':
        require_once __DIR__ . '/../app/controllers/ReservationController.php';
        try {
            $reservationController = new \App\Controllers\ReservationController();
            switch ($action) {
                case 'ajouter':
                    $reservationController->ajouter(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT));
                    break;
                case 'enregistrer':
                    $reservationController->enregistrer();
                    break;
                case 'mesReservations':
                    $reservationController->mesReservations();
                    break;
                case 'disponibilite':
                    $reservationController->disponibilite();
                    return;
                case 'annuler':
                    $reservationController->annuler();
                    return;
                default:
                    $pageTrouvee = false;
                    break;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            http_response_code(503);
            if (in_array($action, ['disponibilite', 'annuler'], true)) {
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-store');
                echo json_encode(['erreur' => 'Le service de réservation est temporairement indisponible.']);
                return;
            }
            echo '<p role="alert">Le service de réservation est temporairement indisponible.</p>';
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
