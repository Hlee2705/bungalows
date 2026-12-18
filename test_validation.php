<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\ValidationDemande;

$validation = new ValidationDemande();

echo "\n--- TEST R3 ---\n";

$erreurs = $validation->validerCapacite(
    adultes: 2,
    enfants: 3,
    capacite: 4
);

if (empty($erreurs)) {
    echo "Capacité respectée.\n";
} else {
    foreach ($erreurs as $erreur) {
        echo $erreur . "\n";
    }
}