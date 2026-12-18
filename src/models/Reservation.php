<?php

declare(strict_types=1);

namespace Bungalows;

class Reservation extends Model
{
    /**
     * Récupère toutes les réservations.
     */
    public static function toutes(): array
    {
        $sql = "
            SELECT r.*, b.nom AS bungalow
            FROM reservation r
            INNER JOIN bungalow b ON b.id = r.id_bungalow
            ORDER BY r.cree_le DESC
        ";

        return self::db()->query($sql)->fetchAll();
    }

    /**
     * Récupère une réservation par son identifiant.
     */
    public static function trouver(int $id): ?array
    {
        $sql = "
            SELECT r.*, b.nom AS bungalow
            FROM reservation r
            INNER JOIN bungalow b ON b.id = r.id_bungalow
            WHERE r.id = :id
        ";

        $requete = self::db()->prepare($sql);
        $requete->execute(['id' => $id]);

        return $requete->fetch() ?: null;
    }

    /**
     * Récupère les réservations d'un bungalow.
     */
    public static function parBungalow(int $idBungalow): array
    {
        $sql = "
            SELECT *
            FROM reservation
            WHERE id_bungalow = :id_bungalow
            ORDER BY arrivee
        ";

        $requete = self::db()->prepare($sql);
        $requete->execute(['id_bungalow' => $idBungalow]);

        return $requete->fetchAll();
    }

    /**
     * Vérifie si un bungalow est disponible sur une période.
     */
    public static function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationExclue = null
    ): bool {
        // Vérifier les fermetures.
        if (Fermeture::chevauche($idBungalow, $arrivee, $depart)) {
            return false;
        }

        // Vérifier les réservations confirmées.
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id_bungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee
        ";

        if ($idReservationExclue !== null) {
            $sql .= " AND id != :id_exclue";
        }

        $requete = self::db()->prepare($sql);

        $parametres = [
            'id_bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart
        ];

        if ($idReservationExclue !== null) {
            $parametres['id_exclue'] = $idReservationExclue;
        }

        $requete->execute($parametres);

        return (int) $requete->fetchColumn() === 0;
    }

    /**
     * Crée une réservation.
     *
     * Les montants doivent avoir été calculés et validés
     * par le service avant d'appeler cette méthode.
     */
    public static function creer(array $donnees): int
    {
        $sql = "
            INSERT INTO reservation (
                id_bungalow,
                nom_client,
                email,
                arrivee,
                depart,
                adultes,
                enfants,
                statut,
                net,
                taxe,
                verse,
                cree_le
            ) VALUES (
                :id_bungalow,
                :nom_client,
                :email,
                :arrivee,
                :depart,
                :adultes,
                :enfants,
                'CONFIRMEE',
                :net,
                :taxe,
                :verse,
                :cree_le
            )
        ";

        $requete = self::db()->prepare($sql);

        $requete->execute([
            'id_bungalow' => $donnees['id_bungalow'],
            'nom_client' => $donnees['nom_client'],
            'email' => $donnees['email'],
            'arrivee' => $donnees['arrivee'],
            'depart' => $donnees['depart'],
            'adultes' => $donnees['adultes'],
            'enfants' => $donnees['enfants'] ?? 0,
            'net' => $donnees['net'],
            'taxe' => $donnees['taxe'],
            'verse' => $donnees['verse'],
            'cree_le' => $donnees['cree_le'] ?? date('Y-m-d H:i:s')
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * Annule une réservation.
     */
    public static function annuler(
        int $id,
        int $penalite,
        int $remboursement
    ): bool {
        $sql = "
            UPDATE reservation
            SET statut = 'ANNULEE',
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :annulee_le
            WHERE id = :id
              AND statut = 'CONFIRMEE'
        ";

        $requete = self::db()->prepare($sql);

        return $requete->execute([
            'id' => $id,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'annulee_le' => date('Y-m-d H:i:s')
        ]);
    }
}