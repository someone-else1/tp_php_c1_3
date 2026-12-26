<?php

// Tableau multi-multidimensionnel
$etudiants = [
    ['prenom' => "Moussa",
        'nom' => "DIOP",
        'notes' => [
            'php' => 15,
            'html/css' => 12,
            'algorithmique' => 14
        ]
    ],
    [
        'prenom' => "Fatou",
        'nom' => "SALL",
        'notes' => [
            'php' => 18,
            'html/css' => 16,
            'algorithmique' => 17
        ]
    ],
    [
        'prenom' => "Awa",
        'nom' => "NDIAYE",
        'notes' => [
            'php' => 8,
            'html/css' => 10,
            'algorithmique' => 9
        ]
    ],
    [
        'prenom' => "Aliou",
        'nom' => "BA",
        'notes' => [
            'php' => 12,
            'html/css' => 14,
            'algorithmique' => 11
        ]
    ],
    [
        'prenom' => "Mariama",
        'nom' => "FALL",
        'notes' => [
            'php' => 16,
            'html/css' => 15,
            'algorithmique' => 18
        ]
    ],
    [
        'prenom' => "Ibrahima",
        'nom' => "GUEYE",
        'notes' => [
            'php' => 6,
            'html/css' => 8,
            'algorithmique' => 10
        ]
    ]
];


// Fonction de calcul de la moyenne
function calculMoyenne(array $tableauNotes) :float {
    return (array_sum($tableauNotes) / count($tableauNotes));
}


// Fonction pour déterminer le statut de l'étudiant :
function determinerMention(array $tableauNotes) :string {
    $moyenneEtu = calculMoyenne($tableauNotes);

    if (16 <= $moyenneEtu && $moyenneEtu <= 20) {
        return "Très bien";
    } elseif (14 <= $moyenneEtu && $moyenneEtu < 16) {
        return "Bien";
    } elseif (12 <= $moyenneEtu && $moyenneEtu < 14) {
        return "Assez bien";
    } elseif (10 <= $moyenneEtu && $moyenneEtu < 12) {
        return "Passable";
    } elseif (0 <= $moyenneEtu && $moyenneEtu < 10) {
        return "Ajourné";
    } else {
        return "Note invalide";
    }
}

// Fonction pour déterminer le statut de l'étudiant
function determinerDecision(float $moyenne): string
{
    return $moyenne >= 10
        ?
        "Admis"
        :
        "Ajourné";
}
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>
            Gestion Scolaire
        </title>
    </head>
    <body>
        <?php
        $sommeMoyennes = 0;
        $nbAdmis = 0;
        $nbAjournes = 0;
        $meilleureMoyenne = -1;
        $meilleurEtudiant = '';
        ?>
        <table border="1">
            <thead>
                <th>
                   Etudiant
                </th>
                <th>
                    Php
                </th>
                <th>
                    Html/Css
                </th>
                <th>
                    Algorithmique
                </th>
                <th>
                    Moyenne
                </th>
                <th>
                    Mention
                </th>
                <th>
                    Statut
                </th>
            </thead>
            <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
                <?php
                $moyenne  = calculMoyenne($etudiant['notes']);
                $mention  = determinerMention($etudiant['notes']);
                $decision = determinerDecision($moyenne);
                $couleur  = ($decision === 'Admis') ? 'green' : 'red';
                $sommeMoyennes += $moyenne;
                if ($decision === 'Admis') {
                    $nbAdmis++;
                } else {
                    $nbAjournes++;
                }
                if ($moyenne > $meilleureMoyenne) {
                    $meilleureMoyenne = $moyenne;
                    $meilleurEtudiant = $etudiant['prenom'] . ' ' . $etudiant['nom'];
                }
                ?>
                <tr style="color: <?= $couleur ?>;">
                    <td><?= $etudiant['prenom'] . ' ' . $etudiant['nom'] ?></td>
                    <td><?= $etudiant['notes']['php'] ?></td>
                    <td><?= $etudiant['notes']['html/css'] ?></td>
                    <td><?= $etudiant['notes']['algorithmique'] ?></td>
                    <td><?= number_format($moyenne, 2) ?></td>
                    <td><?= $mention ?></td>
                    <td><?= $decision ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        $nbEtudiants = count($etudiants);
        $moyenneGenerale = $sommeMoyennes / $nbEtudiants;
        $tauxReussite = ($nbAdmis / $nbEtudiants) * 100;
        ?>
        <h2>Statistiques de la classe</h2>
        <ul>
            <li><strong>Moyenne générale :</strong> <?= number_format($moyenneGenerale, 2) ?> / 20</li>
            <li><strong>Meilleur étudiant :</strong> <?= $meilleurEtudiant ?> (<?= number_format($meilleureMoyenne, 2) ?> / 20)</li>
            <li><strong>Nombre d'admis :</strong> <?= $nbAdmis ?></li>
            <li><strong>Nombre d'ajournés :</strong> <?= $nbAjournes ?></li>
            <li><strong>Taux de réussite :</strong> <?= number_format($tauxReussite, 2) ?> %</li>
        </ul>
    </body>
</html>
