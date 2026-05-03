<?php
include("../config/db.php");

$id = $_GET['id'];

// si confirmation OUI
if(isset($_POST['oui'])){
    $conn->query("DELETE FROM categories WHERE id=$id");
    header("Location: index.php");
}

// si NON
if(isset($_POST['non'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="card shadow col-md-6 mx-auto text-center">
<div class="card-body">

<h4>Confirmation</h4>

<p>Voulez-vous vraiment supprimer cette catégorie ?</p>

<form method="POST">
    <button name="oui" class="btn btn-danger">OUI</button>
    <button name="non" class="btn btn-secondary">NON</button>
</form>

</div>
</div>

</body>
</html>