<?php

$choix = 4;
$x = 0.0;
$y = 0.0;

switch ($choix) {
    case 1:
        echo $x . " + " . $y . " = " . ($x + $y);
        break;

    case 2:
        echo $x . " - " . $y . " = " . ($x - $y);
        break;

    case 3:
        echo $x . " x " . $y . " = " . ($x * $y);
        break;

    case 4:
        if ($y == 0) {
            echo "Erreur: Division by zero.";
        } else {
            echo $x . " / " . $y . " = " . ($x / $y);
        }
        break;

    default:
        echo "Option Invalide";
}