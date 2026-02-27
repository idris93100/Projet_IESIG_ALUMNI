<?php
include("config.php");
include("partials/header.php");

$result=$conn->query("SELECT nom,email FROM users");
?>

<div class="card">
<h2>Liste des Alumni</h2>
<?php while($row=$result->fetch_assoc()): ?>
<p><?php echo $row['nom']; ?> - <?php echo $row['email']; ?></p>
<?php endwhile; ?>
</div>

<?php include("partials/footer.php"); ?>