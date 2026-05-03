<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// requête avec jointure
$sql = "SELECT p.*, c.label as categorie 
        FROM produits p
        LEFT JOIN categories c ON p.categorie_id = c.id";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Produits</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="d-flex justify-content-between mb-3">
    <h3>Liste des produits</h3>
    <a href="ajouter.php" class="btn btn-success">+ Ajouter</a>
</div>

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Catégorie</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php
if($res->num_rows == 0){
    echo "<tr><td colspan='6' class='text-center'>Aucun produit</td></tr>";
} else {
    while($p = $res->fetch_assoc()){
?>

<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['nom'] ?></td>
    <td><?= $p['prix'] ?> FCFA</td>
    <td><?= $p['quantite'] ?></td>
    <td><?= $p['categorie'] ?? '---' ?></td>

    <td>
        <a href="modifier.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>

        <a href="supprimer.php?id=<?= $p['id'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Supprimer ce produit ?')">
           Supprimer
        </a>
    </td>
</tr>

<?php
    }
}
?>

</tbody>

</table>

</body>
</html>