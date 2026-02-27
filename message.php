<?php
include("config.php");
include("partials/header.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

if (!isset($_GET['to']) || !is_numeric($_GET['to'])) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Destinataire invalide.</div></div>";
    include("partials/footer.php");
    exit;
}

$me = $_SESSION['user_id'];
$other = (int) $_GET['to'];

/* ===== Vérifier utilisateur ===== */
$stmtUser = $conn->prepare("SELECT id, nom FROM users WHERE id = ?");
$stmtUser->execute([$other]);
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<div class='container py-4'><div class='alert alert-danger'>Utilisateur introuvable.</div></div>";
    include("partials/footer.php");
    exit;
}

/* ===== Envoi message ===== */
if (isset($_POST['send']) && !empty(trim($_POST['message']))) {
    $msg = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$me, $other, $msg]);
}

/* ===== Récupérer conversation ===== */
$stmt = $conn->prepare("
    SELECT * FROM messages 
    WHERE (sender_id = ? AND receiver_id = ?) 
       OR (sender_id = ? AND receiver_id = ?) 
    ORDER BY created_at ASC
");
$stmt->execute([$me, $other, $other, $me]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-4">

  <h4 class="fw-bold mb-3">
    Conversation avec <?= htmlspecialchars($user['nom']) ?>
  </h4>

  <div class="card p-3 mb-3" style="height:400px; overflow-y:auto;">

    <?php if(empty($messages)): ?>
        <p class="text-muted">Aucun message pour le moment.</p>
    <?php else: ?>
        <?php foreach($messages as $m): ?>
            <div class="mb-2 text-<?= $m['sender_id'] == $me ? 'end' : 'start' ?>">
                <div class="d-inline-block p-2 rounded 
                    <?= $m['sender_id'] == $me ? 'bg-dark text-white' : 'bg-light border' ?>">
                    
                    <?= nl2br(htmlspecialchars($m['message'])) ?>

                    <div style="font-size:11px; opacity:0.6;">
                        <?= date("d/m H:i", strtotime($m['created_at'])) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

  </div>

  <!-- Formulaire -->
  <form method="POST" class="d-flex gap-2">
      <input type="text" name="message" class="form-control" placeholder="Écrire un message..." required>
      <button class="btn btn-dark" name="send">Envoyer</button>
  </form>

</div>

<?php include("partials/footer.php"); ?>