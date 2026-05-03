<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

// récupérer ID
$id = $_GET['id'] ?? 0;

if($id == 0){
    echo "ID invalide";
    exit;
}

// supprimer
$sql = "DELETE FROM produits WHERE id=$id";

if($conn->query($sql)){
    header("Location: index.php");
} else {
    echo "Erreur: " . $conn->error;
}
?>