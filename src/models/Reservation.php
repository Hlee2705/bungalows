<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\dto\ReservationDto;

class Reservation extends Model
{
    public static function findAll(): array
    {
        $sql = "SELECT * FROM reservation ORDER BY id DESC";

        $requete = self::db()->query($sql);

        $dataList = $requete->fetchAll();

        return ReservationDto::fromArrayList($dataList);
    }

    public static function findById(int $id): ?ReservationDto
    {
        $sql = "SELECT * FROM reservation WHERE id = ?";

        $requete = self::db()->prepare($sql);
        $requete->execute([$id]);

        $data = $requete->fetch();

        return $data
            ? ReservationDto::fromArray($data)
            : null;
    }

    public static function findAllApresArrivee(string $arrivee): array
    {
        $sql = "
            SELECT *
            FROM reservation
            WHERE depart > ?
              AND statut = 'CONFIRMEE'
        ";

        $requete = self::db()->prepare($sql);
        $requete->execute([$arrivee]);

        return ReservationDto::fromArrayList($requete->fetchAll());
    }

    /**
     * Compte les réservations et les fermetures qui chevauchent une période.
     *
     * Une réservation peut être ignorée grâce à son identifiant.
     */
    public static function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnorer = null
    ): int {

        // Première recherche : les réservations confirmées.
        $sqlReservations = "
            SELECT id
            FROM reservation
            WHERE id_bungalow = :idBungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee
        ";

        $parametres = [
            ':idBungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
            ':idBungalowFermeture' => $idBungalow,
            ':departFermeture' => $depart,
            ':arriveeFermeture' => $arrivee
        ];

        // Ignorer une réservation précise si un identifiant est fourni.
        if ($idReservationIgnorer !== null) {
            $sqlReservations .= " AND id <> :idReservationIgnorer";
            $parametres[':idReservationIgnorer'] = $idReservationIgnorer;
        }

        // Deuxième recherche : les périodes de fermeture.
        $sqlFermetures = "
            SELECT id
            FROM fermeture
            WHERE id_bungalow = :idBungalowFermeture
              AND debut < :departFermeture
              AND fin > :arriveeFermeture
        ";

        // Une seule requête SQL pour compter les deux types de conflits.
        $sql = "
            SELECT COUNT(*)
            FROM (
                {$sqlReservations}
                UNION ALL
                {$sqlFermetures}
            ) AS conflits
        ";

        $requete = self::db()->prepare($sql);
        $requete->execute($parametres);

        return (int) $requete->fetchColumn();
    }

    public static function compterSejoursTermines(
        string $email,
        string $dateDuJour
    ): int {
        $requete = self::db()->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE LOWER(TRIM(email)) = LOWER(TRIM(?))
             AND statut = 'CONFIRMEE'
             AND depart <= ?"
        );

        $requete->execute([$email, $dateDuJour]);

        return (int) $requete->fetchColumn();
    }
}
