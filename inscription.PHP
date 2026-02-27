<?php
session_start();
include("config.php");
include("partials/header.php");

$message = "";

if(isset($_POST['register'])){

    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si email existe déjà
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        $message = "<p class='text-danger'>Email déjà utilisé</p>";
    } else {

        $stmt = $conn->prepare("INSERT INTO users(nom,email,password) VALUES(?,?,?)");
        $stmt->execute([$nom,$email,$password]);

        $message = "<p class='text-success'>Inscription réussie !</p>";
    }
}
?>

<div class="card p-4 shadow" style="max-width:400px;margin:40px auto;">
<h2 class="text-center">Inscription</h2>

<?= $message ?>

<form method="POST">
    <div class="mb-3">
        <input type="text" name="nom" class="form-control" placeholder="Nom" required>
    </div>

    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>

    <button class="btn btn-dark w-100" name="register">S'inscrire</button>
</form>
</div>

<?php include("partials/footer.php"); ?>