<?php
$conn = new mysqli("localhost", "root", "", "magasin");

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>