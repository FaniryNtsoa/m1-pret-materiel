<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail Équipement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body>
    <header>
        <h1 class="container my-3">Prêt de matériel</h1>
        <nav class="navbar navbar-expand-md bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="index.php">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
                        <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                    <div class="form-check form-switch ms-auto">
                        <input class="form-check-input" type="checkbox" role="switch" id="theme">
                        <label class="form-check-label" for="theme">Thème sombre</label>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        <a href="liste.php">&larr; Retour à la liste</a>

        <div class="card my-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="card-title h4 mb-0">VP-001 · Vidéoprojecteur</h2>
                    <span class="badge rounded-pill text-bg-success">Disponible</span>
                </div>
                <p class="card-text text-body-secondary">Salle B12 · acheté en 2023</p>
                <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
            </div>
        </div>

        <h3 class="h5">Historique des prêts</h3>
        <ul>
            <li>Rakoto · 12/11 &rarr; 14/11</li>
            <li>Rasoa · 03/11 &rarr; 05/11</li>
        </ul>
    </main>

    <footer class="container py-3 border-top text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/theme.js"></script>
</body>

</html>