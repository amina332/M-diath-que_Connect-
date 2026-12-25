
<?php

session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

require_once 'db.php';

// Récupérer le texte saisi dans la recherche
$recherche = "";

if (isset($_GET['recherche'])) {
    $recherche = trim($_GET['recherche']);
}

// Vérifier si l'utilisateur a effectué une recherche
if ($recherche != "") {

    // Rechercher par titre ou par auteur
    $sql = "SELECT * FROM ouvrages
            WHERE titre LIKE :titre
            OR auteur LIKE :auteur";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':titre' => '%' . $recherche . '%',
        ':auteur' => '%' . $recherche . '%'
    ]);

} else {

    // Récupérer les 5 premiers ouvrages
    $sql = "SELECT * FROM ouvrages LIMIT 5";

    $stmt = $pdo->prepare($sql);

    $stmt->execute();
}

// Récupérer les résultats
$ouvrages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - Espace Membre</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex gap-5 p-5">
    <!-- Sidebar -->
    <aside class="bg-white w-64 p-5 rounded-lg shadow-md">

        <h2 class="text-xl font-bold text-green-600 mb-6">
            Médiathèque Connect
        </h2>

        <nav class="flex flex-col gap-4">

            <a href="index.php" class="p-3 rounded hover:bg-gray-100">
                Accueil
            </a>

            <a href="ouvrages.php" class="p-3 rounded hover:bg-gray-100">
                Catalogue des ouvrages
            </a>

            <a href="ajouter_ouvrage.php" class="p-3 bg-green-600 text-white rounded hover:bg-green-700">
                + Ajouter un ouvrage
            </a>

        </nav>

    </aside>
    <div class="bg-white p-8 rounded-lg shadow-md text-center w-full max-w-5xl">

        <h1 class="text-2xl font-bold text-green-600 mb-3">
            Bienvenue, <?= htmlspecialchars($email) ?> !
        </h1>

        <h2 class="text-xl font-bold mb-4">Catalogue des ouvrages</h2>

        <!-- Formulaire de recherche -->
        <form method="GET" action="" class="mb-5 flex gap-2">

            <input type="text" name="recherche" placeholder="Rechercher par titre ou auteur..."
                value="<?= htmlspecialchars($recherche) ?>" class="border border-gray-300 rounded p-2 flex-1">

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-600">
                Rechercher
            </button>

        </form>

        <!-- Tableau des ouvrages -->
        <table class="w-full border-collapse border border-gray-300">

            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Titre</th>
                    <th class="border p-2">Auteur</th>
                    <th class="border p-2">ISBN</th>
                    <th class="border p-2">Année</th>
                    <th class="border p-2">Exemplaires</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($ouvrages) > 0): ?>

                    <?php foreach ($ouvrages as $ouvrage): ?>

                        <tr>
                            <td class="border p-2">
                                <?= htmlspecialchars($ouvrage['titre']) ?>
                            </td>

                            <td class="border p-2">
                                <?= htmlspecialchars($ouvrage['auteur']) ?>
                            </td>

                            <td class="border p-2">
                                <?= htmlspecialchars($ouvrage['isbn']) ?>
                            </td>

                            <td class="border p-2">
                                <?= htmlspecialchars($ouvrage['annee_publication']) ?>
                            </td>

                            <td class="border p-2">
                                <?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="border p-2 text-center">
                            Aucun ouvrage trouvé.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <!-- Lien pour se déconnecter -->
        <a href="logout.php"
            class="inline-block bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700 font-medium mt-5">
            Se déconnecter
        </a>

    </div>

</body>

</html>
