<?php
declare(strict_types=1);

/*
 * inc/image.php, version finale (étape 5) : tout ce qui concerne les images, rangé à part.
 *   - verifierImage()  : le fichier reçu est-il acceptable ?
 *   - rangerImage()    : le déplacer dans public/photos/, sous un nom choisi par le site ;
 *   - creerMiniature() : en tirer une petite image, avec GD.
 */

// Les formats acceptés, sous la forme « vrai type du fichier => extension qu'on lui donnera ».
// image/jpeg, image/png… : le « type MIME », le nom officiel d'un format de fichier.
const TYPES_IMAGE = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

// La taille maximale, en octets : 2 × 1024 × 1024 = 2 097 152 octets, soit 2 Mo
const TAILLE_MAX = 2 * 1024 * 1024;

/**
 * Vérifier un fichier reçu dans $_FILES. Renvoie un message d'erreur, ou '' si tout va bien.
 *
 * $fichier est $_FILES['photo'] : un tableau [name, type, tmp_name, error, size].
 * ?array : un tableau, ou null si le champ photo n'existait pas dans l'envoi.
 * Les tests vont du plus simple au plus précis ; return arrête la fonction à la première erreur.
 */
function verifierImage(?array $fichier): string
{
    // error 4 (UPLOAD_ERR_NO_FILE) : le champ est resté vide, aucun fichier n'a été choisi
    if ($fichier === null || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return 'Choisissez une image';
    }
    // error différent de 0 (UPLOAD_ERR_OK) : l'envoi a échoué. Le plus souvent, le fichier dépasse
    // upload_max_filesize (réglage de php.ini) : PHP l'a refusé avant même que ce code ne s'exécute.
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return 'L’envoi a échoué (fichier trop lourd ?)';
    }
    // Notre propre limite, en octets
    if ($fichier['size'] > TAILLE_MAX) {
        return 'L’image dépasse 2 Mo';
    }
    // Le VRAI type, lu dans les premiers octets du fichier (sa « signature »).
    // Le nom (chat.jpg) et le type annoncé par le navigateur viennent du visiteur : ils peuvent mentir.
    // tmp_name : le chemin du fichier, déjà enregistré par PHP dans un dossier temporaire.
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

    // isset(TYPES_IMAGE[$type]) : ce type est-il l'une des clés du tableau des formats acceptés ?
    if (!isset(TYPES_IMAGE[$type])) {
        return 'Formats acceptés : JPEG, PNG ou WebP';
    }
    return '';   // aucune erreur
}

/**
 * Ranger l'image dans $dossier sous un nom choisi par le site. Renvoie ce nom.
 *
 * Pourquoi pas le nom du visiteur ? Il pourrait contenir un chemin piégé (../../index.php),
 * écraser une autre photo portant le même nom, ou finir par .php. Le site décide donc de tout.
 */
function rangerImage(array $fichier, string $dossier): string
{
    // L'extension vient du vrai type (finfo), jamais du nom envoyé
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);

    // random_bytes(8) : 8 octets tirés au hasard ;
    // bin2hex() les écrit avec 16 caractères, de 0 à 9 et de a à f.
    // Exemple : 3f9a1c07b2e4d685.jpg, un nom impossible à deviner.
    $nom = bin2hex(random_bytes(8)) . '.' . TYPES_IMAGE[$type];

    // move_uploaded_file() déplace le fichier du dossier temporaire vers son dossier définitif.
    // Elle n'accepte qu'un fichier vraiment reçu par formulaire.
    // Elle ne crée pas le dossier : s'il manque, elle rend false.
    if (!move_uploaded_file($fichier['tmp_name'], $dossier . '/' . $nom)) {
        throw new RuntimeException("Impossible de ranger l'image dans $dossier : ce dossier existe-t-il ?");
    }
    return $nom;
}

/**
 * Créer une miniature JPEG de $largeur pixels de large (la hauteur suit les proportions).
 *
 * GD, la bibliothèque d'images fournie avec PHP, travaille en trois temps : lire, transformer, enregistrer.
 */
function creerMiniature(string $source, string $cible, int $largeur): void
{
    // 1. Lire l'image : GD reconnaît JPEG, PNG et WebP d'après le contenu du fichier
    $image = imagecreatefromstring(file_get_contents($source));

    // 2. La réduire : on donne seulement la largeur, la hauteur est calculée pour garder les proportions
    //    (1200 × 900 devient 400 × 300)
    $mini = imagescale($image, $largeur);

    // 3. L'enregistrer en JPEG, qualité 80 sur 100 : bien plus léger, à peine moins net.
    //    JPEG ne connaît pas la transparence : un PNG transparent obtient un fond noir.
    imagejpeg($mini, $cible, 80);
}