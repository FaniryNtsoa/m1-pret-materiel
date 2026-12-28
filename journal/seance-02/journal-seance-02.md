# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 003149|
| **Nom et prénom** |RAKOTOBE Faniry Ntsoa Eva |
| **Date** | 22/12/2026 - 23/12/2026|
| **Durée réelle** | 03h07|
| **Dépôt public** | https://github.com/FaniryNtsoa/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 28/12/26|
| **Système et version de PHP** |MacOS et php 8.6.1 |

---

## 1. Avant de commecer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:50-15:15| 1 | Remplissage des trous des 3 fichiers et exécution de init.php deux fois , verification de l'existence de pret.sqlite| | |
| 16:00-16:20| 2 |Remplissage des trous de la liste.php et ajout des pastilles de couleur et le message au cas où la liste serait vide| | |
| 8:05 - 9:05| 3 | Transformation de formulaire.php : affichage (GET) et traitement (POST) dans la même page, liste des équipements disponibles lue dans la base, présélection par l'URL (`?equipement=3`), validation côté serveur avec affichage des erreurs et conservation des valeurs saisies, enregistrement du prêt et passage à « Prêté » dans une transaction, puis redirection vers liste.php| | |
| 11:30-11:50| 4 | Transformation de detail.php : lecture de l'équipement par son identifiant dans l'URL (requête préparée), affichage de l'état avec pastille de couleur et de l'historique des prêts du plus récent au plus ancien, erreur 404 si l'identifiant est invalide ou inexistant, bouton « Emprunter » visible seulement si l'équipement est disponible, redirection du formulaire vers detail.php après un prêt | | |
| 12:05-12:24| 5 | Comptage des lignes identiques entre les pages , création de inc/header.php et inc/footer.php avec la partie commune du HTML, titre et lien actif du menu gérés par les variables `$titre` et `$page`, puis utilisation de ces deux fichiers dans liste.php, formulaire.php et detail.php | | |
|13:20-13:47 | 6 | Ajout d'un champ de recherche par désignation dans liste.php (GET), essai d'injection SQL avec une requête concaténée puis correction par une requête préparée ; retrait temporaire de l'échappement dans detail.php, essai XSS avec un nom d'emprunteur contenant un script, puis remise de `e()` | | |
|14:34-14:50 | 7 | Défi D : affichage du nombre d'équipements par état sur index.php, avec une seule requête | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Première exécution : le fichier .sqlite n'existe pas, le script le crée puis exécute DROP TABLE IF EXISTS (sans effet) suivi des CREATE TABLE.Deuxième exécution : le fichier existe déjà ; le DROP TABLE IF EXISTS supprime les tables existantes, puis les CREATE TABLE les recréent, la base est donc réinitialisée (les données précédentes sont perdues), et le script se termine sans erreur. PDO::ERRMODE_EXCEPTION : en cas d'erreur SQL, PDO lance une PDOException au lieu de renvoyer un code d'erreur silencieux. Ici, le DROP TABLE IF EXISTS évite l'erreur « table already exists », donc aucune exception à la deuxième exécution ; ce mode reste utile pour détecter les autres erreurs (syntaxe SQL, contraintes…) et arrêter le script immédiatement.On ne versionne pas le `.sqlite`parce que c'est un fichier binaire : Git gère mal les diffs et le dépôt grossit vite. En plus, il contient des données d'exécution locales qu'il ne faut pas mélanger avec le code, et ça peut créer des conflits ou des verrouillages. Du coup, on versionne plutôt le script de création (schema.sql) que la base elle-même.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>` est un raccourci pour `<?php echo ...; ?>` : ça sert juste à afficher le résultat d'une expression (ici la version échappée par e()). Le (int) force `$eq['id']` en entier avant de l'insérer dans l'URL, pour que seul un nombre puisse s'afficher.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :  Après actualisation après enregistrement, la page liste s'actualise sans aucune action , le resulat serait pas le même sans redirection , le formulaire pourrait renvoyer la requête si on enregistre 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 38 lignes  étaient identiques dans `liste.php`, `formulaire.php` et `detail.php` . Seuls le titre et le lien actif du menu changeaient. `include` et `require` insèrent tous les deux un fichier ; si le fichier est introuvable, `include` affiche un avertissement et la page continue, alors que `require` provoque une erreur fatale et arrête le script. On utilise donc `require` pour un fichier indispensable. Ce qui est fragile : `header.php` dépend de variables (`$titre`, `$page`) que chaque page doit définir avant le `require`, avec exactement le bon nom. Un oubli ou une faute de frappe ne se voit pas dans `header.php`, et comme les fichiers partagent la même portée, un fichier inclus peut écraser une variable de la page sans prévenir. `header.php` a aussi besoin de la fonction `e()`, donc `db.php` doit être chargé avant.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, ça ne suffit pas. La requête préparée protège la base contre l'injection SQL, mais elle n'empêche pas d'enregistrer un script. Dès qu'on affiche une valeur saisie par un utilisateur, il faut l'échapper, sinon le navigateur l'exécute. Les deux ne sont donc pas interchangeables : l'une protège le SQL, l'autre l'affichage HTML.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |Le formulaire affiche toutes les erreurs en une fois | Oui |
| E-mail invalide |le formulaire affiche l'erreur signalant que l'email n'est pas valide | Oui|
| Retour antérieur à la sortie |Une erreur s'affiche disant 'Le retour prévu ne peut pas précéder la sortie.'  |Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié |Après enregistrement l'état du matériel dans le tableau passe à prêté | Oui|
| Actualisation (F5) après enregistrement | Vu que apres l'enregistrement on a été redirigé vers la liste, le tableau s'actualise juste|Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |Une erreur disant 'Cet equipement n'est pas disponible's'affiche |Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$equipements = $pdo->query("SELECT * FROM equipements WHERE designation = '$q' ORDER BY reference")->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `Caméra` : seule la ligne CA-007 Caméra s'affiche.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : la requête devient `SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference`. Les 4 équipements s'affichent. L'apostrophe saisie ferme la chaîne, donc la suite est lue comme du SQL, et comme `'1'='1'` est toujours vrai, toutes les lignes sont renvoyées.
- **Correction appliquée** (copiez la ligne de code) : `$req = $pdo->prepare('SELECT * FROM equipements WHERE designation = ? ORDER BY reference'); $req->execute([$q]);`
- **Résultat après correction** : la même recherche affiche « Aucun équipement », car la saisie est traitée comme un simple texte. `Caméra` fonctionne toujours.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` dans `detail.php`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : à l'ouverture de la page de l'équipement, le script s'exécute (fenêtre d'alerte « XSS ») et le nom de l'emprunteur n'apparaît pas dans l'historique.
- **Explication** : sans échappement, la balise `<script>` lue dans la base est écrite telle quelle dans le HTML. Le navigateur ne peut pas la distinguer du code de la page, donc il l'exécute. Le script étant enregistré en base, il s'exécute chez toute personne qui ouvre la page (XSS stockée) : un attaquant pourrait par exemple voler une session ou modifier la page.
- **Correction appliquée et résultat** : remise de `<?= e($pret['emprunteur']) ?>`. Le script ne s'exécute plus : `<` devient `&lt;`, et le texte `<script>alert('XSS')</script>` s'affiche simplement comme nom.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.


### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : aucun
- **Prompt envoyé** : « Comment présélectionner un élément dans la balise `select` ? »
- **Réponse retenue** : l'attribut `selected` se place sur l'`<option>` voulue, pas sur le `<select>`.
- **Réponse rejetée ou modifiée** : rien de rejeté.
- **Vérification effectuée** : j'ai essayé de lancer le lien avec en paramètre l'id du matériel et il a bien été séléctionné
- **Apprentissage** : l'attribut selected se place sur l'`<option>` à présélectionner (et non sur le `<select>`), et en PHP on le conditionne à la valeur récupérée

### Échange n° 2

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt** : aucun
- **Prompt envoyé** : « Quel est le rôle de `FETCH_ASSOC` ? »
- **Réponse retenue** : `PDO::FETCH_ASSOC` renvoie chaque ligne de résultat sous forme de tableau associatif, dont les clés sont les noms des colonnes (`$equipement['reference']`). Sans ce mode, PDO renvoie par défaut chaque valeur en double, par nom et par numéro de colonne.
- **Réponse rejetée ou modifiée** : rien de rejeté.
- **Vérification effectuée** : aucun
- **Apprentissage** : le rôle de fetch_assoc

### Échange n° 3

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt** : aucun
- **Prompt envoyé** : « Quelle est la différence entre `require` et `include` ? »
- **Réponse retenue** : les deux insèrent un fichier dans la page. Si le fichier est introuvable, `include` affiche un avertissement et la page continue, alors que `require` provoque une erreur fatale et arrête le script. `require` convient donc aux fichiers indispensables.
- **Réponse rejetée ou modifiée** : rien de rejeté.
- **Vérification effectuée** : aucun 
- **Apprentissage** : différence entre les 2

### Échange n° 4

- **Partie / niveau** : partie 7, niveau 3
- **Essai seul avant le prompt** : aucun
- **Prompt envoyé** : « Je fais le défi D : aide-moi à écrire `index.php` pour afficher le nombre d'équipements par état, avec une seule requête de regroupement. »
- **Réponse retenue** : le code proposé pour `index.php` : une requête `GROUP BY etat` avec `COUNT(*)`, et `PDO::FETCH_KEY_PAIR` pour obtenir directement un tableau état => nombre. L'affichage reprend le tableau `$badges` que j'avais écrit dans `liste.php`.
- **Réponse rejetée ou modifiée** : rien de rejeté.
- **Vérification effectuée** : voir si après un emprunt le tableau de bord change
- **Apprentissage** : rôle de fetch_key_pair

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : une seule requête, `SELECT etat, COUNT(*) FROM equipements GROUP BY etat`, regroupe les équipements par état et compte chaque groupe. `PDO::FETCH_KEY_PAIR` donne directement un tableau état => nombre, affiché ensuite dans trois cartes Bootstrap avec les mêmes couleurs que dans la liste.
- **Résultat** (captures dans `journal/seance-02/captures/`) : l'accueil affiche 2 disponibles, 1 prêté et 1 en panne avec les données de départ, et les nombres changent après un prêt. Capture : `defiD.png`.
- **Limites constatées** : `GROUP BY` ne renvoie pas de ligne pour un état sans équipement, il faut donc afficher 0 par défaut en PHP. Les trois états sont écrits en dur dans la page : un nouvel état ajouté dans la base ne s'afficherait pas.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET passe les données dans l'URL (visible, limité) et sert par exemple à afficher une page via page.php?id=42, tandis que POST les passe dans le corps de la requête (invisible) et sert à soumettre un formulaire pour créer ou modifier un enregistrement.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> On utilise une requête préparée parce qu'elle sépare le code SQL des données, ce qui évite l'injection SQL et échappe automatiquement les valeurs, contrairement à la concaténation qui mélange données et SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars convertit les caractères spéciaux (<, >, &, ", ') en entités HTML, ce qui évite la faille XSS en empêchant l'exécution de scripts injectés par un utilisateur

**4. Pourquoi rediriger après un POST réussi ?**

>  On redirige après un POST réussi pour éviter qu'un rafraîchissement (F5) ne rejoue la soumission et ne crée des doublons .

**5. Différence entre `include` et `require`**

> include émet un simple warning et continue l'exécution si le fichier manque, alors que require émet une erreur fatale et arrête le script ; on utilise donc require pour les fichiers indispensables et include pour les optionnels.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 1) Le code est répété : le tableau `$badges` est recopié dans `liste.php`, `detail.php` et `index.php`, donc pour changer une couleur il faut modifier trois fichiers, au risque d'en oublier un.  Puis tout est mélangé : `formulaire.php` contient à la fois les requêtes SQL, la validation et le HTML, donc il est difficile à relire et on peut casser l'enregistrement en modifiant l'affichage. 

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre la requête préparée, qui protège le SQL, et l'échappement, qui protège l'affichage HTML.
- **Une notion encore floue** : aucune
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 30%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le tableau `$badges` est recopié dans `liste.php`, `detail.php` et `index.php`.
  2. Le SQL, le traitement et le HTML sont mélangés dans le même fichier, surtout dans `formulaire.php`.
  3. Chaque page recommence la connexion et réécrit ses requêtes sur `equipements`.
- **Question à poser en début de séance 3** : comment séparer le SQL, le traitement et l'affichage pour ne plus tout avoir dans une seule page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
