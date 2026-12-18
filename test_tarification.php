<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\Tarification;
use Bungalows\Models\Model;
use Bungalows\Services\ReservationService;
use Bungalows\Base;

$tarification = new Tarification();

// ==========================================
// TEST R5 ET R6 : PRIX DES NUITS
// ==========================================

echo "--- TEST R5 ET R6 ---\n";

echo "04/02/2027 : "
    . $tarification->prixNuit(180000, '2027-02-04')
    . " Ar\n";

echo "05/02/2027 : "
    . $tarification->prixNuit(180000, '2027-02-05')
    . " Ar\n";

echo "16/07/2027 : "
    . $tarification->prixNuit(180000, '2027-07-16')
    . " Ar\n";

// ==========================================
// TEST R7 : DUREE MINIMALE
// ==========================================

echo "\n--- TEST R7 ---\n";

echo "24 au 27 décembre : "
    . $tarification->dureeMinimale('2027-12-24', '2027-12-27')
    . " nuits minimum\n";

echo "14 au 16 juillet : "
    . $tarification->dureeMinimale('2027-07-14', '2027-07-16')
    . " nuits minimum\n";

echo "20 au 23 décembre : "
    . $tarification->dureeMinimale('2027-12-20', '2027-12-23')
    . " nuits minimum\n";

// ==========================================
// TEST D'INTEGRATION R7 DANS LE SERVICE
// ==========================================

// Créer une base de données temporaire.
$db = Base::enMemoire();

// Insérer un bungalow pour le test.
$db->exec("
    INSERT INTO bungalow (id, nom, capacite, prix_base)
    VALUES (1, 'Vanille', 4, 180000)
");

// Utiliser cette connexion pour les modèles.
Model::utiliserConnexion($db);

// Créer le service de réservation.
$service = new ReservationService();

echo "\n--- TEST INTEGRATION R7 ---\n";

// Préparer une demande de réservation.
$demande = [
    'id_bungalow' => 1,
    'nom_client' => 'Test',
    'email' => 'test@example.com',
    'arrivee' => '2027-12-24',
    'depart' => '2027-12-27',
    'adultes' => 2,
    'enfants' => 0
];

// Vérifier la demande.
$resultat = $service->validerDemande(
    $demande,
    '2026-12-18'
);

// Afficher les erreurs.
print_r($resultat['erreurs']);

// ==========================================
// TEST CALCUL DES PRIX PAR NUIT
// ==========================================

echo "\n--- TEST CALCUL DES PRIX PAR NUIT ---\n";

$devis = $tarification->calculerPrixNuits(
    180000,
    '2027-02-04',
    '2027-02-07'
);

echo "Nombre de nuits : " . $devis['nuits'] . "\n";

foreach ($devis['detail'] as $ligne) {
    echo $ligne['date'] . " : "
        . number_format($ligne['prix'], 0, ',', ' ')
        . " Ar\n";
}

echo "Sous-total : "
    . number_format($devis['sous_total'], 0, ',', ' ')
    . " Ar\n";