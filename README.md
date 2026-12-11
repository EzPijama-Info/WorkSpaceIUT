# WorkSpace IUT

## Prérequis

- WAMP Server ou un environnement Apache/PHP/MySQL équivalent.
- PHP 8 ou supérieur.
- MySQL ou MariaDB.

## Installation

### 1. Placer le projet

Le projet doit être accessible depuis le dossier web de WAMP, par exemple :

```text
C:\wamp64\www\WorkSpaceIUT
```

### 2. Importer la base de données

1. Ouvrir phpMyAdmin.
2. Importer le fichier `database.sql`.
3. Vérifier que la base `workspaceiut` est créée.

Le fichier crée également les tables `users`, `espaces` et `reservations`, puis insère quatre espaces de test.

### 3. Vérifier la connexion

La configuration MySQL se trouve dans `config/Database.php`.

```php
private $host = '127.0.0.1';
private $port = 3306;
private $db_name = 'workspaceiut';
private $username = 'root';
private $password = '';
```

Modifier ces valeurs si votre serveur MySQL utilise un autre utilisateur, mot de passe ou port.

### 4. Démarrer l'application

Ouvrir dans le navigateur :

```text
http://localhost/WorkSpaceIUT/public/index.php
```

## Utilisation

1. Cliquer sur **Inscription** pour créer un compte.
2. Se connecter avec l'adresse email et le mot de passe créés.
3. Choisir un espace depuis la page d'accueil.
4. Sélectionner une date, une durée et les options souhaitées.
5. Vérifier le devis affiché en direct.
6. Confirmer la réservation.
7. Consulter **Mes réservations** pour annuler une réservation.

Les utilisateurs non connectés sont redirigés vers la page de connexion avant de réserver ou consulter leurs réservations.


## Règles de réservation

- La date doit être strictement dans le futur.
- La durée doit être comprise entre 1 et 8 heures.
- Un espace ne peut pas être réservé deux fois à la même date.
- Le prix est recalculé côté serveur avant l'insertion.
- Une réservation ne peut être annulée que par son propriétaire.

## Calcul du devis

```text
Montant HT = tarif horaire × durée
Écran       = +5 €
Café        = +3 € par heure
TVA         = 20 %
Montant TTC = (montant HT + options) × 1,20
```
