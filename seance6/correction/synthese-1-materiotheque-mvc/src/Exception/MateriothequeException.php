<?php
declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

// La « famille » de toutes les erreurs métier de la Matériothèque.
// abstract : on ne lance jamais cette exception directement, seulement ses enfants.
// Un seul catch (MateriothequeException $e) attrape tous les enfants.
abstract class MateriothequeException extends RuntimeException {}
