# Journal de bord individuel

**Nom et prénom :** RAHARISON Andrianina Omentsoa Yoann
**Numéro étudiant :** ETU4136
**Binôme avec :** RANDRIANASOLO Nomena Valisoa (ETU3949)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h50 | 1 | creation d'une fonction pour avoir la liste des dates qui se chevauchent | b18c77b | - | - |
| 2 | 18/12 12:49| 1 | creation d'une classe DTO pour Reservation | 11b71c1 | - | - |
| 3 | 18/12 12:53 | 1 | creation de deux fonctions, mapping pour une ligne sql et un autre mapping pour un tableau de lignes | dd71284 | - | - |
| 4 | 18/12 13:00 | 1 | creation des fonctions FindAll et FindById dans le model Reservation qui utilise les fonctions de mapping des dto pour avoir une structure plus propre | 6a2328d | - | - |
| 5 | 18/12 13:23 | 1 | Regler les problemes de namespaces et les absences d'imports Reservation | 6caf8bd | - | - |
| 6 | 18/12 13:34 | 1 | Creer une fonction pour avoir la liste des reservations dont la date de depart sont superieurs a la date d'arrivee | 8a9986b | - | - |
| 7 | 18/12 13:40 | 1 | Creer une fonction pour verifier si une periode chevauche une reservation | 2c7bf68 | - | - |
| 8 | 18/12 14:35 | 1 | Creer une fonction pour compter les conflits dans Model et remplacer le contenu de la fonction dateDisponible de ReservationService | 9fcadba | - | - |
| 9 | 18/12 14:45 | 1 | Ajuster les fonctions compterConflits et dateDisponible pour supporter une modification | 56d440f | - | - |
| 10 | 18/12 16:04 | 2 | Creer une classe unique pour stocker la configuration des remises sous forme de constante avec ses fonctions | d5f3e25 | - | - |
| 11 | 18/12 16:08 | 2 | Renomer le fichier RemiseConfig en RemiseConfiguration | 8cef0aa | - | - |
| 12 | 18/12 16:17 | 2 | Creer un model Bungalow et ajouter une fonction pour avoir le prix base | fd24391 | - | - |
| 13 | 18/12 16:27 | 2 | Appeler la fonction pour avoir la remise et la fonction pour avoir le prix de base dans ValiderDemande() et retourner les valeurs et les libelles | ae7c911 | - | - |
| 14 | 18/12 16:35 | 2 | Ajouter de nouvelles constantes dans RemiseConfiguration et ajouter une fonction pour avoir une remise selon le nombre de sejour | 5a457ac | - | - |
| 15 | 18/12 16:44 | 2 | Creer une fonction pour compter le nombre de sejour termine par un client | d93b125 | - | - |
| 16 | | | | | | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 421fff1dfcdfc273c22c4e3018086d6ac303e8fb |
| 2 | `niveau-2` | f63067054a727c75fa256f137fe74424c7870c41 |
| 3 | `niveau-3` | |
