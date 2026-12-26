<?php

$notes = array(
    "Moussa" => 14,
    "Fatou" => 17,
    "Awa" => 9,
    "Aliou" => 12,
    "Mariama" => 17
);

// Note et décision de chaque étudiant
foreach ($notes as $nomEtu => $noteEtu) {
    echo "<b style='color: darkblue'>Nom</b> : $nomEtu";
    echo " - ";
    echo "<b style='color: darkblue'>Note</b> : $noteEtu";
    echo " - ";

    if ($noteEtu < 10) {
        echo "<b style='color: darkblue'>Statut</b> : Ajourné";
    } else {
        echo "<b style='color: darkblue'>Statut</b> : Admis";
    }
    echo "<br>";
    echo "<br>";

}

// Calcul moyenne générale :
$moyenneGenerale = array_sum($notes) / count($notes);
echo "<b STYLE='color: darkblue'>Moyenne Generale</b> : " . $moyenneGenerale;
echo "<br>";

// Meilleurs étudiants
$meilleureNote = max($notes);

echo "<b style='color: darkblue'>Meilleur(es) étudiant(es)</b> : ";
foreach ($notes as $nomEtu => $noteEtu) {
    if ($noteEtu >= $meilleureNote) {
        echo $nomEtu . " - ";
    }
}