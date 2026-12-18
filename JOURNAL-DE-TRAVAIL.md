# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 Groupe B |
| Date du TD | 15/12/2026 |
| Dépôt Git (URL) | https://github.com/HenintsoaMisaina/ecommerce-20261215 |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAZAFIMANDIMBY | Walker | ETU004789 | walker.razafimandimby@gmail.com | walkerrazafimandimby-afk |
| 2 | ROBSON RADO | Henintsoa Misaina | ETU004848 | robsonmisaina@gmail.com | HenintsoaMisaina |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | | | | |
| 1 | Table `categorie`, menu issu de la base | | | | |
| 2 | Table `produit`, liste des produits d'une catégorie | | | | |
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
| 15/12/2026 | 15:10 | ~19:00 | Henintsoa Misaina | 0 | Initalisation de l'espace de travail | app/views/*, app/config, app/middlewares | 7225e158eece83e45efdbbb0f88591957885ab91, 40ef38180fb8eebfadeda5e8bbfc3fcbcb329a4a | OK |
| 15/12/2026 | 15:50 | 18:14 | Walker Razafimandimby | 1 |Création de la base de donnée, catégories, fonction liste_categories() | app/models/categories.php, data/*, shop.db | 51161433862891df4844575bbf7537a84c3874a1, 51161433862891df4844575bbf7537a84c3874a1 | partiel |  
| 17/12/2026 | 22:50 | 23:30 |  HenintsoaMisaina| 2 | Création du table produits , fonction produits_par_catégorie , vue : list.php , model :produits.php  | schema.sql , index.php (pour route) | 5a7024c | OK |
| 17/12/2026 | 23:10 | 00:10 | Walker Razafimandimby | 3 | fonction fiche produits , adaptation de la page single-product.html , fix bug chemin image | index.php  ,footeer , header, layout , models/produits.php  | 92da52e | OK |
| 18/12/2026 | 00:20 | 09:00 | HenintsoaMisaina | 4 | création de tout le back office admin : list produtis , ajout produits , création de fonciton d'ajout | models/produits , index.php   | fdbee14 | OK |
| 18/12/2026 | 09:10 | 12:45 | Walker Razafimandimby | 4 | ajout de la fonction d'update de produit, sans changement et réupload de photo de produit | admin/*, index.php | 23f738b | OK |
---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15:50
- **Auteur :** Walker Razafimandimby
- **Outil et modèle :** Gemini
- **Étape concernée :** Etape 1: catégories
- **Objectif visé :** Comment utiliser les fichiers .sql et .db, et savoir les différencier

**Prompt envoyé :**

```text
Qu est ce qu on met dans data/shop.db dans un projet flight et qu est ce qu on met dans un schema.sql, je suis sur sqlite
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> schema.sql est un script SQL qui définit la structure de la base de données, shop.db est le fichier de base de donnée lui même

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** exécution
- **Fichier(s) et commit concernés :** shop.db et schema.sql
- **Explication personnelle :** schema.sql permet d'initialiser la vraie base de donnée de sqlite

### Prompt n° 2

- **Date et heure :** 15:30
- **Auteur :** HenintsoaMisaina
- **Outil et modèle :** Claude
- **Étape concernée :** Etape 0
- **Objectif visé :** Comment faire le layout , et c'est quoi l'objectif de la fonciton page

**Prompt envoyé :**

```text
c'est quoi la logique derriere le layout et comment le faire ?
c'est quoi l'objectif de la fonciton page
```

**Réponse de l'IA (résumé) :**

    La logique : un gabarit avec des trous

    Dans un site, toutes les pages partagent la même coque (head, CSS, preloader, menu, footer, scripts). Seul le milieu change. Le layout, c'est cette coque écrite une seule fois, avec des emplacements vides à remplir :

    layout.php
    ┌───────────────────────────┐
    │ <head> CSS, titre </head> │  ← identique partout
    │ preloader                 │
    │ <?= $header ?>            │  ← trou 1
    │ <?= $contenu ?>           │  ← trou 2 (change à chaque page)
    │ <?= $footer ?>            │  ← trou 3
    │ <script> ... </script>    │  ← identique partout


    $page est une fonction qui assemble une page complète. Tu lui donnes ce qui change (la vue, les données, le titre) et elle s'occupe de tout ce qui est commun (header, footer, layout).
    La signature
    string $vue : le nom de la vue du contenu ('home', 'produits', 'fiche'). Obligatoire.
    array $donnees = [] : les variables à envoyer à cette vue. Optionnel, vide par défaut.
**Utilisation de la réponse :**` utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** 
- **Vérification :**
- **Fichier(s) et commit concernés :** layout.php , routes.php 
- **Explication personnelle :** ça a été un peu difficle de comprendre comment le layout fonctionner 

### Prompt n° 3

- **Date et heure :** 16:10
- **Auteur :** Walker Razafimandimby
- **Outil et modèle :** Gemini
- **Étape concernée :** Etape 1: catégories
- **Objectif visé :** Utilisation de la base de donnée db dans les controllers, signification de PDO

**Prompt envoyé :**

```text
C'est quoi le PDO dans les models dans Flight PHP, quand faire use PDO et quand declarer $db en attribut de classe
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> PDO est une extension pour PHP Flight qui permet d'utiliser les base de données et d'y acceder

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** création de catégories.php
- **Vérification :** lecture de code
- **Fichier(s) et commit concernés :** categories.php
- **Explication personnelle :** PDO sert à donner acces à la base de données

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

