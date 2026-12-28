<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$totaux = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);
$badges = [
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger',
];

$titre = 'Accueil | Prêt de matériel';
$page = '';
require __DIR__ . '/inc/header.php';
?>
        <h2 class="mb-4">État du matériel</h2>
        <div class="row g-3 mb-4">
            <?php foreach ($badges as $etat => $classe): ?>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <p class="display-5 mb-2"><?= (int) ($totaux[$etat] ?? 0) ?></p>
                            <span class="badge rounded-pill <?= $classe ?>"><?= e($etat) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
