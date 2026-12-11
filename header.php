<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Cosina</title>
    <!-- Bootstrap CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="./src/Views/js/recipes.js" defer></script>
    <script src="./src/Views/js/users.js" defer></script>
</head>
<body>
<!-- menu de navigation -->
<nav class="navbar navbar-expand-lg bg-body-tertiary justify-content-between mb-4 px-3" aria-label="Navigation principale">
    <ul class="navbar-nav flex-row align-items-center gap-2">
        <li class="nav-item"><a class="nav-link" href="?c=Home&a=index">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="?c=Recette&a=index">Recettes</a></li>
        <li class="nav-item"><a class="nav-link" href="?c=User&a=favoris">Favoris</a></li>
        <li class="nav-item"><a class="nav-link" href="?c=Contact&a=contacter">Contact</a></li>
        <?php if (isset($_SESSION['identifiant'])) : ?>
            <li class="nav-item dropdown border-start ps-2">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Bienvenue <?= htmlspecialchars($_SESSION['identifiant'], ENT_QUOTES, 'UTF-8') ?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?c=User&a=profil">Mon profil</a></li>
                    <li><a class="dropdown-item" href="?c=User&a=favoris">Mes recettes favorites</a></li>
                    <li><a class="dropdown-item" href="?c=Recette&a=ajouter">Ajouter une recette</a></li>
                    <?php if ((int) ($_SESSION['isAdmin'] ?? 0) === 1) : ?>
                        <li><a class="dropdown-item" href="?c=Commentaire&a=index">Liste des commentaires</a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>
    </ul>
    <ul class="navbar-nav flex-row gap-2">
        <?php if (isset($_SESSION['identifiant'])) : ?>
            <li class="nav-item"><a class="btn btn-outline-dark" href="?c=User&a=deconnexion">Déconnexion</a></li>
        <?php else : ?>
            <li class="nav-item"><a class="btn btn-outline-dark" href="?c=User&a=inscription">Inscription</a></li>
            <li class="nav-item"><a class="btn btn-outline-dark" href="?c=User&a=connexion">Connexion</a></li>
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
