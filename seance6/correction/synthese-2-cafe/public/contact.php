<?php
declare(strict_types=1);

// Cette page affiche le formulaire (GET) ET le reçoit (POST).
require __DIR__ . '/../inc/config.php';
require __DIR__ . '/../inc/mail.php';

$sujets = ['reservation' => 'Réservation', 'privatisation' => 'Privatisation', 'autre' => 'Autre question'];
$saisie = ['nom' => '', 'email' => '', 'sujet' => 'reservation', 'message' => ''];   // le formulaire vide
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Lire ce qui a été envoyé, sans les espaces autour
    $saisie = [
        'nom' => trim($_POST['nom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'sujet' => $_POST['sujet'] ?? '',
        'message' => trim($_POST['message'] ?? ''),
    ];

    // 2. Vérifier chaque champ : un message d'erreur par champ refusé
    if ($saisie['nom'] === '' || mb_strlen($saisie['nom']) > 60) {
        $erreurs['nom'] = 'Indiquez votre nom (60 caractères au plus)';
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Indiquez une adresse email valide';
    }
    if (!array_key_exists($saisie['sujet'], $sujets)) {      // seulement une valeur de la liste
        $erreurs['sujet'] = 'Choisissez un sujet dans la liste';
    }
    if (mb_strlen($saisie['message']) < 10 || mb_strlen($saisie['message']) > 2000) {
        $erreurs['message'] = 'Écrivez un message de 10 à 2000 caractères';
    }

    // 3. Tout est bon : deux mails, puis la redirection vers « merci »
    if ($erreurs === []) {
        $sujet = $sujets[$saisie['sujet']];

        // Le mail pour le café ; « Répondre » écrira directement au visiteur
        $pourLeCafe = "Nom : {$saisie['nom']}\nEmail : {$saisie['email']}\nSujet : $sujet\n\n{$saisie['message']}";
        $envoye = envoyerMail(CAFE_EMAIL, "Nouveau message : $sujet", $pourLeCafe, $saisie['email']);

        if ($envoye) {
            // L'accusé de réception pour le visiteur : un texte FIXE, sans recopier son message
            $pourLeVisiteur = "Bonjour {$saisie['nom']},\n\nNous avons bien reçu votre message et nous vous répondrons rapidement.\n\n" . CAFE_NOM;
            envoyerMail($saisie['email'], 'Nous avons bien reçu votre message', $pourLeVisiteur);

            $_SESSION['merci'] = $saisie['nom'];
            header('Location: merci.php');     // Post/Redirect/Get : F5 ne renverra pas les mails
            exit;
        }
        $erreurs['envoi'] = 'Le message n’a pas pu partir. Réessayez dans un instant.';
    }
    http_response_code(422);   // la saisie est refusée : le formulaire est réaffiché, rempli
}

$titre = 'Nous écrire';
?>
<?php require __DIR__ . '/../inc/entete.php'; ?>

<h1>Nous écrire</h1>

<?php if (isset($erreurs['envoi'])): ?>
  <p class="alerte"><?= htmlspecialchars($erreurs['envoi']) ?></p>
<?php endif; ?>

<form method="post" action="contact.php" class="formulaire">
  <label for="nom">Votre nom</label>
  <input id="nom" name="nom" value="<?= htmlspecialchars($saisie['nom']) ?>">
  <?php if (isset($erreurs['nom'])): ?><p class="erreur"><?= $erreurs['nom'] ?></p><?php endif; ?>

  <label for="email">Votre email</label>
  <input id="email" name="email" type="email" value="<?= htmlspecialchars($saisie['email']) ?>">
  <?php if (isset($erreurs['email'])): ?><p class="erreur"><?= $erreurs['email'] ?></p><?php endif; ?>

  <label for="sujet">Sujet</label>
  <select id="sujet" name="sujet">
    <?php foreach ($sujets as $valeur => $texte): ?>
      <option value="<?= $valeur ?>" <?= $saisie['sujet'] === $valeur ? 'selected' : '' ?>><?= $texte ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($erreurs['sujet'])): ?><p class="erreur"><?= $erreurs['sujet'] ?></p><?php endif; ?>

  <label for="message">Votre message</label>
  <textarea id="message" name="message" rows="6"><?= htmlspecialchars($saisie['message']) ?></textarea>
  <?php if (isset($erreurs['message'])): ?><p class="erreur"><?= $erreurs['message'] ?></p><?php endif; ?>

  <p class="discret">Vos nom et email servent seulement à vous répondre ; ils ne sont pas conservés sur le site.</p>
  <button>Envoyer</button>
</form>

<?php require __DIR__ . '/../inc/pied.php'; ?>
