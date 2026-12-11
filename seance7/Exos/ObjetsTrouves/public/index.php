<?php
declare(strict_types=1);

/*
 * public/index.php, version finale (étape 5) : le formulaire ET la liste des objets trouvés.
 *
 * La même page fait deux choses, selon la façon dont on l'appelle :
 *   - en GET (on ouvre la page) : elle affiche le formulaire, puis la liste ;
 *   - en POST (on envoie le formulaire) : elle lit, vérifie, range l'image, enregistre l'objet,
 *     puis redirige vers elle-même, en GET (Post/Redirect/Get).
 */

// config.php : la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/config.php';
// image.php : verifierImage(), rangerImage() et creerMiniature()
require __DIR__ . '/../inc/image.php';

// Les lieux possibles : ils servent à fabriquer la liste ET à vérifier le choix reçu
const LIEUX = ['Cafétéria', 'Bibliothèque', 'Salle 101', 'Parking'];

// Les valeurs du formulaire au premier affichage : tout est vide
$saisie = ['description' => '', 'lieu' => ''];
$erreurs = [];   // les messages d'erreur, rangés par champ : ['lieu' => 'Choisissez…', …]

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pas de jeton valide : erreur 403 et arrêt (notion 01)
    verifierCsrf();

    // 1. Lire : le texte arrive dans $_POST, le fichier dans $_FILES.
    //    ?? '' : si le champ manque dans l'envoi, on prend '' au lieu de déclencher une erreur.
    //    trim() retire les espaces au début et à la fin de la saisie.
    $saisie = [
        'description' => trim($_POST['description'] ?? ''),
        'lieu' => $_POST['lieu'] ?? '',
    ];
    $fichier = $_FILES['photo'] ?? null;   // null si aucun champ photo n'a été envoyé

    // 2. Valider : chaque champ, puis le fichier, comme un champ de plus.
    //    mb_strlen() compte les caractères ; strlen() compterait les octets (« é » en vaut 2).
    if ($saisie['description'] === '' || mb_strlen($saisie['description']) > 80) {
        $erreurs['description'] = 'Décrivez l’objet en 80 caractères au plus';
    }
    // in_array(…, true) : le lieu reçu doit être EXACTEMENT l'un de la liste.
    // Le visiteur peut modifier la liste avec l'inspecteur du navigateur : on revérifie toujours.
    if (!in_array($saisie['lieu'], LIEUX, true)) {
        $erreurs['lieu'] = 'Choisissez un lieu dans la liste';
    }
    $erreurPhoto = verifierImage($fichier);   // '' si l'image est acceptable
    if ($erreurPhoto !== '') {
        $erreurs['photo'] = $erreurPhoto;
    }

    // 3. Tout est bon ([] : aucune erreur) : ranger l'image, créer la miniature, enregistrer, rediriger
    if ($erreurs === []) {
        // __DIR__ est le dossier de cette page (public/) : les images vont dans public/photos/,
        // là où le navigateur peut les demander (/photos/…).
        $nom = rangerImage($fichier, __DIR__ . '/photos');                // ex. 3f9a1c07b2e4d685.jpg

        // La miniature porte le même nom, précédé de « mini- », et toujours en .jpg.
        // pathinfo(…, PATHINFO_FILENAME) : le nom sans son extension (3f9a1c07b2e4d685).
        $mini = 'mini-' . pathinfo($nom, PATHINFO_FILENAME) . '.jpg';      // ex. mini-3f9a1c07b2e4d685.jpg
        // 400 : la largeur de la miniature, en pixels
        creerMiniature(__DIR__ . '/photos/' . $nom, __DIR__ . '/photos/' . $mini, 400);

        // Une requête préparée : les :marqueurs sont remplacés par les valeurs données à execute(),
        // envoyées à part. Aucune saisie ne peut donc modifier la requête (pas d'injection SQL).
        $requete = $pdo->prepare(
            'INSERT INTO objet (description, lieu, fichier, miniature) VALUES (:description, :lieu, :fichier, :miniature)'
        );
        $requete->execute([
            'description' => $saisie['description'],   // le texte BRUT : on échappe à l'affichage, avec e()
            'lieu' => $saisie['lieu'],
            'fichier' => $nom,                          // seulement le nom : l'image, elle, reste dans photos/
            'miniature' => $mini,
        ]);

        // Le message « flash » : rangé dans la session, il survit à la redirection
        $_SESSION['flash'] = 'Merci ! L’objet est en ligne.';

        // Post/Redirect/Get : le navigateur redemande la page en GET.
        // Un F5 sur la liste ne renverra donc pas le formulaire (pas de doublon).
        header('Location: /');
        exit;   // header() prépare seulement la redirection : exit arrête le script ici
    }

    // 422 : la saisie est refusée. Le script continue : le formulaire revient, rempli, avec les messages.
    http_response_code(422);
}

// Le message « flash » : lu puis effacé de la session, il ne s'affiche qu'une seule fois
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Tous les objets, les plus récents d'abord (ORDER BY id DESC : du plus grand numéro au plus petit).
// fetchAll() rend un tableau de lignes ; chaque ligne est un tableau ['description' => …, 'lieu' => …].
$objets = $pdo->query('SELECT * FROM objet ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Objets trouvés</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <h1>Objets trouvés</h1>
    <p>Vous avez trouvé quelque chose sur le campus ? Décrivez-le et ajoutez une photo.</p>

    <!-- Le message de remerciement : présent seulement juste après un ajout réussi -->
    <?php if ($flash !== null): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>

    <!-- enctype="multipart/form-data" : OBLIGATOIRE pour envoyer un fichier -->
    <form method="post" enctype="multipart/form-data" class="formulaire">
        <?= champCsrf() ?>

        <!-- Chaque champ suit le même schéma : l'étiquette, le champ prérempli avec ce qui a été saisi
         (passé par e()), puis son message d'erreur, affiché seulement s'il existe. -->
        <label for="description">Objet</label>
        <input id="description" name="description" value="<?= e($saisie['description']) ?>" placeholder="Clé USB rouge">
        <?php if (isset($erreurs['description'])): ?><p class="erreur"><?= e($erreurs['description']) ?></p>
        <?php endif; ?>

        <!-- Le lieu choisi reste sélectionné : l'attribut selected est ajouté à l'option qui correspond -->
        <label for="lieu">Trouvé où ?</label>
        <select id="lieu" name="lieu">
            <option value="">Choisir…</option>
            <?php foreach (LIEUX as $lieu): ?>
            <option <?= $lieu === $saisie['lieu'] ? 'selected' : '' ?>><?= e($lieu) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs['lieu'])): ?><p class="erreur"><?= e($erreurs['lieu']) ?></p><?php endif; ?>

        <!-- Un champ fichier n'est jamais prérempli par le navigateur :
         après une erreur, il faut rechoisir l'image -->
        <label for="photo">Photo (JPEG, PNG ou WebP, 2 Mo maximum)</label>
        <input type="file" id="photo" name="photo" accept="image/jpeg, image/png, image/webp">
        <?php if (isset($erreurs['photo'])): ?><p class="erreur"><?= e($erreurs['photo']) ?></p><?php endif; ?>

        <button>Déclarer l’objet</button>
    </form>

    <!-- La liste : une carte par objet. La base ne garde que les NOMS des fichiers ;
       les images sont dans public/photos/. La miniature s'affiche ; un clic ouvre la photo d'origine.
       date() + strtotime() réécrivent la date de MySQL (2026-12-15 10:42:00) en 15/12/2026. -->
    <h2>Déjà trouvés (<?= count($objets) ?>)</h2>
    <div class="objets">
        <?php foreach ($objets as $objet): ?>
        <article class="objet">
            <a href="/photos/<?= e($objet['fichier']) ?>"><img src="/photos/<?= e($objet['miniature']) ?>"
                    alt="<?= e($objet['description']) ?>"></a>
            <h3><?= e($objet['description']) ?></h3>
            <p><?= e($objet['lieu']) ?> · <?= date('d/m/Y', strtotime($objet['trouve_le'])) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</body>

</html>