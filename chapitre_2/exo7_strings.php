<?php

$texte = " Bienvenue dans le cours PHP ";

// Suppression des espaces aux extrémités :
$texte = trim($texte);
echo $texte . "<br>";

// Comptage du nombre de caractères :
echo "Nombre de caractères: " . strlen($texte) . "<br>";

// Comptage du nombre de mots :
echo "Nombre de mots: " . str_word_count($texte) . "<br>";

// Conversion en majuscule et minuscule :
echo strtolower($texte) . "<br>";
echo strtoupper($texte) . "<br>";


// Recherche de la position:
echo strpos($texte, "PHP") . "<br>";

// Remplacement
$texte = str_replace("PHP", "JavaScript", $texte);
echo $texte . "<br>";

// Extraction de Bienvenue:
echo substr($texte, 0, 9) . "<br>";
