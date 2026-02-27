<?php
include("partials/header.php");
if(!isset($_SESSION['user'])){
    header("Location: connexion.php");
}
?>

<div class="card">
<h2>Bonjour <?php echo $_SESSION['user']; ?></h2>
<p>Bienvenue sur ton dashboard IESIG Alumni.</p>
</div>

<?php include("partials/footer.php"); ?>