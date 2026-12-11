<?php
declare(strict_types=1);

/*
 * inc/auth.php : les quatre fonctions de l'authentification, utilisées par toutes les pages.
 *   - membreConnecte()  : qui est connecté ? (ou personne) ;
 *   - connecter()       : après un mot de passe vérifié, retenir le membre dans la session ;
 *   - deconnecter()     : oublier le membre ;
 *   - exigerConnexion() : en haut d'une page réservée, renvoyer les visiteurs non connectés.
 * À charger APRÈS outils.php (ou config.php, qui le charge) : la session doit être démarrée.
 */

/**
 * Le membre connecté : ['id' => 3, 'prenom' => 'Lina'], ou null si personne n'est connecté.
 * ?array : la fonction rend un tableau, ou null.
 */
function membreConnecte(): ?array
{
    return $_SESSION['membre'] ?? null;
}

/**
 * Retenir le membre dans la session. À appeler SEULEMENT après password_verify().
 * $membre : la ligne lue dans la table membre (id, prenom…).
 */
function connecter(array $membre): void
{
    // Un NOUVEL identifiant de session, au moment où le visiteur se connecte.
    // true : l'ancienne session est supprimée du serveur. Un identifiant connu AVANT la connexion
    // (un ordinateur partagé, un cookie imposé par un pirate) ne vaut donc plus rien APRÈS.
    // C'est la parade contre la « fixation de session ».
    session_regenerate_id(true);

    // Seulement l'id et le prénom : jamais le mot de passe, ni son hachage.
    // L'id suffit pour relire le reste dans la base.
    $_SESSION['membre'] = ['id' => $membre['id'], 'prenom' => $membre['prenom']];
}

/**
 * Oublier le membre : la session est vidée, et son identifiant changé.
 */
function deconnecter(): void
{
    $_SESSION = [];                // vider la session : le membre, le jeton CSRF, tout
    session_regenerate_id(true);   // un nouvel identifiant ; l'ancienne session est supprimée du serveur
}

/**
 * En haut de chaque page réservée : rend le membre connecté,
 * ou envoie le visiteur vers la page de connexion, et le script s'arrête.
 */
function exigerConnexion(): array
{
    $membre = membreConnecte();
    if ($membre === null) {
        // Le message « flash » : la page de connexion l'affichera une fois
        $_SESSION['flash'] = 'Connectez-vous pour voir cette page';
        header('Location: /connexion.php');
        // exit est INDISPENSABLE : header() prépare la redirection, mais n'arrête pas le script.
        // Une page qui oublie exit envoie quand même son contenu réservé, avec la redirection !
        exit;
    }
    return $membre;
}