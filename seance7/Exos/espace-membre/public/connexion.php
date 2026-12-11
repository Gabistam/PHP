<?php
declare(strict_types=1);

/*
 * public/connexion.php (étape 4) : le formulaire de connexion, et sa vérification.
 *   - en GET : le formulaire, et le message « flash » éventuel (compte créé, déconnecté…) ;
 *   - en POST : chercher le membre par son adresse, vérifier le mot de passe,
 *     puis le retenir dans la session et l'envoyer vers son espace.
 */

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // membreConnecte(), connecter()

// Déjà connecté : le formulaire ne sert à rien, direction l'espace membre
if (membreConnecte() !== null) {
    header('Location: /espace.php');
    exit;
}

$email = '';    // l'adresse est réaffichée après une erreur ; le mot de passe, jamais
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pas de jeton valide : erreur 403 et arrêt (notion 01)
    verifierCsrf();

    // 1. Lire. Le mot de passe ne passe pas par trim() : une espace peut en faire partie.
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    // 2. Chercher le membre par son adresse, avec une requête préparée (pas d'injection SQL).
    //    fetch() rend la ligne, ou false si aucune adresse ne correspond.
    $requete = $pdo->prepare('SELECT id, prenom, mot_de_passe FROM membre WHERE email = :email');
    $requete->execute(['email' => $email]);
    $membre = $requete->fetch();

    // 3. Vérifier le mot de passe. password_verify() refait le calcul avec le sel rangé dans le hachage,
    //    puis compare. On ne « décode » jamais un hachage : c'est impossible.
    if ($membre !== false && password_verify($mdp, $membre['mot_de_passe'])) {
        connecter($membre);   // nouvel identifiant de session, puis l'id et le prénom dans $_SESSION
        $_SESSION['flash'] = "Bienvenue, {$membre['prenom']} !";
        header('Location: /espace.php');
        exit;
    }

    // 4. Échec : UN SEUL message, que l'adresse soit inconnue ou le mot de passe faux.
    //    Deux messages différents diraient à un pirate quelles adresses ont un compte.
    $erreur = 'Adresse ou mot de passe incorrect';
    http_response_code(422);   // la saisie est refusée : le formulaire revient
}

// Le message « flash » : lu puis effacé de la session, il ne s'affiche qu'une seule fois
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <h1>Le club jeux · connexion</h1>

    <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">

        <!-- Pas de value="…" : un mot de passe n'est jamais réaffiché.
         autocomplete="current-password" : le gestionnaire de mots de passe le remplit. -->
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" autocomplete="current-password">
        <?php if ($erreur !== ''): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>

        <button>Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="/inscription.php">Créer un compte</a></p>
</body>

</html>