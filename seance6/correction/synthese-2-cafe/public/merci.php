<?php
declare(strict_types=1);

require __DIR__ . '/../inc/config.php';

$nom = $_SESSION['merci'] ?? null;    // posé par contact.php juste avant la redirection
unset($_SESSION['merci']);            // affiché une seule fois
$titre = 'Merci';
?>
<?php require __DIR__ . '/../inc/entete.php'; ?>

<?php if ($nom === null): ?>
  <h1>Merci</h1>
  <p><a href="contact.php">Écrire un message</a></p>
<?php else: ?>
  <h1>Merci <?= htmlspecialchars($nom) ?> !</h1>
  <p>Votre message est parti. Un accusé de réception vient d’être envoyé à votre adresse.</p>
<?php endif; ?>

<?php require __DIR__ . '/../inc/pied.php'; ?>
