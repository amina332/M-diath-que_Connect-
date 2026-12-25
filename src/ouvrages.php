
<?php

require_once "config/database.php";

// Récupérer les ouvrages depuis la base de données
$sql = "SELECT * FROM ouvrages";

// Préparer la requête
$stmt = $pdo->prepare($sql);

// Exécuter la requête
$stmt->execute();

// Récupérer tous les ouvrages
$ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des ouvrages</title>
</head>
<body>

    <h1>Liste des ouvrages</h1>

    <?php if (count($ouvrages) > 0): ?>

        <?php foreach ($ouvrages as $ouvrage): ?>

            <h3>
                <?= htmlspecialchars($ouvrage["titre"]) ?>
            </h3>

            <p>
                Auteur : <?= htmlspecialchars($ouvrage["auteur"]) ?>
            </p>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun ouvrage disponible.</p>

    <?php endif; ?>

</body>
</html>
