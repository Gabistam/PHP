<?php
declare(strict_types=1);

/*
 * public/merci.php (étape 5) : la page de remerciement, après la redirection.
 * Elle n'a ni formulaire ni paramètre dans l'adresse : tout vient de la session.
 */

require __DIR__ . '/../inc/outils.php';   // la session, e()
require __DIR__ . '/../inc/auth.php';     // exigerConnexion()
require __DIR__ . '/../inc/carte.php';    // euros()

// Réservée aux membres, comme le formulaire : chaque page réservée se protège elle-même (notion 03)
exigerConnexion();

// La commande retenue dans la session par index.php. Personne d'autre ne peut afficher ce récapitulatif :
// la session appartient à ce seul visiteur (une adresse comme merci.php?numero=3 se devinerait).
$commande = $_SESSION['commande'] ?? null;
if ($commande === null) {
    // Pas de commande en cours (page ouverte directement) : retour au formulaire
    header('Location: /');
    exit;
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Merci</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <h1>Commande n° <?= $commande['numero'] ?> enregistrée</h1>
    <p class="carte">À retirer à <b><?= e($commande['creneau']) ?></b> · <?= euros($commande['total']) ?>, paiement sur
        place.</p>

    <!-- 'envoye' vaut true si mail() a accepté le mail : sinon, le visiteur doit noter son numéro -->
    <?php if ($commande['envoye']): ?>
    <p>Le récapitulatif vient d’être envoyé à <b><?= e($commande['email']) ?></b>.</p>
    <?php else: ?>
    <p class="erreur">Le mail n’a pas pu partir : notez votre numéro de commande.</p>
    <?php endif; ?>

    <p><a href="/">Passer une autre commande</a></p>
</body>

</html>