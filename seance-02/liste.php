<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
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
    <h2 class="mb-4">Équipements</h2>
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
          <tr>
            <td>VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td><a href="./detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>OP-001</td>
            <td>Ordinateur portable</td>
            <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
            <td><a href="./detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>TB-001</td>
            <td>Tablette</td>
            <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
            <td><a href="./detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>
          <tr>
            <td>CM-001</td>
            <td>Caméra</td>
            <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
            <td><a href="./detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
          </tr>

        </tbody>
      </table>
    </div>
  </main>

  <footer class="container py-3 border-top text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>

</html>