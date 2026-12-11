<?php
declare(strict_types=1);

// Les réglages du site, au même endroit. Ce fichier est chargé en haut de chaque page.

session_start();   // pour passer le prénom à la page « merci » après la redirection

const CAFE_NOM = 'Le Petit Café';
const CAFE_EMAIL = 'contact@petitcafe.test';           // qui reçoit les messages du formulaire
const CAFE_EXPEDITEUR = 'Le Petit Café <site@petitcafe.test>';   // l'adresse qui ENVOIE les mails du site
