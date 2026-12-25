<?php

require_once "db.php";

$message = "";

// Vérifier si le formulaire a été envoyé
if (isset($_POST['ajouter'])) {

    // Récupérer les informations du formulaire
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn = trim($_POST['isbn']);
    $annee = $_POST['annee_publication'];
    $exemplaires = $_POST['nombre_exemplaires'];

    // Vérifier si les champs sont remplis
    if (
        !empty($titre) &&
        !empty($auteur) &&
        !empty($isbn) &&
        !empty($annee) &&
        !empty($exemplaires)
    ) {

        // Préparer la requête SQL
        $sql = "INSERT INTO ouvrages
                (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (:titre, :auteur, :isbn, :annee, :exemplaires)";

        $stmt = $pdo->prepare($sql);

        // Exécuter la requête
        $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':isbn' => $isbn,
            ':annee' => $annee,
            ':exemplaires' => $exemplaires
        ]);

        $message = "Ouvrage ajouté avec succès !";

    } else {

        $message = "Veuillez remplir tous les champs.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un ouvrage</title>
</head>

<body>

    <h1>Ajouter un ouvrage</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>Titre :</label>
        <input type="text" name="titre" required>
        <br><br>

        <label>Auteur :</label>
        <input type="text" name="auteur" required>
        <br><br>

        <label>ISBN :</label>
        <input type="text" name="isbn" required>
        <br><br>

        <label>Année de publication :</label>
        <input type="number" name="annee_publication" required>
        <br><br>

        <label>Nombre d'exemplaires :</label>
        <input type="number" name="nombre_exemplaires" required>
        <br><br>

        <button type="submit" name="ajouter">Ajouter</button>

    </form>

</body>
</html>