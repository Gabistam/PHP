<?php
declare(strict_types=1);

/*
 * public/inscription.php (étape 3) : créer un compte.
 *   - en GET : le formulaire vide ;
 *   - en POST : lire, valider, vérifier que l'adresse est libre, HACHER le mot de passe,
 *     enregistrer le membre, puis rediriger vers la page de connexion (Post/Redirect/Get).
 */

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base

// Les valeurs du formulaire au premier affichage. Jamais le mot de passe : il n'est pas réaffiché.
$saisie = ['prenom' => '', 'email' => ''];
$erreurs = [];   // les messages d'erreur, rangés par champ

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pas de jeton valide : erreur 403 et arrêt (notion 01)
    verifierCsrf();

    // 1. Lire. ?? '' : un champ absent devient '' ; trim() retire les espaces autour.
    //    Le mot de passe, lui, ne passe pas par trim() : une espace peut en faire partie.
    $saisie = [
        'prenom' => trim($_POST['prenom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
    ];
    $mdp = $_POST['mdp'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // 2. Valider.
    if ($saisie['prenom'] === '' || mb_strlen($saisie['prenom']) > 60) {
        $erreurs['prenom'] = 'Indiquez votre prénom (60 caractères au plus)';
    }
    if (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($saisie['email']) > 180) {
        $erreurs['email'] = 'Adresse e-mail invalide';
    }
    // Le mot de passe : 12 caractères au moins. La longueur protège mieux que des règles compliquées.
    // mb_strlen() compte les caractères.
    if (mb_strlen($mdp) < 12) {
        $erreurs['mdp'] = 'Au moins 12 caractères';
    } elseif (strlen($mdp) > 72) {
        // password_hash() (bcrypt) ne lit que les 72 premiers octets : la suite serait ignorée.
        // strlen() compte les octets : une lettre accentuée en compte 2.
        $erreurs['mdp'] = 'Trop long : 72 octets au plus';
    } elseif ($confirmation !== $mdp) {
        // La saisie en double évite qu'une faute de frappe enferme le membre dehors
        $erreurs['confirmation'] = 'Les deux mots de passe sont différents';
    }

    // 3. L'adresse est-elle libre ? Seulement si elle est valide : inutile d'interroger la base sinon.
    if (!isset($erreurs['email'])) {
        $requete = $pdo->prepare('SELECT id FROM membre WHERE email = :email');
        $requete->execute(['email' => $saisie['email']]);
        // fetch() rend la ligne trouvée, ou false si l'adresse n'existe pas encore
        if ($requete->fetch() !== false) {
            $erreurs['email'] = 'Cette adresse a déjà un compte';
        }
    }

    if ($erreurs === []) {
        // 4. HACHER le mot de passe : la base ne garde que cette empreinte, impossible à « décoder ».
        //    PASSWORD_DEFAULT : l'algorithme conseillé par PHP (bcrypt aujourd'hui) ; le sel est inclus.
        $hachage = password_hash($mdp, PASSWORD_DEFAULT);   // $2y$12$… : 60 caractères

        // 5. Enregistrer, avec une requête préparée (les valeurs passent à part : pas d'injection SQL)
        $requete = $pdo->prepare('INSERT INTO membre (prenom, email, mot_de_passe) VALUES (:prenom, :email, :mdp)');
        $requete->execute(['prenom' => $saisie['prenom'], 'email' => $saisie['email'], 'mdp' => $hachage]);

        // 6. Post/Redirect/Get, avec un message « flash » pour la page de connexion
        $_SESSION['flash'] = 'Compte créé : vous pouvez vous connecter';
        header('Location: /connexion.php');
        exit;   // header() prépare seulement la redirection : exit arrête le script ici
    }
    // 422 : la saisie est refusée ; le formulaire revient, rempli (sauf les mots de passe), avec les messages
    http_response_code(422);
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Créer un compte</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <h1>Le club jeux · créer un compte</h1>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <!-- autocomplete : le navigateur sait quoi proposer dans chaque champ -->
        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" value="<?= e($saisie['prenom']) ?>" autocomplete="given-name">
        <?php if (isset($erreurs['prenom'])): ?><p class="erreur"><?= e($erreurs['prenom']) ?></p><?php endif; ?>

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" autocomplete="email">
        <?php if (isset($erreurs['email'])): ?><p class="erreur"><?= e($erreurs['email']) ?></p><?php endif; ?>

        <!-- type="password" : la saisie est masquée. Pas de value="…" : après une erreur, on la retape.
         autocomplete="new-password" : le gestionnaire de mots de passe propose d'en créer un solide. -->
        <label for="mdp">Mot de passe (12 caractères au moins)</label>
        <input type="password" id="mdp" name="mdp" autocomplete="new-password">
        <?php if (isset($erreurs['mdp'])): ?><p class="erreur"><?= e($erreurs['mdp']) ?></p><?php endif; ?>

        <label for="confirmation">Le même mot de passe, une seconde fois</label>
        <input type="password" id="confirmation" name="confirmation" autocomplete="new-password">
        <?php if (isset($erreurs['confirmation'])): ?><p class="erreur"><?= e($erreurs['confirmation']) ?></p>
        <?php endif; ?>

        <button>Créer mon compte</button>
    </form>

    <p>Déjà membre ? <a href="/connexion.php">Se connecter</a></p>
</body>

</html>