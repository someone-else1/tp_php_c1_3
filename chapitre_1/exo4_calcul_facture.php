<?php

$nombreOrdinateurs = 3;
$prixUnitaire = 250000;
$remise = 10;

$montantTotal = $nombreOrdinateurs * $prixUnitaire;
//$montantTotal = number_format($montantTotal, 0, '', ' ');

$montantNet = $montantTotal - (($montantTotal * $remise) / 100);

echo "Montant total: <b>$montantTotal F CFA</b><br>";
echo "Remise: <b>$remise%</b><br>";
echo "Net à payer : <b>$montantNet F CFA</b>";