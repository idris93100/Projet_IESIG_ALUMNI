<?php
session_start();
include("config.php");
include("partials/header.php");

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];

        header("Location: dashboard.php");
        exit();

    } else {
        $message = "<p class='text-danger'>Email ou mot de passe incorrect</p>";
    }
}
?>

<div class="card p-4 shadow" style="max-width:400px;margin:40px auto;">
<h2 class="text-center">Connexion</h2>

<?= $message ?>

<form method="POST">
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>

    <button class="btn btn-dark w-100" name="login">Se connecter</button>
</form>
</div>

<?php include("partials/footer.php"); ?>