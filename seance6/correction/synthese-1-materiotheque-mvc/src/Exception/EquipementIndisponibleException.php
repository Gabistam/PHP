<?php
declare(strict_types=1);

namespace App\Exception;

// Lancée quand on veut sortir un équipement déjà sorti
class EquipementIndisponibleException extends MateriothequeException {}
