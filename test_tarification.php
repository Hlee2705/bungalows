<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\Tarification;

$tarification = new Tarification();

// Test R5 et R6 : prix des nuits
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

// Test R7 : durée minimale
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