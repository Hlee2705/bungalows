# Journal d'usage de l'IA individuel

**Nom et prénom :** RANDRIANASOLO Andrianirina Nomena Valisoa
**Numéro étudiant :** ETU3949
**Binôme avec :** RAHARISON Andrianina Omentsoa Yoann (ETU4136)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 18/12/2026 14:12 | ChatGPT | Créer la méthode `validerDemande()` dans le service. | Gardée et adaptée | J'ai intégré les validations des dates, de la capacité, du nombre d'adultes et de la durée. | Relecture du code et tests des validations précédentes. | `14390ac` |
| 2 | 18/12/2026 14:57 | ChatGPT | Vérifier les conflits entre réservations et fermetures. | Modifiée | J'ai adapté la requête SQL pour prendre en compte les réservations confirmées et les périodes de fermeture. | Vérification des conditions de chevauchement dans la requête. | `ded2f8c` |
| 3 | 18/12/2026 15:00 | ChatGPT | Intégrer la vérification de disponibilité dans le service. | Gardée | J'ai ajouté l'appel à `dateDisponible()` dans `validerDemande()`. | Relecture de l'intégration. | `ab3f366` |
| 4 | 18/12/2026 15:25 | ChatGPT | Ajouter la route `POST /devis`. | Gardée et adaptée | J'ai relié le formulaire au service pour afficher les erreurs ou confirmer que la demande est acceptable. | Vérification de la route et test du formulaire à effectuer. | `17abcd3` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
