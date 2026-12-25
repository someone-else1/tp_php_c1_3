<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Etudiant</title>
</head>
    <body>
        <?php
            $prenom = "Moussa";
            $nom = "DIOP";
            $age = 22;
            $formation = "Informatique";
            $ville = "Dakar";

            // Utilisation de la concaténation
            print "Information de l'étudiant " . $prenom . "<br>";
            echo "<ul>
                    <li><b>Nom: </b><span style='font-family: Arial, serif; color: blue'>$nom</span></li>
                    <li><b>Prénom: </b><span style='font-family: Arial, serif; color: blue'>$prenom</span></li>
                    <li><b>Age:</b><span style='font-family: Arial, serif; color: blue'>$age</span></li>
                    <li><b>Formation:</b><span style='font-family: Arial, serif; color: blue'>$formation</span></li>
                    <li><b>Ville:</b><span style='font-family: Arial, serif; color: blue'>$ville</span></li>
                </ul>";
        ?>
    </body>
</html>