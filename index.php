<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IESIG Alumni</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">IESIG Alumni</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="evenements.php">Événements</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>

        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="connexion.php">Connexion</a></li>
          <li class="nav-item"><a class="nav-link" href="inscription.php">Inscription</a></li>
          
        </ul>

        <form class="d-flex ms-lg-3" action="recherche.php" method="get">
          <input class="form-control me-2" type="search" name="q" placeholder="Rechercher..." />
          <button class="btn btn-outline-light" type="submit">Rechercher</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <header class="hero d-flex align-items-center">
    <div class="container text-white">
      <div class="row">
        <div class="col-lg-7">
          <h1 class="display-5 fw-bold">Réseau IESIG Alumni</h1>
          <p class="lead mt-3">
            Connecte-toi avec les anciens, partage des opportunités et découvre les événements de l’école.
          </p>
          <div class="mt-4 d-flex gap-2">
            <a href="inscription.php" class="btn btn-primary btn-lg">Créer un compte</a>
            <a href="connexion.php" class="btn btn-outline-light btn-lg">Se connecter</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENU -->
  <main class="container py-5">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Annuaire</h5>
            <p class="card-text">Retrouve les anciens et élargis ton réseau.</p>
            <a href="annuaire.php" class="btn btn-dark">Voir l’annuaire</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Événements</h5>
            <p class="card-text">Consulte et participe aux événements de l’école.</p>
            <a href="evenements.php" class="btn btn-dark">Voir les événements</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">Messagerie</h5>
            <p class="card-text">Discute directement avec les membres.</p>
            <a href="conversations.php" class="btn btn-dark">Ouvrir la messagerie</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-dark text-white py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5 class="fw-bold">À propos</h5>
          <p class="mb-0">Plateforme de mise en relation des étudiants et anciens de l’école.</p>
        </div>

        <div class="col-md-4">
          <h5 class="fw-bold">Liens rapides</h5>
          <ul class="list-unstyled mb-0">
            <li><a class="text-white text-decoration-none" href="index.php">Accueil</a></li>
            <li><a class="text-white text-decoration-none" href="apropos.php">À propos</a></li>
            <li><a class="text-white text-decoration-none" href="connexion.php">Connexion</a></li>
            <li><a class="text-white text-decoration-none" href="inscription.php">Inscription</a></li>
          </ul>
        </div>

        <div class="col-md-4">
          <h5 class="fw-bold">Contact</h5>
          <p class="mb-1">Email : info-iesig@ecole.com</p>
          <p class="mb-0">Téléphone : +33 6 00 00 00 00</p>
        </div>
      </div>

      <hr class="border-secondary my-4">
      <p class="text-center mb-0">© 2026 IESIG Alumni - Tous droits réservés</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>