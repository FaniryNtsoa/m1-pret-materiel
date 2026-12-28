<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');
if ($q === '') {
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
} else {
  $req = $pdo->prepare('SELECT * FROM equipements WHERE designation = ? ORDER BY reference');
  $req->execute([$q]);
  $equipements = $req->fetchAll();
}
$badges = [
  'Disponible' => 'text-bg-success',
  'Prêté' => 'text-bg-warning',
  'En panne' => 'text-bg-danger',
];

$titre = 'Équipements | Prêt de matériel';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h2 class="mb-4">Équipements</h2>
    <form method="get" action="liste.php" class="d-flex gap-2 mb-3">
      <input type="search" class="form-control" name="q" value="<?= e($q) ?>"
        placeholder="Rechercher une désignation" aria-label="Rechercher une désignation">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (empty($equipements)) { ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">
                Aucun équipement
              </td>
            </tr>
            <?php
          }
          ?>
          <?php foreach ($equipements as $eq): ?>
            <?php $classe = $badges[$eq['etat']] ?? 'text-bg-secondary'; ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge rounded-pill <?= $classe ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>

      </table>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
