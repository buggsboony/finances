#!/bin/env php
<?php

function obtenirDonneesYahooFinance($symbole) {
    // URL de l'API de Yahoo Finance
    $url = "https://query1.finance.yahoo.com/v8/finance/chart/$symbole";

    // Initialiser cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Exécuter la requête
    $reponse = curl_exec($ch);

    // Vérifier les erreurs
    if (curl_errno($ch)) {
        echo 'Erreur : ' . curl_error($ch);
    }

    // Fermer cURL
    curl_close($ch);

    $decoded = json_decode($reponse, true);
    echo "response : "; var_dump($reponse);
    return $decoded;
}

// Exemple de symboles
$symbole = 'MRN.PA';
$data = obtenirDonneesYahooFinance($symbole);

// Afficher les données
if (isset($data['chart']['result'])) {
    print_r($data['chart']['result']);
} else {
    echo "Aucune donnée trouvée pour le symbole : $symbole";
}
?>
