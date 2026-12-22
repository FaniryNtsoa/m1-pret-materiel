# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |003149 |
| **Nom et prénom** |RAKOTOBE Faniry Ntsoa Eva |
| **Date** |22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/FaniryNtsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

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
| 11:00| 4 |capture de chaque page à 360px,760px et 1280px | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Il faut séparer thead et tbody parcequ'ils n'ont pas le même rôle: <thead> est utilisé pour les entêtes et sert souvent à figer, styliser ou répéter à l'impression tandis que <tbody> est utilisé pour les données et sert à faire défiler, vider ou mettre à jour dynamiquement. Les séparer permet de cibler chaque partie indépendamment en CSS/JS sans toucher à l'autre.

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
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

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

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
