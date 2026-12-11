<?php
declare(strict_types=1);

// Composer a fabriqué ce fichier : il charge nos classes à la demande (PSR-4)
require __DIR__ . '/vendor/autoload.php';

use App\Entity\{Emprunteur, Micro, Ordinateur, Videoprojecteur};
use App\Exception\MateriothequeException;
use App\Service\RegistrePrets;

$pc = new Ordinateur('PC-01', 'Portable Dell', 'Linux');
$pc2 = new Ordinateur('PC-02', 'MacBook Air', 'macOS');
$vp = new Videoprojecteur('VP-03', 'Epson EB', 3300);
$micro = new Micro('MIC-07', 'Shure SM58', false);
$lea = new Emprunteur('Léa Martin', 'lea.martin@campus.fr');
$tom = new Emprunteur('Tom Durand', 'tom.durand@campus.fr');

$registre = new RegistrePrets();
$debut = new DateTimeImmutable('today');

// Chaque demande : [équipement, emprunteur]
$demandes = [[$pc, $lea], [$pc, $tom], [$vp, $lea], [$micro, $lea], [$pc2, $lea]];

foreach ($demandes as [$equipement, $emprunteur]) {
    try {
        $registre->preter($equipement, $emprunteur, $debut);
        echo "OK : {$equipement->decrire()} → {$emprunteur->getNom()}" . PHP_EOL;
    } catch (MateriothequeException $e) {
        // Toutes les erreurs métier (indisponible, limite atteinte) arrivent ici
        echo 'Refusé : ' . $e->getMessage() . PHP_EOL;
    }
}
