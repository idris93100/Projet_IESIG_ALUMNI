<?php
include("config.php");
include("partials/header.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Profil invalide.</div></div>";
    include("partials/footer.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT id, nom, email, created_at FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Utilisateur introuvable.</div></div>";
    include("partials/footer.php");
    exit;
}
?>

<div class="container py-5">

  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow p-4 text-center">

        <!-- Avatar simple -->
        <div class="mb-3">
          <div style="
              width:100px;
              height:100px;
              margin:auto;
              border-radius:50%;
              background:#111827;
              color:white;
              display:flex;
              align-items:center;
              justify-content:center;
              font-size:32px;
              font-weight:bold;">
            <?= strtoupper(substr($user['nom'], 0, 1)); ?>
          </div>
        </div>

        <h3 class="fw-bold"><?= htmlspecialchars($user['nom']) ?></h3>
        <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>

        <hr>

        <p>
          <strong>Membre depuis :</strong><br>
          <?= date("d/m/Y", strtotime($user['created_at'])) ?>
        </p>

        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] != $user['id']): ?>
          <a href="message.php?to=<?= $user['id'] ?>" class="btn btn-dark mt-3">
            Envoyer un message
          </a>
        <?php endif; ?>

      </div>

    </div>
  </div>

</div>

<?php include("partials/footer.php"); ?>