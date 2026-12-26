<?php

$groupe1 = array("Moussa", "Fatou", "Awa");
$groupe2 = array("Aliou", "Ibrahima", "Mariama");

// Fusion des deux groupes
$groupe3 = array_merge($groupe1, $groupe2);

// Tri des noms par ordre alphabétique (tableau résultant de la fusion) :
sort($groupe3);

// Vérification de la présence de "Fatou" dans le tableau :
echo "Occurrences de 'Fatou' dans le tableau fusionné: " . in_array("Fatou", $groupe3);
echo "<br>";

// Nombre d'étudiants
echo "Nombre d'étudiants : " . sizeof($groupe3);
echo "<br>";

// Transformation du tableau en string :
$grp3str = implode(", ", $groupe3);
echo "Les étudiants sont : " . $grp3str;
echo "<br>";


// Regénération du tableau à partir de la chaîne :
$groupe3 = explode(",", $grp3str);
//var_dump($groupe3);