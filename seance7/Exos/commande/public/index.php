<?php
declare(strict_types=1);

/*
 * public/index.php (étape 5) : le formulaire de commande, réservé aux membres connectés, et tout son traitement.
 *   - un visiteur non connecté part vers /connexion.php (exigerConnexion(), notion 03) ;
 *   - en GET : la carte s'affiche, chaque quantité à 0 ;
 *   - en POST : lire, valider, calculer le total SUR LE SERVEUR, enregistrer la commande,
 *     envoyer le mail récapitulatif au membre, puis rediriger vers merci.php (Post/Redirect/Get).
 */

require __DIR__ . '/../inc/config.php';   // la session, e(), le jeton CSRF et $pdo, la connexion à la base
require __DIR__ . '/../inc/auth.php';     // exigerConnexion(), deconnecter()
require __DIR__ . '/../inc/carte.php';    // CARTE, CRENEAUX, QUANTITE_MAX, euros(), lignesCommande()
require __DIR__ . '/../inc/mail.php';     // envoyerMailHtml()

// Avant TOUT le reste : un visiteur non connecté ne va pas plus loin (notion 03)
$membre = exigerConnexion();   // ['id' => 1, 'prenom' => 'Lina']

// La session ne garde que l'id et le prénom : l'adresse se lit dans la base, grâce à l'id.
// fetchColumn() rend la valeur de la première colonne, ou false si aucune ligne ne correspond.
$requete = $pdo->prepare('SELECT email FROM membre WHERE id = :id');
$requete->execute(['id' => $membre['id']]);
$email = $requete->fetchColumn();

// Le compte a disparu entre-temps (supprimé dans phpMyAdmin…) : on déconnecte le visiteur
if ($email === false) {
    deconnecter();
    header('Location: /connexion.php');
    exit;
}

// Les valeurs du formulaire au premier affichage : aucun créneau choisi,
// et une quantité à 0 pour chaque article de la carte : ['sandwich' => 0, 'salade' => 0, …].
// array_keys(CARTE) donne les clés ; array_fill_keys() leur donne à toutes la même valeur, 0.
$creneauChoisi = '';
$quantites = array_fill_keys(array_keys(CARTE), 0);
$erreurs = [];   // les messages d'erreur, rangés par champ

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pas de jeton valide : erreur 403 et arrêt (notion 01)
    verifierCsrf();

    // 1. Lire. Le prénom et l'adresse ne sont plus demandés : ils viennent du compte du membre.
    $creneauChoisi = $_POST['creneau'] ?? '';
    // Les champs name="quantites[sandwich]", name="quantites[salade]"… : PHP les range tout seul
    // dans UN tableau, $_POST['quantites'] = ['sandwich' => '2', 'salade' => '0', …].
    $recues = $_POST['quantites'] ?? [];
    // Un visiteur malin peut envoyer quantites=abc (un texte au lieu d'un tableau) : on l'ignore
    if (!is_array($recues)) {
        $recues = [];
    }

    // 2. Valider.
    if (!in_array($creneauChoisi, CRENEAUX, true)) {
        $erreurs['creneau'] = 'Choisissez un créneau';
    }
    // On parcourt la CARTE, pas ce que le navigateur a envoyé : un article inventé est ignoré.
    foreach (CARTE as $cle => $article) {
        // FILTER_VALIDATE_INT : un entier entre 0 et QUANTITE_MAX, sinon false (« 9 », « 1.5 », « abc »…).
        // $recues[$cle] ?? 0 : un article absent de l'envoi compte pour 0.
        $quantite = filter_var($recues[$cle] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => QUANTITE_MAX]]);
        if ($quantite === false) {
            $erreurs['quantites'] = 'De 0 à ' . QUANTITE_MAX . ' par article';
            $quantite = 0;   // pour réafficher le formulaire avec une valeur correcte
        }
        $quantites[$cle] = $quantite;
    }
    // array_sum() additionne les quantités : 0 veut dire que rien n'a été commandé
    if (!isset($erreurs['quantites']) && array_sum($quantites) === 0) {
        $erreurs['quantites'] = 'Choisissez au moins un article';
    }

    if ($erreurs === []) {
        // 3. Calculer sur le serveur : le prix ne vient jamais du formulaire
        $lignes = lignesCommande($quantites);
        // array_column() extrait la colonne sousTotal de chaque ligne ; array_sum() en fait la somme
        $total = array_sum(array_column($lignes, 'sousTotal'));
        // Le détail en une phrase, pour la base : « 2 × Sandwich jambon-beurre, 1 × Cookie chocolat »
        $detail = [];
        foreach ($lignes as $ligne) {
            $detail[] = $ligne['quantite'] . ' × ' . $ligne['libelle'];
        }

        // 4. Enregistrer d'abord : le mail confirme une commande qui existe vraiment.
        //    Une requête préparée : les valeurs passent à part, aucune saisie ne peut modifier la requête.
        $requete = $pdo->prepare(
            'INSERT INTO commande (membre_id, creneau, detail, total) VALUES (:membre_id, :creneau, :detail, :total)'
        );
        $requete->execute([
            'membre_id' => $membre['id'],         // le membre connecté : l'id vient de la session, pas du formulaire
            'creneau' => $creneauChoisi,
            'detail' => implode(', ', $detail),   // implode() colle les morceaux, séparés par une virgule
            'total' => $total,                     // en centimes
        ]);
        // lastInsertId() : l'id que MySQL vient de créer (AUTO_INCREMENT). Il sert de numéro de commande.
        // (int) : MySQL le rend sous forme de texte, on le convertit en entier.
        $numero = (int) $pdo->lastInsertId();

        // 5. Le mail. Le modèle « affiche » du HTML : ob_start() met cet affichage de côté,
        //    ob_get_clean() le récupère dans $html, qui devient le contenu du mail.
        $commande = [
            'numero' => $numero,
            'prenom' => $membre['prenom'],
            'creneau' => $creneauChoisi,
            'lignes' => $lignes,
            'total' => $total,
        ];
        ob_start();
        require __DIR__ . '/../inc/modele-mail-commande.php';
        $html = ob_get_clean();
        // Le mail part à l'adresse du COMPTE : le formulaire ne la demande pas,
        // personne ne peut donc envoyer ce récapitulatif vers une autre adresse.
        $envoye = envoyerMailHtml($email, "Commande n° $numero : à retirer à $creneauChoisi", $html);

        // 6. Retenir la commande dans la session, puis rediriger (Post/Redirect/Get).
        //    merci.php la lira : seul CE visiteur peut afficher son récapitulatif.
        $_SESSION['commande'] = [
            'numero' => $numero,
            'email' => $email,
            'creneau' => $creneauChoisi,
            'total' => $total,
            'envoye' => $envoye,   // true ou false : merci.php dira si le mail est parti
        ];
        header('Location: /merci.php');
        exit;   // header() prépare seulement la redirection : exit arrête le script ici
    }
    // 422 : la saisie est refusée ; le formulaire revient, rempli, avec les messages
    http_response_code(422);
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Commande à emporter</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <!-- Le bandeau du membre connecté. Le prénom a été saisi à l'inscription : il passe par e(). -->
    <div class="membre">
        <span>Connecté : <b><?= e($membre['prenom']) ?></b></span>
        <!-- Se déconnecter : un formulaire POST avec son jeton, pas un simple lien (notion 03) -->
        <form method="post" action="/deconnexion.php">
            <?= champCsrf() ?>
            <button>Se déconnecter</button>
        </form>
    </div>

    <h1>Commande à emporter</h1>
    <p>Commandez avant 11 h 30, retirez au comptoir de la cafétéria.</p>

    <form method="post" class="formulaire">
        <?= champCsrf() ?>

        <!-- Un champ quantité par article de la carte. Le nom de chaque champ porte la clé de l'article
         entre crochets : PHP regroupe ainsi toutes les quantités dans un seul tableau.
         Le prix est seulement AFFICHÉ : le formulaire ne l'envoie pas. -->
        <fieldset>
            <legend>Votre commande</legend>
            <?php foreach (CARTE as $cle => $article): ?>
            <label class="article">
                <span><?= e($article['libelle']) ?> <small><?= euros($article['prix']) ?></small></span>
                <input type="number" name="quantites[<?= e($cle) ?>]" value="<?= $quantites[$cle] ?>" min="0"
                    max="<?= QUANTITE_MAX ?>">
            </label>
            <?php endforeach; ?>
            <?php if (isset($erreurs['quantites'])): ?><p class="erreur"><?= e($erreurs['quantites']) ?></p>
            <?php endif; ?>
        </fieldset>

        <!-- Le créneau choisi reste sélectionné après une erreur (attribut selected) -->
        <label for="creneau">Retrait à</label>
        <select id="creneau" name="creneau">
            <option value="">Choisir…</option>
            <?php foreach (CRENEAUX as $creneau): ?>
            <option <?= $creneau === $creneauChoisi ? 'selected' : '' ?>><?= e($creneau) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($erreurs['creneau'])): ?><p class="erreur"><?= e($erreurs['creneau']) ?></p><?php endif; ?>

        <!-- Plus de champs prénom ni e-mail : le récapitulatif part à l'adresse du compte -->
        <p class="destinataire">Le récapitulatif partira à <b><?= e($email) ?></b>.</p>

        <button>Commander</button>
    </form>
</body>

</html>