<?php
declare(strict_types=1);

/*
 * public/essai-mail.php (étape 1) : un premier mail HTML, juste pour vérifier que tout est branché.
 * Ouvrir http://localhost:8000/essai-mail.php, puis la boîte de Mailpit : http://localhost:8025
 */

require __DIR__ . '/../inc/mail.php';   // envoyerMailHtml()

// Le contenu du mail : du HTML, avec un style écrit directement dans la balise (style="…")
$html = '<h1 style="color: #2563eb;">Ça marche !</h1><p>Ce mail est écrit en <b>HTML</b>.</p>';

// envoyerMailHtml() rend true si le mail a été confié au serveur de mail (ici, Mailpit)
if (envoyerMailHtml('test@exemple.test', 'Essai de mail HTML', $html)) {
    echo 'Mail confié à Mailpit : ouvrez http://localhost:8025';
} else {
    echo 'Échec : Mailpit est-il lancé ? Le serveur PHP a-t-il été lancé avec les options -d ?';
}