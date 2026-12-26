<?php

$age = 36;
$possedeDiplome = true;
$anneesExp = 12;

if (($age >= 18 && $age <= 35) && ($possedeDiplome) && ($anneesExp >= 2)) {
    echo "Vous êtes admissible!";
} else {
    echo "Vous n'êtes pas admissible!";
}