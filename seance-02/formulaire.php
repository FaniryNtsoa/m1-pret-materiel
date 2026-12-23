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

$titre = 'Nouveau prêt | Prêt de matériel';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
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

<?php require __DIR__ . '/inc/footer.php'; ?>
