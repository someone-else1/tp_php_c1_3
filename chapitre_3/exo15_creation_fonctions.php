<?php

// Fonction d'addition
function addition($a, $b): float
{
    echo "Somme de $a + $b : " . ($a + $b);
    return floatval($a + $b);
}
// addition(2, 3);

// Fonction pour déterminer le maximum
function maximum($a, $b): float {
    if ($a > $b) {
        $max = $a;
        echo "max: " . $max;
        return floatval($max);
    } elseif ($b > $a) {
        $max = $b;
        echo "max: " . $max;
        return floatval($max);
    } else {
        echo "Il y a égalité";
        return floatval($a);
    }
}
//maximum(3, 3);

// Fonction pour déterminer la parité :
function estPair($nombre): bool{
    return ($nombre % 2)  === 0;
}

//var_dump(estPair(4));

// Fonction de calcul de la moyenne
function calculerMoyenne($x, $y, $z): float{
    return ($x + $y + $z) / 3;
}

// var_dump(calculerMoyenne(1, 2, 4));


// Fonction pour saluer
function saluer($nom = "Étudiant") {
    echo "Bonjour $nom";
}
//var_dump(saluer("Benoît"));