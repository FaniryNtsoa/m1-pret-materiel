# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** |003149 |
| **Système** (Windows, macOS, Linux et version) |macOS |
| **Méthode d'installation** |Homebrew |
| **Durée de l'installation** | 30min|


## Résultats des tests


**Test 1, `php -v` :**


PHP 8.6.1 (cli) (built: Dec 15 2026 17:21:45) (NTS)
Copyright © The PHP Group and Contributors
Built by Homebrew
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce


**Test 2, extensions :**


mbstring
pdo_sqlite
sqlite3



**Test 3, `php test.php` :**


PHP 8.6.1 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) :
[Tue Dec 22 13:25:59 2026] PHP 8.6.1 Development Server (http://localhost:8000) started
[Tue Dec 22 13:26:17 2026] [::1]:51972 Accepted
[Tue Dec 22 13:26:18 2026] [::1]:51972 [200]: GET /
[Tue Dec 22 13:26:18 2026] [::1]:51972 Closing
[Tue Dec 22 13:26:18 2026] [::1]:51973 Accepted
[Tue Dec 22 13:26:18 2026] [::1]:51974 Accepted
[Tue Dec 22 13:26:18 2026] [::1]:51973 [200]: GET /favicon.ico
[Tue Dec 22 13:26:18 2026] [::1]:51973 Closing
[Tue Dec 22 13:28:38 2026] [::1]:51974 Closed without sending a request; it was probably just an unused speculative preconnection
[Tue Dec 22 13:28:38 2026] [::1]:51974 Closing


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)


Prompt envoyé, réponse retenue, vérification effectuée :
