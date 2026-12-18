<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Models\Model;
use Bungalows\Services\ReservationService;

// Création d'une base de données en mémoire.
$db = Base::enMemoire();

// Insertion d'un bungalow de test.
$db->exec("
    INSERT INTO bungalow (id, nom, capacite, prix_base)
    VALUES (1, 'Vanille', 4, 180000)
");

// Utilisation de cette connexion pour les modèles.
Model::utiliserConnexion($db);

// Création du service.
$service = new ReservationService();

// Demande de réservation : exemple A.
$demande = [
    'id_bungalow' => 1,
    'nom_client' => 'Test',
    'email' => 'test@example.com',
    'arrivee' => '2027-02-04',
    'depart' => '2027-02-07',
    'adultes' => 2,
    'enfants' => 0
];

// Validation de la demande.
$resultat = $service->validerDemande(
    $demande,
    '2026-12-18'
);

// Affichage des résultats.
echo "=== TEST INTEGRATION RESERVATIONS ===\n";
echo "Réservable : " . ($resultat['reservable'] ? 'Oui' : 'Non') . "\n";
echo "Erreurs :\n";
print_r($resultat['erreurs']);

echo "\nNombre de nuits : " . ($resultat['nuits'] ?? 0) . "\n";
echo "Sous-total : " . ($resultat['sous_total'] ?? 0) . " Ar\n";

echo "\nDétail des nuits :\n";
print_r($resultat['detail']);