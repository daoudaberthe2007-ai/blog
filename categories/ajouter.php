<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// Vérifier si formulaire envoyé
if(isset($_POST['submit'])){

    // récupérer données
    $code = $_POST['code'];
    $label = $_POST['label'];

    // test affichage
    echo "Code: $code <br>";
    echo "Label: $label <br>";

    // requête SQL
    $sql = "INSERT INTO categories (code, label)
            VALUES ('$code', '$label')";

    if($conn->query($sql)){
        echo "Insertion réussie ✅";
        header("Location: index.php");
    } else {
        echo "Erreur: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Ajouter catégorie</h3>

<form method="POST">

<input type="text" name="code" placeholder="Code" class="form-control mb-2" required>

<input type="text" name="label" placeholder="Label" class="form-control mb-2" required>

<button type="submit" name="submit" class="btn btn-success">Ajouter</button>

</form>

</body>
</html>