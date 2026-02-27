<?php
include("config.php");
include("partials/header.php");

// Option : seulement les connectés peuvent ajouter
$isLogged = isset($_SESSION['user_id']);

$message = "";

// ===== AJOUT EVENT =====
if ($isLogged && isset($_POST['add_event'])) {

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $lieu = trim($_POST['lieu'] ?? '');
    $date_event = trim($_POST['date_event'] ?? '');

    if ($titre === "" || $date_event === "") {
        $message = "<div class='alert alert-danger'>Titre et date obligatoires.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO events (titre, description, lieu, date_event, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $titre,
            $description,
            $lieu,
            $date_event,
            $_SESSION['user_id'] ?? null
        ]);
        $message = "<div class='alert alert-success'>Événement ajouté avec succès.</div>";
    }
}

// ===== LISTE EVENTS =====
$eventsStmt = $conn->query("SELECT * FROM events ORDER BY date_event DESC");
$events = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="fw-bold m-0">Événements</h2>
    <?php if(!$isLogged): ?>
      <a class="btn btn-dark" href="connexion.php">Se connecter</a>
    <?php endif; ?>
  </div>

  <?= $message ?>

  <?php if($isLogged): ?>
  <div class="card p-4 mb-4">
    <h5 class="fw-bold mb-3">Ajouter un événement</h5>

    <form method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="titre" class="form-control" placeholder="Titre *" required>
        </div>

        <div class="col-md-6">
          <input type="datetime-local" name="date_event" class="form-control" required>
        </div>

        <div class="col-md-6">
          <input type="text" name="lieu" class="form-control" placeholder="Lieu (optionnel)">
        </div>

        <div class="col-12">
          <textarea name="description" class="form-control" rows="3" placeholder="Description (optionnel)"></textarea>
        </div>

        <div class="col-12">
          <button class="btn btn-dark" name="add_event">Ajouter</button>
        </div>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!-- LISTE -->
  <div class="row g-4">
    <?php if(empty($events)): ?>
      <div class="col-12">
        <div class="alert alert-secondary">Aucun événement pour le moment.</div>
      </div>
    <?php else: ?>
      <?php foreach($events as $ev): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title fw-bold"><?= htmlspecialchars($ev['titre']) ?></h5>

              <p class="text-muted mb-2">
                📅 <?= date("d/m/Y H:i", strtotime($ev['date_event'])) ?>
              </p>

              <?php if(!empty($ev['lieu'])): ?>
                <p class="mb-2">📍 <?= htmlspecialchars($ev['lieu']) ?></p>
              <?php endif; ?>

              <?php if(!empty($ev['description'])): ?>
                <p class="card-text"><?= nl2br(htmlspecialchars($ev['description'])) ?></p>
              <?php else: ?>
                <p class="card-text text-muted">Aucune description.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>

<?php include("partials/footer.php"); ?>