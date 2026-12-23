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

$titre = 'Détail Équipement';
$page = '';
require __DIR__ . '/inc/header.php';
?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
