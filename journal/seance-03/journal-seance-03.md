# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | 003149 |
| **Nom et prénom** | RAKOTOBE Faniry Ntsoa Eva |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/FaniryNtsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | MacOS et php 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:55-15:15| 1 | Affichage de la requête dans `public/index.php` et visite des quatre adresses, fonction `chemin_courant()` dans `src/helpers.php`, constantes dans `src/config.php`, connexion PDO unique dans `src/db.php` | J'avais laissé la page d'accueil de la séance 2 dans `public/index.php`, avec un chemin vers `db.php` qui n'existait plus | Page d'accueil déplacée dans `templates/accueil.php` et code de l'énoncé remis dans `public/index.php` |
|19:43-20:00 | 2 | Motifs complétés dans `src/routes.php`, fonction `repartir()` dans `src/router.php`, actions provisoires dans `src/actions.php`, `public/index.php` réduit aux inclusions et à l'appel du routeur, tests en GET et en POST | Le routeur appelle `erreur()`, mais l'énoncé ne donne pas cette fonction | Fonction ajoutée dans `src/helpers.php` : elle envoie le code HTTP, affiche le message et arrête le script avec `exit`, sinon la 405 serait suivie de la 404 |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
>
> **Observation des quatre adresses** : l'URI et le chemin changent à chaque fois, et la requête n'est remplie que pour `/equipements/3?q=cam` (`q=cam`). La méthode reste `GET` et c'est toujours `public/index.php` qui répond, même pour `/n-importe-quoi`.
>
> **`rtrim`** : avant, `/equipements` et `/equipements/` donnent deux chemins différents, donc le routeur ne reconnaîtrait qu'une des deux adresses. Après, les deux donnent `/equipements` et mènent à la même page. `/` est traité à part, sinon `rtrim` renverrait une chaîne vide.
>
> **`public/`** : le navigateur ne peut lire que les fichiers placés dans la racine du serveur. Avec `seance-03/`, on pourrait télécharger `data/pret.sqlite` ou appeler directement les fichiers de `src/`. Avec `public/`, ils restent inaccessibles et toutes les requêtes passent par `index.php`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
>
> **`...`** : il déplie un tableau en arguments séparés. Pour `/equipements/3`, `$action(...[3])` revient à appeler `action_detail(3)`. Pour une route sans paramètre, le tableau est vide et l'action est appelée sans argument.
>
> **404 et 405** : 404 veut dire que l'adresse n'existe pas (`/equipements/abc`), 405 que l'adresse existe mais pas avec cette méthode (`POST /equipements`). On sait donc si l'erreur vient de l'adresse ou de la méthode.
>
> **Conversion en entiers** : `preg_match` renvoie toujours du texte (`"3"`). En convertissant dans le routeur, on le fait une seule fois et toutes les actions reçoivent directement un entier, sans avoir à le refaire dans chacune.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (1.2, isoler le chemin demandé) niveau 1
- **Essai seul avant le prompt (durée, résultat)** : aucun
- **Prompt envoyé** : « Dans la fonction `chemin_courant()`, que faut-il mettre à la place des pointillés (`___`) et pourquoi ? »
- **Réponse retenue (résumé)** : le premier trou est `parse_url` : avec `PHP_URL_PATH`, il ne garde que le chemin et retire les paramètres (`/equipements/3?q=cam` donne `/equipements/3`). Le second est `rtrim` : avec `'/'`, il enlève la barre à la fin seulement (`/equipements/` donne `/equipements`), alors que `trim` enlèverait aussi celle du début. `/` est traité à part, sinon il deviendrait une chaîne vide.
- **Réponse rejetée ou modifiée, avec la raison** : aucune, les deux fonctions ont été reprises telles quelles.
- **Vérification effectuée (documentation, test, relecture du code)** : lancer le test dans le navigateur pour voir si les fonctions sont correctes 
- **Apprentissage (une phrase, avec vos mots)** : Le rôle des fonctions parse_url et rtrim

### Échange n° 2

- **Partie / niveau** : Partie 2 (2.2, le routeur) niveau 1
- **Essai seul avant le prompt (durée, résultat)** : remplir le code des erreurs.
- **Prompt envoyé** : « Que faut-il mettre à la place des 2 premiers pointillés dans le fichier `router.php` ? À quoi servent-ils ? Explique la logique de la fonction. »
- **Réponse retenue (résumé)** : le premier trou est `preg_match` : il compare le chemin au motif de la route, renvoie `1` si ça correspond et range les valeurs capturées dans `$trouve`. Le second est `intval` : appliqué par `array_map`, il convertit chaque paramètre en entier (`"3"` devient `3`). Logique de `repartir()` : elle parcourt les routes, passe à la suivante si le chemin ne correspond pas, puis vérifie la méthode. Si les deux correspondent, elle appelle l'action avec ses paramètres et s'arrête. Sinon, elle renvoie 405 si le chemin existe avec une autre méthode, 404 s'il n'existe pas.
- **Réponse rejetée ou modifiée, avec la raison** : aucune, les deux fonctions ont été reprises telles quelles.
- **Vérification effectuée (documentation, test, relecture du code)** : documentation
- **Apprentissage (une phrase, avec vos mots)** : Le routeur compare l'adresse à chaque route avec `preg_match`, puis appelle la fonction qui correspond en lui donnant l'identifiant trouvé dans l'adresse.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
