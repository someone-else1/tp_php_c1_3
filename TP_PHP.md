# <span style="color: cyan">DIALLO Mouhamadou Moustapha - TP PHP</span> 

### Creation du répertoire de travail
- Creation dans le terminal PHP Storm
![creation_folder_tp.png](captures/creation_folder_tp.png)

- Arborescence
![img.png](captures/arborescence.png)

## Chapitre 1

### Exercice 1: Questions de compréhension
1. PHP est l'acronyme de *PHP Hypertext Preprocessor*.
2. Pour un site **statique**, la structure HTML/CSS est celle définie depuis sa création,et est **immuable**. Tandis que pour un site **dynamique**, cette structure HTML/CSS peut être modifiée à tout moment (par l'utilisateur, un script automatisé côté serveur, ou suite à une interaction avec la BD …). 
3. Le code PHP s'exécute côté serveur
4. Le serveur Apache est .
5. Tous sont des fonctions d'affichage. Cependant, print ne prend qu'un seul argument et retourne toujours 1, tandis qu'echo peut prendre plusieurs arguments, séparés par une virgule, et ne reoutrne rien.
6. XAMPP ou WAMPP (ou encore Laragon) nous permettent de simuler un serveur sur notre propre machine, sachant, comme nous l'avons précisé tantot, que PHP s'exécute côté serveur. Il est ainsi possible de tester son code sans pour autant payer des frais de déploiement.
7. Tout à fait, PHP est bien sensible à la casse pour les variables.
8. Non, le navigateur (qui est un client et non un serveur), ne reçoit pas directement le code PHP.
   Le code source est d'abord interprété par le serveur web Apache, avant que le résultat ne soit envoyé au navigateur (Chrome, Safari, Opera, …) sous format HTML, CSS, JSON ou autres.

### Exercice 3 : Détection et correction des erreurs

- la variable devant stocker l'âge (2age), commence par un chiffre, ce qui est interdit dans la plupart des langages, dont PHP;
- oubli des guillemets pour lors de l'attribution de la valeur "Dakar" à la variable ville : "Dakar" sera donc considéré comme une variable, et nom un string, ce qui déclenchera une erreur du type "unknown variable Dakar" ;
- Les variables étant sensibles à la casse (nom et Nom), PHP affichera une erreur pour la ligne echo $Nom. Au passage, il y aura aussi une erreur pour echo $2age, comme nous l'avons indiqué précédemment. De même aussi, echo $ville ne s'exécutera pas, à cause de l'erreur déjà citée.
- Il y a un point-virgule oublié à la ligne "echo $prenom"
 

### Exercice 5 : Analyse d’un programme

- Résultat du programme : <br>
````terminaloutput
-> 15
-> 10
-> Resultat : 25
````
- Explication détaillée:
1. Affectation, respectivement, des valeurs 10 et 5, aux variables x et y ;
2. Puis x reçoit 15 (10 + 5), et y reçoit 10 (15 - 5) ;
3. Ensuite le résultat de leur addition, 25 (15 + 10) est affiché.

## Chapitre 2

### Exercice 6 : Types de données
- a est un int
- b est un string
- c est un float
- d est un booleen
- e est un null
- f est un tableau
- g est un booleen
- h est un string
  - Différence entre $a == $b
     et $a === $b : <br> "==" est une comparaison souple, c'est-à-dire qu'elle ne compare uniquement que les valeurs, en effectuant parfois d'abord une conversion de type (ex : 25 == "25" renverrait true). "===" quant à lui est un comparateur strict. Il compare la **valeur** et le **type** (ex : 25 === "25" renverrait cette fois-ci false).

### Exercice 8: Opérateurs et expressions
Résultat des deux programmes, sans leur exécution : <br>
- le premier programme retournera :
````terminaloutput
-> 22
-> 12
-> 85
-> 3.4
-> 2
````
- le deuxième programme retournera :
````terminaloutput
-> 571020
````

## Chapitre 3
### Exercice 20 — Débogage des fonctions et tableaux

Les erreurs:
- erreur au niveau de la condition, dans la boucle ( i strictement inférieur à count($notes) au lieu de i inférieur ou égal à count($notes) ).
- erreur de logique dans le calcul de la somme. Mettre += $note[$i] au lieu de = note[$i] seulement. <br>
  Sachant que dans cet exemple précis, on ne veut pas juste afficher la moyenne, mais plutôt l'utiliser pour vérifier une condition, il serait plus judicieux d'utiliser un return (on retourne donc la moyenne).

