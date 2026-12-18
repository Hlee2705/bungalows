<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\ValidationDemande;

$validation = new ValidationDemande();

echo PHP_EOL . "--- TEST R4 ---" . PHP_EOL;

// Test 1 : aucun adulte
$erreurs = $validation->validerAdultes(0);

if (empty($erreurs)) {
    echo "Erreur : aucun adulte n'a été détecté." . PHP_EOL;
} else {
    echo $erreurs[0] . PHP_EOL;
}

// Test 2 : un adulte
$erreurs = $validation->validerAdultes(1);

if (empty($erreurs)) {
    echo "Nombre d'adultes valide." . PHP_EOL;
} else {
    echo $erreurs[0] . PHP_EOL;
}

// Test 3 : séjour de 31 nuits
$erreurs = $validation->validerDuree(
    '2027-01-01',
    '2027-02-01'
);

if (empty($erreurs)) {
    echo "Erreur : le séjour de 31 nuits a été accepté." . PHP_EOL;
} else {
    echo $erreurs[0] . PHP_EOL;
}

// Test 4 : séjour de 30 nuits
$erreurs = $validation->validerDuree(
    '2027-01-01',
    '2027-01-31'
);

if (empty($erreurs)) {
    echo "Durée du séjour valide : 30 nuits." . PHP_EOL;
} else {
    echo $erreurs[0] . PHP_EOL;
}