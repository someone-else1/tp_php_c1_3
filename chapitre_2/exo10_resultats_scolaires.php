<?php

$moyenne = 14.0;

if (16 <= $moyenne && $moyenne <= 20) {
    echo "Très bien";
} elseif (14 <= $moyenne && $moyenne < 16) {
    echo "Bien";
} elseif (12 <= $moyenne && $moyenne < 14) {
    echo "Assez bien";
} elseif (10 <= $moyenne && $moyenne < 12) {
    echo "Passable";
} elseif (0 <= $moyenne && $moyenne < 10) {
    echo "Ajourné";
} else {
    echo "Note invalide";
}