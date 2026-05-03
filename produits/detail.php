<?php
include("../config/db.php");

$id = $_GET['id'];

// récupérer produit
$p = $conn->query("SELECT * FROM produits WHERE id=$id")->fetch_assoc();
?>

<h2>Détail Produit</h2>

<p><b>Nom:</b> <?= $p['nom'] ?></p>
<p><b>Description:</b> <?= $p['description'] ?></p>
<p><b>Prix:</b> <?= $p['prix'] ?></p>
<p><b>Quantité:</b> <?= $p['quantite'] ?></p>

<a href="index.php">Retour</a>