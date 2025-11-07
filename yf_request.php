<?php
// $url = "https://query1.finance.yahoo.com/v8/finance/chart/MRN.PA";
// $content = file_get_contents($url);

// echo "CONTENT=";
// var_dump( $content );

    // URL pour obtenir les informations d'entreprise
    $symbole = "MRN.PA";
    $url_company = "https://query2.finance.yahoo.com/v10/finance/quoteSummary/$symbole?modules=financialData";

    //https://query2.finance.yahoo.com/v10/finance/quoteSummary/MRN.PA?modules=financialData
 "    https://query1.finance.yahoo.com/v10/finance/quoteSummary/$symbole?modules=financialData";


function obtenirDonneesFinancieres($symbole) {
   // $data = obtenirDonneesYahooFinance($symbole);
    $sdata = file_get_contents("MRN.PA.json");
    //print_r($sdata); die("pause");
    $data = json_decode($sdata,true);
    //echo "data[chart][result]: \r\n"; var_dump($data['chart']['result'] );

    // if (isset($data['chart']['result'])) {
    //     $resultat = $data['chart']['result'][0];

    //     // Extraire les données financières
    //     $chiffre_affaires = $resultat['metrics']['totalRevenue'] ?? 'Données non disponibles';
    //     $benefice_net = $resultat['metrics']['netIncome'] ?? 'Données non disponibles';
    //     $bpa = $resultat['metrics']['eps'] ?? 'Données non disponibles';

    //     // Afficher les résultats
    //     echo "Données financières pour $symbole :\n";
    //     echo "Chiffre d'affaires : $chiffre_affaires\n";
    //     echo "Bénéfice net : $benefice_net\n";
    //     echo "BPA : $bpa\n";
    // } else {
    //     echo "Aucune donnée trouvée pour le symbole : $symbole";
    // }


     // Vérifier si le résultat est disponible
    if (isset($data['chart']['result'][0]['meta'])) {
        $resultat = $data['chart']['result'][0]['meta'];

        // Extraire les données financières
        $symbol = $resultat['symbol'] ?? 'Données non disponibles';
        $prix = $resultat['regularMarketPrice'] ?? 'Données non disponibles';
        $benefice_net = $resultat['previousClose'] ?? 'Données non disponibles';
        $volume = $resultat['regularMarketVolume'] ?? 'Données non disponibles';

        // Afficher les résultats
        echo "Données financières pour $symbole :\n";
        echo "Symbole : $symbol\n";
        echo "Prix du marché : $prix\n";
        echo "Bénéfice net (précédent) : $benefice_net\n";
        echo "Volume du marché : $volume\n";
    } else {
        echo "Aucune donnée trouvée pour le symbole : $symbole";
    }
}


obtenirDonneesFinancieres("");











// function obtenirStatsYahooFinance($symbole) {
//     // URL pour obtenir les statistiques financières
//     $url = "https://query1.finance.yahoo.com/v10/finance/quoteSummary/$symbole?modules=financialData";

//     // Initialiser cURL
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $url);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
//     // Exécuter la requête
//     $reponse = curl_exec($ch);
    
//     // Vérifier les erreurs
//     if (curl_errno($ch)) {
//         echo 'Erreur : ' . curl_error($ch);
//     }

//     // Fermer cURL
//     curl_close($ch);
    
//     return json_decode($reponse, true);
// }

// function afficherStats($symbole) {
//     $data = obtenirStatsYahooFinance($symbole);

//     if (isset($data['quoteSummary']['result'][0]['financialData'])) {
//         $finData = $data['quoteSummary']['result'][0]['financialData'];

//         // Extraire les données financières
//         $chiffre_affaires = $finData['totalRevenue']['raw'] ?? 'Données non disponibles';
//         $benefice_net = $finData['netIncome']['raw'] ?? 'Données non disponibles';
//         $bpa = $finData['earningsPerShare']['raw'] ?? 'Données non disponibles';
        
//         // Afficher les résultats
//         echo "Données financières pour $symbole :\n";
//         echo "Chiffre d'affaires : " . number_format($chiffre_affaires/1e6, 2) . " M€\n";
//         echo "Bénéfice net : " . number_format($benefice_net/1e6, 2) . " M€\n";
//         echo "BPA (Bénéfice par action) : $bpa\n";
//     } else {
//         echo "Aucune donnée disponible pour le symbole : $symbole";
//     }
// }

// // Exemple d'utilisation
// $symbole = 'ALFOU.PA';  // Remplacer par le symbole désiré
// afficherStats($symbole)
?>