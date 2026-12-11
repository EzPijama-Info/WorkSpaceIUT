<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkspaceIUT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="./js/theme.js" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary justify-content-between mb-4 px-3" aria-label="Navigation principale">
    <ul class="navbar-nav flex-row align-items-center gap-2">
        <li class="nav-item"><a class="nav-link" href="?c=Home&a=index">Accueil</a></li>
        <?php if (isset($_SESSION['nom'])) : ?>
            <li class="nav-item border-start ps-2">
                <span class="nav-link">
                    Bienvenue <?= htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </li>
            <li class="nav-item"><a class="nav-link" href="?c=Reservation&amp;a=mesReservations">Mes réservations</a></li>
        <?php endif; ?>
    </ul>
    <ul class="navbar-nav flex-row gap-2">
        <li class="nav-item"><button id="theme-sombre" class="btn btn-outline-secondary text-body" type="button" aria-pressed="false">Mode sombre</button></li>
        <?php if (isset($_SESSION['nom'])) : ?>
            <li class="nav-item"><a class="btn btn-outline-secondary text-body" href="?c=User&a=deconnexion">Déconnexion</a></li>
        <?php else : ?>
            <li class="nav-item"><a class="btn btn-outline-secondary text-body" href="?c=User&a=inscription">Inscription</a></li>
            <li class="nav-item"><a class="btn btn-outline-secondary text-body" href="?c=User&a=connexion">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>
<div class="container w-75 m-auto pb-5">
    <?php if (isset($_SESSION['message'])) : ?>
        <?php foreach ($_SESSION['message'] as $type => $message) : ?>
            <div class="alert alert-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>" role="alert">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
