# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |003149 |
| **Nom et prénom** |RAKOTOBE Faniry Ntsoa Eva |
| **Date** |22/12/2026 |
| **Durée réelle** |3h20 |
| **Dépôt public** |https://github.com/FaniryNtsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |22/12/2026 12:50 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:30| 1 |Squelette liste.html complété (8 trous), 4 équipements saisis, validateur W3C passé | | |
| 08:50| 2 |Squelette formulaire.html complété, validation native passé | | |
| 09:07| 3 |Mise en forme Bootstrap de liste.html et formulaire.html : navbar responsive, contenu centré (container), tableau rayé avec survol et pastilles d'état, boutons « Voir », formulaire avec dates côte à côte dès md, pied de page. Aucun CSS personnalisé | | |
| 11:00| 4 |capture de chaque page à 360px,768px et 1280px | | |
| 11:30| 5 |implémentation de la page detail.html et correction des lien vers les autres pages | | |
| 12:20| 6 |écriture du code en JS pour le thème sombre et integration aux autres pages | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il faut séparer thead et tbody parcequ'ils n'ont pas le même rôle: `<thead>` est utilisé pour les entêtes et sert souvent à figer, styliser ou répéter à l'impression tandis que `<tbody>` est utilisé pour les données et sert à faire défiler, vider ou mettre à jour dynamiquement. Les séparer permet de cibler chaque partie indépendamment en CSS/JS sans toucher à l'autre.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id est la carte d'identité de l'élément , il sert à repérer l'élément dans la page pour le CSS, JS ou label ; name lui servira à php , c'est l'étiquette de la donnée et sert à envoyer la valeur au serveur quand on soumet le formulaire

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 768 px : les liens sont alors cachés derrière le bouton de menu. À partir de 768 px, ils s'affichent sur une ligne. C'est la classe `navbar-expand-md`, sur la balise `<nav>`, qui commande ce seuil : `md` correspond à 768 px dans Bootstrap.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 5min.J'ai consulté la documentation Bootstrap, mais je l'ai trouvée longue et pénible à parcourir pour repérer les classes utiles à chaque élément.
- **Prompt envoyé** : « Pour chaque élément suivant :navigation, mise en page, tableau, bouton , formulaire, pied de page; donne-moi les informations utiles de la documentation Bootstrap pour obtenir le résultat attendu.(avec un fichier contenant les resultats attendu en piece jointe) » 
- **Réponse retenue** (résumé) : les classes à utiliser et leur rôle, avec des extraits de code. 
- **Réponse rejetée ou modifiée**, avec la raison : aucun
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans les outils de développement à 360 px et autour de 768 px : le menu se replie et le bouton l'ouvre. Survol des boutons « Voir » vérifié.
- **Apprentissage** (une phrase, avec vos mots) :Bootstrap fonctionne par combinaison de classes : une classe de base, des classes qui la précisent, et un suffixe (`md`, `lg`) qui dit à partir de quelle largeur ça s'applique.



---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le bouton du thème sombre ne réagit pas au clic | `theme.js` était chargé dans le `<head>` : le bouton n'existait pas encore, donc `getElementById` renvoyait `null` | Script déplacé en bas de page, juste avant `</body>` | Charger en fin de page les scripts qui utilisent des éléments HTML |
| Bouton « Emprunter » mal construit dans `detail.html` | Un lien `<a>` était placé dans un `<button>`, ce qui est interdit en HTML | Un seul `<a>` avec les classes `btn btn-primary` | Utiliser `<a>` pour aller vers une page, `<button>` pour déclencher une action |
| Historique des prêts mal structuré dans `detail.html` | Le texte était écrit directement dans deux `<ul>`, sans `<li>` | Un seul `<ul>` avec un `<li>` par prêt | Un `<ul>` ne contient que des `<li>` |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** :ajout d'un interrupteur Bootstrap (`form-switch`) dans la barre de navigation des trois pages. Le fichier `js/theme.js` change l'attribut `data-bs-theme` de la balise `<html>` et mémorise le choix dans `localStorage`, pour le garder d'une page à l'autre. Code JavaScript fourni par l'IA, puis intégré dans mes pages. J'ai d'abord utilisé un bouton, puis je l'ai remplacé par un interrupteur.
- **Résultat** (captures dans `journal/seance-01/captures/`) :le thème change sur les trois pages, sans CSS personnalisé. Capture:defiA.png
- **Limites constatées** :en thème sombre, la page peut apparaître claire un court instant au chargement, car le script s'exécute en fin de page. Le thème choisi sur l'ordinateur (clair ou sombre) n'est pas pris en compte à la première visite.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `<header>` sert à définir l'en-tête de la page ou d'une section (logo, titre, navigation).`<nav>` délimite la zone de navigation contenant les liens principaux.`<main>` englobe le contenu principal et unique de la page.`<footer>` correspond au pied de page (mentions, liens secondaires, copyright).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On associe un `<label>` à un champ via for et id pour les relier : cliquer sur le label place le focus dans le champ, et les lecteurs d'écran annoncent le bon nom, ce qui améliore l'accessibilité et l'ergonomie.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Sur un écran de 500 px, la classe ne s'applique pas car on est sous le breakpoint md (768 px), donc le bloc prend toute la largeur (100 %). Sur un écran de 900 px, la classe s'applique et le bloc occupe 6 colonnes sur 12, soit 50 % de la largeur.

**4. Différence entre `container` et `container-fluid`**

> container donne une largeur maximale fixe qui s'adapte par paliers et reste centrée, tandis que container-fluid occupe toujours 100 % de la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> À spécificité égale, c'est la règle déclarée en dernier qui l'emporte : si style.css est chargé après Bootstrap, il gagne. Sinon, c'est la spécificité du sélecteur qui décide (un #id l'emporte sur une .classe), et !important peut forcer la priorité.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS fait gagner du temps grâce à des composants prêts à l'emploi, assure une cohérence visuelle et un responsive intégré. En revanche, il ajoute du poids à la page, crée une dépendance, complique parfois la personnalisation et risque de produire des sites génériques.

---

## 7. Bilan

- **Une notion maintenant claire** :les seuils de Bootstrap. Un suffixe comme `md` veut dire « à partir de 768 px » : avec `col-md-6`, les deux dates sont empilées sur téléphone et côte à côte à partir de cette largeur. Avec `navbar-expand-md`, le menu se déplie au même moment.
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☒ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
