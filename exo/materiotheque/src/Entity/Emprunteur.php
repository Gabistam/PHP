<?php
declare(strict_types=1);                 // PHP refuse les mauvais types au lieu de les convertir

namespace App\Entity;                    // le dossier src/Entity correspond à App\Entity

use InvalidArgumentException;            // classe d'exception fournie par PHP
use LogicException;

class Emprunteur
{
    private ?int $id = null;             // NOUVEAU : le numéro en base
    private string $email;               // private : modifiable seulement par les méthodes ci-dessous

    // Constructeur promu : « private string $nom » déclare la propriété ET la remplit
    public function __construct(private string $nom, string $email)
    {
        $this->changerEmail($email);     // on passe par la méthode qui vérifie l'email
    }

    public function getId(): ?int { return $this->id; }

    // Même principe que pour Equipement : un seul numéro par objet
    public function attribuerId(int $id): void
    {
        if ($this->id !== null) {
            throw new LogicException("{$this->nom} a déjà l'identifiant {$this->id}");
        }
        $this->id = $id;
    }

    public function getNom(): string { return $this->nom; }
    public function getEmail(): string { return $this->email; }

    // Encapsulation : un email invalide ne peut jamais entrer dans l'objet
    public function changerEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide : $email");
        }
        $this->email = strtolower($email);   // rangé en minuscules : Lea@ et lea@ sont la même personne
    }
}
