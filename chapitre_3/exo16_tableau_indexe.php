<?php

$notes = array(12, 8, 15, 17, 9, 14, 10, 6);

// Affichage de toutes les notes :
echo "Les notes sont : ";
foreach ($notes as $noteConcernee) {
    echo "<strong style='color: blue'>$noteConcernee</strong>" . " - ";
}
echo "<br>";

// Calcul de la somme
$sommeNotes  = 0.0;
for ($i = 0; $i < count($notes); $i++) {
    $sommeNotes += $notes[$i];
}
echo "Somme des notes : " . "<b style='color: blue; font-family: Tahoma,ui-monospace'>$sommeNotes</b>" . "<br>";


// Calcul de la moyenne
$moyenneNotes = $sommeNotes / count($notes);
echo "Moyenne des notes : " . "<b style='color: blue; font-family: Tahoma,ui-sans-serif'>$moyenneNotes</b>" . "<br>";

// Maximum et minimum
$max = $notes[0];
$min = $notes[0];

for ($i = 1; $i < count($notes); $i++) {
    if ($notes[$i] > $max) {
        $max = $notes[$i];
    }
    if ($notes[$i] < $min) {
        $min = $notes[$i];
    }
}

echo "Minimum: " . "<b style='color: blue; font-family: Tahoma,ui-sans-serif'>$min</b>" . "<br>";
echo "Maximum: " . "<b style='color: blue; font-family: Tahoma,ui-sans-serif'>$max</b>" . "<br>";


// Décompte Admis et Ajournés :
$compteurAdmis = 0;
$compteurAjournes = 0;
for ($i = 0; $i < count($notes); $i++) {
    if ($notes[$i] >= 10) {
        $compteurAdmis++;
    } else {
        $compteurAjournes++;
    }
}

echo "Admis : " . "<b style='color: blue; font-family: Tahoma,ui-sans-serif'>$compteurAdmis</b>" . "<br>";
echo "Ajourne : " . "<b style='color: blue; font-family: Tahoma,ui-sans-serif'>$compteurAjournes</b>" . "<br>";


// Triage : Croissant et Décroissant
sort($notes);
echo "Notes dans l'ordre croissant: ";
for ($i = 0; $i < count($notes); $i++) {
    echo "<strong style='color: blue'>$notes[$i]</strong>" . " - ";
}
echo "<br>";

rsort($notes);
echo "Notes dans l'ordre croissant: ";
for ($i = 0; $i < count($notes); $i++) {
    echo "<strong style='color: blue'>$notes[$i]</strong>" . " - ";
}
echo "<br>";