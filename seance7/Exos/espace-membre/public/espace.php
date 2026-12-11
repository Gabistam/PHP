<?php
declare(strict_types=1);

/*
 * public/espace.php (étape 5) : une page RÉSERVÉE aux membres connectés.
 * exigerConnexion(), tout en haut, renvoie les autres visiteurs vers la page de connexion.
 */

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // exigerConnexion(), deconnecter()

// Avant TOUT le reste : un visiteur non connecté ne va pas plus loin
$membre = exigerConnexion();   // ['id' => 3, 'prenom' => 'Lina']

// La session ne garde que l'id et le prénom : le reste se lit dans la base, grâce à l'id
$requete = $pdo->prepare('SELECT email, inscrit_le FROM membre WHERE id = :id');
$requete->execute(['id' => $membre['id']]);
$compte = $requete->fetch();

// Le compte a disparu entre-temps (supprimé dans phpMyAdmin…) : on déconnecte le visiteur
if ($compte === false) {
    deconnecter();
    header('Location: /connexion.php');
    exit;
}

// inscrit_le arrive sous la forme « 2026-12-11 09:30:00 » : DateTimeImmutable sait la lire,
// et format('d/m/Y') l'écrit à la française : « 11/12/2026 »
$depuis = (new DateTimeImmutable($compte['inscrit_le']))->format('d/m/Y');

// Le message « flash » (« Bienvenue, Lina ! ») : affiché une seule fois
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Mon espace</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <!-- Le prénom vient du visiteur (inscription) : il passe par e(), comme toute donnée saisie -->
    <h1>Bonjour <?= e($membre['prenom']) ?> !</h1>
    <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
    <p>Membre depuis le <?= $depuis ?> · <?= e($compte['email']) ?></p>

    <!-- Le contenu réservé : il n'est envoyé qu'aux membres connectés -->
    <p class="reserve">Le code de la salle du club : <b>4815</b>. Soirée jeux chaque jeudi, 18 h.</p>

    <!-- Se déconnecter : un formulaire POST avec son jeton, pas un simple lien.
       Un lien pourrait être déclenché par un autre site, à l'insu du visiteur. -->
    <form method="post" action="/deconnexion.php">
        <?= champCsrf() ?>
        <button>Se déconnecter</button>
    </form>
</body>

</html>