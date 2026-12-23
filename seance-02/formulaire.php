<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
$choisi = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);
$erreurs = [];
$emprunteur = trim($_POST['emprunteur'] ?? '');
$email = trim($_POST['email'] ?? '');
$dateSortie = $_POST['date_sortie'] ?? '';
$dateRetour = $_POST['date_retour'] ?? '';
$remarques = trim($_POST['remarques'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }
    if ($dateSortie === '' || $dateRetour === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($dateRetour < $dateSortie) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $req = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $req->execute([$choisi]);
    if ($req->fetchColumn() !== 'Disponible') {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }
    if (empty($erreurs)) {
        $pdo->beginTransaction();

        $req = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
         VALUES (?, ?, ?, ?, ?, ?)'
        );
        $req->execute([
            $choisi,
            $emprunteur,
            $email,
            $dateSortie,
            $dateRetour,
            $remarques !== '' ? $remarques : null,
        ]);

        $req = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $req->execute([$choisi]);

        $pdo->commit();

        header('Location: detail.php?id=' . $choisi);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau prêt | Prêt de matériel</title>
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
                        <li class="nav-item"><a class="nav-link active" aria-current="page"
                                href="formulaire.php">Nouveau prêt</a></li>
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
        <h2 class="mb-4">Nouveau prêt</h2>
        <?php
        if ($erreurs) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
        }
        ?>
        <form action="formulaire.php" method="post">

            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="text" class="form-control" id="email" name="email" value="<?= e($email) ?>">
            </div>

            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <?php
                    if (!empty($equipements)) { ?>
                        <option value="">Séléctionnez un équipement</option>
                        <?php
                        foreach ($equipements as $eq) {
                            ?>
                            <option value="<?= (int) e($eq['id']) ?> " <?= (int) e($eq['id']) === $choisi ? 'selected' : '' ?>>
                                <?= e($eq['designation']) ?>
                            </option>
                            <?php
                        }
                    } else { ?>
                        <option>Aucun équipement</option>
                        <?php
                    }
                    ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($dateSortie) ?>" >
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>" >
                </div>
            </div>

            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>

    </main>

    <footer class="container py-3 border-top text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/theme.js"></script>
</body>

</html>