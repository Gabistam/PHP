<?php
declare(strict_types=1);

/*
 * public/connexion.php (étape 4) : la connexion de la notion 03, en version courte.
 * Les comptes sont ceux de la table membre (notion 03) : pas d'inscription sur ce site.
 *   - en GET : le formulaire, et le message « flash » éventuel (« Connectez-vous… », « Vous êtes déconnecté ») ;
 *   - en POST : chercher le membre par son adresse, vérifier le mot de passe,
 *     puis le retenir dans la session et l'envoyer vers le formulaire de commande.
 */

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // membreConnecte(), connecter()

// Déjà connecté : le formulaire ne sert à rien, direction la commande
if (membreConnecte() !== null) {
    header('Location: /');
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

    // 2. Chercher le membre par son adresse (requête préparée) ; fetch() rend false si elle est inconnue
    $requete = $pdo->prepare('SELECT id, prenom, mot_de_passe FROM membre WHERE email = :email');
    $requete->execute(['email' => $email]);
    $membre = $requete->fetch();

    // 3. password_verify() refait le calcul avec le sel rangé dans le hachage, puis compare
    if ($membre !== false && password_verify($mdp, $membre['mot_de_passe'])) {
        connecter($membre);   // nouvel identifiant de session, puis l'id et le prénom dans $_SESSION
        header('Location: /');
        exit;
    }

    // 4. Échec : UN SEUL message, que l'adresse soit inconnue ou le mot de passe faux (notion 03)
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
    <h1>Commande à emporter · connexion</h1>
    <p>La commande en ligne est réservée aux membres du campus.</p>

    <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email">

        <!-- Pas de value="…" : un mot de passe n'est jamais réaffiché -->
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" autocomplete="current-password">
        <?php if ($erreur !== ''): ?><p class="erreur"><?= e($erreur) ?></p><?php endif; ?>

        <button>Se connecter</button>
    </form>
</body>

</html>