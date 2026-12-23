<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$id = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit('Équipement introuvable');
}

$req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
$req->execute([$id]);
$historique = $req->fetchAll();
$badges = [
  'Disponible' => 'text-bg-success',
  'Prêté' => 'text-bg-warning',
  'En panne' => 'text-bg-danger',
];
$classe = $badges[$equipement['etat']] ?? 'text-bg-secondary';

?>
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
                    <h2 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
                    <span class="badge rounded-pill <?= $classe ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <?php
                if (strcasecmp($equipement['etat'], 'disponible') === 0) {
                    ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
                    <?php
                }
                ?>
            </div>
        </div>

        <h3 class="h5">Historique des prêts</h3>
        <ul>
            <?php foreach ($historique as $pret): ?>
                <li>
                    <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> &rarr;
                    <?= e($pret['date_retour_prevue']) ?>
                    <?php if ($pret['date_retour_effective']): ?>
                        · Rendu le <?= e($pret['date_retour_effective']) ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

    <footer class="container py-3 border-top text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/theme.js"></script>
</body>

</html>