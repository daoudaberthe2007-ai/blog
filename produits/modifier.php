<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// récupérer ID
$id = $_GET['id'] ?? 0;

// récupérer produit
$sql = "SELECT * FROM produits WHERE id=$id";
$res = $conn->query($sql);

if($res->num_rows == 0){
    echo "Produit introuvable";
    exit;
}

$data = $res->fetch_assoc();

// récupérer catégories
$cats = $conn->query("SELECT * FROM categories");

// mise à jour
if(isset($_POST['update'])){
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];

    $conn->query("UPDATE produits SET
        nom='$nom',
        description='$description',
        prix='$prix',
        quantite='$quantite',
        categorie_id='$categorie_id'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier produit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<div class="card col-md-6 mx-auto shadow">
<div class="card-body">

<h4> Modifier produit</h4>

<form method="POST">

<input type="text" name="nom" value="<?= $data['nom'] ?>" class="form-control mb-2">

<textarea name="description" class="form-control mb-2"><?= $data['description'] ?></textarea>

<input type="number" name="prix" value="<?= $data['prix'] ?>" class="form-control mb-2">

<input type="number" name="quantite" value="<?= $data['quantite'] ?>" class="form-control mb-2">

<select name="categorie_id" class="form-control mb-2">

<?php while($c = $cats->fetch_assoc()){ ?>

<option value="<?= $c['id'] ?>" 
<?= ($c['id'] == $data['categorie_id']) ? 'selected' : '' ?>>
<?= $c['label'] ?>
</option>

<?php } ?>

</select>

<button name="update" class="btn btn-warning w-100">Modifier</button>

</form>

</div>
</div>

</body>
</html>