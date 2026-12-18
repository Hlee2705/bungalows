<?php

declare(strict_types=1);

namespace Bungalows\Models;

class Bungalow extends Model
{
    public static function getPrixBase(int $id): ?int
    {
        $requete = self::db()->prepare(
            'SELECT prix_base FROM bungalow WHERE id = ?'
        );

        $requete->execute([$id]);

        $prix = $requete->fetchColumn();

        return $prix !== false ? (int) $prix : null;
    }
}
