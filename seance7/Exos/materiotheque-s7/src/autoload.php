<?php
declare(strict_types=1);

// src/autoload.php : remplace vendor/autoload.php. Le projet charge lui-même ses classes, sans Composer.

// spl_autoload_register() confie une fonction à PHP : « quand tu rencontres une classe que tu ne connais pas
// encore, appelle-la avec son nom complet ». On n'écrit donc jamais un require par classe.
spl_autoload_register(function (string $classe): void {
    // Seules NOS classes nous concernent : leur nom commence par App\ (\\ dans le texte : un seul \)
    $prefixe = 'App\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;   // une autre classe (Dompdf\Dompdf…) : son propre chargeur s'en occupe
    }

    // Le nom donne le chemin, comme avec Composer (la règle PSR-4) :
    // App\Controller\EquipementController → src/Controller/EquipementController.php
    $relatif = substr($classe, strlen($prefixe));                        // Controller\EquipementController
    $chemin = __DIR__ . '/' . str_replace('\\', '/', $relatif) . '.php';  // les \ deviennent des /
    if (is_file($chemin)) {
        require $chemin;
    }
    // Fichier absent : PHP s'arrête sur « Class "App\…" not found », avec le nom à vérifier
});

// Les fonctions sans classe (e(), chargerEnv()…) : un seul fichier, chargé une fois pour toutes
require __DIR__ . '/helpers.php';