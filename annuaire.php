<?php
include("config.php");
include("partials/header.php");

$q = trim($_GET['q'] ?? "");

// ===== Récupération utilisateurs =====
if ($q !== "") {
    $stmt = $conn->prepare("SELECT id, nom, email, created_at FROM users 
                            WHERE nom LIKE ? OR email LIKE ?
                            ORDER BY created_at DESC");
    $like = "%$q%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $conn->query("SELECT id, nom, email, created_at FROM users ORDER BY created_at DESC");
}

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="fw-bold m-0">Annuaire</h2>
    <form class="d-flex" method="GET">
      <input class="form-control me-2" type="search" name="q" placeholder="Rechercher..." value="<?= htmlspecialchars($q) ?>">
      <button class="btn btn-dark" type="submit">OK</button>
    </form>
  </div>

  <?php if(empty($users)): ?>
    <div class="alert alert-secondary">Aucun utilisateur trouvé.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach($users as $u): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($u['nom']) ?></h5>
              <p class="text-muted mb-2"><?= htmlspecialchars($u['email']) ?></p>

              <small class="text-muted">
                Inscrit le <?= date("d/m/Y", strtotime($u['created_at'])) ?>
              </small>

              <div class="mt-3">
                <a href="profil.php?id=<?= (int)$u['id'] ?>" class="btn btn-outline-dark btn-sm">
                  Voir profil
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<?php include("partials/footer.php"); ?>