<?php
/*
 * inc/modele-mail-commande.php : le modèle du mail récapitulatif. Du HTML avec un peu de PHP.
 * Il n'est jamais ouvert directement : index.php (et apercu-mail.php) l'incluent.
 *
 * Variable reçue : $commande, un tableau
 *   ['numero' => 42, 'prenom' => 'Lina', 'creneau' => '12:15',
 *    'lignes' => [['libelle' => …, 'quantite' => …, 'sousTotal' => …], …], 'total' => 1080]
 *
 * Deux règles propres aux mails :
 *   - les messageries ignorent souvent la balise <style> : chaque balise porte son propre style="…" ;
 *   - une mise en page simple (un tableau, des paragraphes) : pas de flexbox ni de grid.
 * Le prénom a été saisi par un visiteur (à l'inscription) : il passe par e(), car un mail aussi
 * peut recevoir du HTML piégé.
 * Les nombres (numéro, quantités, prix) sont calculés par le site : pas besoin de e().
 * Les commentaires sont écrits en PHP : un commentaire HTML partirait dans le mail.
 */
?>
<div style="font-family: Arial, sans-serif; max-width: 560px; margin: 0 auto; color: #16181d;">
    <h1 style="margin: 0 0 4px; font-size: 22px; color: #2563eb;">Commande n° <?= $commande['numero'] ?> confirmée</h1>
    <p style="margin: 0 0 16px;">Bonjour <?= e($commande['prenom']) ?>, merci pour votre commande !</p>

    <?php /* Le tableau des articles : une ligne d'en-tête, une ligne par article, puis le total */ ?>
    <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
        <tr style="background: #f1f5f9;">
            <th style="padding: 8px; text-align: left;">Article</th>
            <th style="padding: 8px; text-align: center;">Quantité</th>
            <th style="padding: 8px; text-align: right;">Prix</th>
        </tr>
        <?php foreach ($commande['lignes'] as $ligne): ?>
        <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><?= e($ligne['libelle']) ?></td>
            <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; text-align: center;"><?= $ligne['quantite'] ?>
            </td>
            <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; text-align: right;">
                <?= euros($ligne['sousTotal']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php /* colspan="2" : la case « Total » occupe la place de deux colonnes */ ?>
        <tr>
            <td colspan="2" style="padding: 8px; font-weight: bold;">Total</td>
            <td style="padding: 8px; text-align: right; font-weight: bold;"><?= euros($commande['total']) ?></td>
        </tr>
    </table>

    <p style="margin: 20px 0; padding: 14px; background: #e2f6ea; border-radius: 10px; font-size: 16px;">
        À retirer au comptoir à <b><?= e($commande['creneau']) ?></b>, paiement sur place.
    </p>
    <p style="font-size: 12px; color: #6b7280;">Cafétéria du campus · mail envoyé automatiquement, merci de ne pas y
        répondre.</p>
</div>