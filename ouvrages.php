
<?php

// Inclure la connexion à la base de données
require_once "db.php";

// Préparer la requête SQL
$sql = "SELECT * FROM ouvrages";

// Préparer la requête avec PDO
$stmt = $pdo->prepare($sql);

// Exécuter la requête
$stmt->execute();

// Récupérer tous les ouvrages
$ouvrages = $stmt->fetchAll();

echo "<pre>";
print_r($ouvrages);
echo "</pre>";

?>
