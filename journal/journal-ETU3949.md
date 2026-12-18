# Journal de bord individuel

**Nom et prénom :** RANDRIANASOLO Andrianirina Nomena Valisoa
**Numéro étudiant :** ETU3949
**Binôme avec :** RAHARISON Andrianina Omentsoa Yoann (ETU4136)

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
| 1 | 18/12/2026, 11:27 | 1 | creer les journaux prerequis | `0e26efe` | | 
| 2 | 18/12/2026, 12:57 | 1 | adapter model par rapport au namespace | `42690f9` | | |
| 3 | 18/12/2026, 13:00 | 1 | creer la methode validerDates() dans la classe ValidationDemande et tester la fonction | `1bb0334` | | |
| 4 | 18/12/2026, 13:17 | 1 | creer la methode validerCapacite() dans la classe ValidationDemande qui permet de verifier la capaccite d'un bungalow et tester la fonction | `4c68a6f` | tester avec test_validation | |
| 5 | 18/12/2026, 13:25 | 1 | creer la methode validerAdultes() et validerDuree() dans la classe ValidationDemande qui verifier la presence d'un adulte pour le sejour et l'autre qui verifie que les nuits ne depasse pas la limte 30 et tester les deux fonctions | `f1a2a25` | test avec test_validation.php | |
| 6 | 18/12/2026, 14:12 | 1 | creer la methode de service validerDemande dans la classe ReservationService | `14390ac` | | |
| 7 | 18/12/2026, 14:57 | 1 | modifier reservation.php pour qu'elle detecte les fermetures | `ded2f8c` | | |
| 8 | 18/12/2026, 15:00 | 1 | appeler dateDisponible dans la methode validerDemande | `ab3f366` | | |
| 9 | 18/12/2026, 15:25 | 1 | ajouter la route POST /devis dans index.php et tester | `17abcd3` | | |
| 10 | 18/12/2026, 16:09 | creation de la classe Tarification avec les 3 methodes : pourcentageSaison, prixNuit et dureeMinimale | `a170067` | | |
| 11 | 18/12/2026, 16:17 | integrer le controle le controle minimale dans validerDemande de ReservationService | `1315c0e` | | |
| 12 | 18/12/2026, 16:35 | ajouter une methode qui calcule le prix Nuits dans Tarification | `bf47c34` | | |
| 13 | 18/12/2026, 16:40 | recuperer le prix de base en plus de la capacite du bungalow | `331afdf` | | |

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
