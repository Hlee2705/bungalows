<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
use PDO;

abstract class Model
{
    protected static ?PDO $connexion = null;

    /**
     * Récupère la connexion à la base de données.
     */
    protected static function db(): PDO
    {
        if (self::$connexion === null) {
            self::$connexion = Base::ouvrir();
        }

        return self::$connexion;
    }

    /**
     * Permet d'injecter une connexion, notamment pour les tests.
     */
    public static function utiliserConnexion(PDO $db): void
    {
        self::$connexion = $db;
    }
}
