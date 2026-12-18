<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\Models\ValidationDemande;

$validation = new ValidationDemande();

$erreurs = $validation->validerDates(
    '2027-02-30',
    '2027-03-05',
    '2027-01-01'
);

if (empty($erreurs)) {
    echo "Demande valide.";
} else {
    foreach ($erreurs as $erreur) {
        echo $erreur . PHP_EOL;
    }
}