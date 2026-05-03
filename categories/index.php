<?php
include("../config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Catégories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <span class="navbar-brand">📂 Catégories</span>
  </div>
</nav>

<div class="container">

<!-- CARD -->
<div class="card shadow">
<div class="card-body">

<h4 class="mb-3">Liste des catégories</h4>

<!-- RECHERCHE -->
<form method="GET" class="mb-3">
  <input type="text" name="search" class="form-control" placeholder="🔍 Rechercher...">
</form>

<a href="ajouter.php" class="btn btn-success mb-3"> Ajouter</a>

<table class="table table-hover table-bordered text-center">
<tr class="table-dark">
  <th>ID</th>
  <th>Code</th>
  <th>Label</th>
  <th>Actions</th>
</tr>

<?php
$search = $_GET['search'] ?? "";

$sql = "SELECT * FROM categories 
        WHERE code LIKE '%$search%' 
        OR label LIKE '%$search%'";

$res = $conn->query($sql);

while($c = $res->fetch_assoc()){
    echo "<tr>
        <td>{$c['id']}</td>
        <td>{$c['code']}</td>
        <td>{$c['label']}</td>
        <td>
          <a href='modifier.php?id={$c['id']}' class='btn btn-warning btn-sm'>Update</a>
          <a href='supprimer.php?id={$c['id']}' class='btn btn-danger btn-sm'>Supprimer</a>
        </td>
    </tr>";
}
?>

</table>

</div>
</div>

</div>

</body>
</html>