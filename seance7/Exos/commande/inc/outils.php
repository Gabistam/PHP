<?php
declare(strict_types=1);

/*
 * inc/outils.php : les réflexes de sécurité, rangés dans un fichier chargé en haut de chaque page.
 *   - la session, avec un cookie mieux protégé ;
 *   - e() : contre l'XSS, échapper tout ce qu'on affiche ;
 *   - champCsrf() et verifierCsrf() : contre le CSRF, un jeton dans chaque formulaire POST.
 */

// La session : PHP retrouve les données de CE visiteur ($_SESSION) grâce à un cookie, PHPSESSID.
// On protège ce cookie :
//   cookie_httponly : JavaScript ne peut pas lire le cookie (un script XSS ne peut pas le voler)
//   cookie_samesite : le cookie ne suit pas les formulaires POST envoyés depuis un autre site
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

/**
 * Contre l'XSS : échapper au moment de l'affichage. « e » comme « escape ».
 * htmlspecialchars() remplace < > & " ' par &lt; &gt; &amp; &quot; &#039; :
 * le navigateur les affiche comme du texte, au lieu de les lire comme du HTML.
 * ?string : la fonction accepte aussi null, que ?? '' remplace par un texte vide.
 */
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Contre le CSRF, étape 1 : créer le jeton, une fois par session.
// random_bytes(32) : 32 octets tirés au hasard ;
// bin2hex() les écrit en 64 caractères, impossibles à deviner.
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/**
 * Étape 2 : le champ caché à mettre dans CHAQUE formulaire en POST.
 * Le pirate ne peut pas lire vos pages : il ne connaît donc pas ce jeton.
 */
function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

/**
 * Étape 3 : vérifier le jeton reçu, en haut de chaque traitement de formulaire.
 * Jeton absent ou différent : erreur 403 (« interdit ») et arrêt du script.
 */
function verifierCsrf(): void
{
    $recu = $_POST['csrf'] ?? '';                    // absent : chaîne vide, donc refusé
    // is_string() : un pirate peut envoyer csrf[]=… (un tableau au lieu d'un texte) ; refusé aussi.
    // hash_equals() compare deux textes en un temps constant : la durée de la comparaison
    // ne révèle pas combien de caractères étaient justes.
    if (!is_string($recu) || !hash_equals($_SESSION['csrf'], $recu)) {
        http_response_code(403);
        exit('Requête refusée');
    }
}