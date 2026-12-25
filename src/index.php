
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

if (isset($_GET['recherche'])) {    //isset pour verifier si il exist    get pour demander l info
    $recherche = trim($_GET['recherche']);
}

// Vérifier si une recherche a été effectuée
if ($recherche != "") {     //si la recherche n est pas vide  execute le code suivant

    $sql = "SELECT * FROM ouvrages
            WHERE titre LIKE :titre    
            OR auteur LIKE :auteur";     //likerecherche un texte dans une colone

    $stmt = $pdo->prepare($sql);    //pdo sert a connecter php a bd
//executer la recherche
    $stmt->execute([
        ':titre' => '%' . $recherche . '%',    // % meme si il est vide  - PHP% : le texte commence par PHP.- %PHP : le texte se termine par PHP.- %PHP% : le texte contient PHP n'importe où.
        ':auteur' => '%' . $recherche . '%'
    ]);

} else {

    // Récupérer les 5 premiers ouvrages
    $sql = "SELECT * FROM ouvrages LIMIT 5";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}
//recuperer la resultat (les ouvrages)
$ouvrages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Accueil - Médiathèque Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-56 bg-[#252D36] text-gray-300 flex flex-col">

            <div class="p-6 border-b border-gray-700">
                <h2 class="text-white text-xl font-bold">
                    <span class="text-cyan-400">M</span>
                    Médiathèque
                </h2>
                <p class="text-xs text-gray-400 mt-1">CONNECT</p>
            </div>

            <nav class="flex-1 py-5">

                <a href="index.php"
                    class="block px-6 py-3 bg-[#34414D] text-cyan-400 border-l-4 border-cyan-400">
                    <span class="mr-3"></span> Accueil
                </a>

                <a href="ouvrages.php"
                    class="block px-6 py-3 hover:bg-gray-700 hover:text-white">
                    <span class="mr-3"></span> Catalogue
                </a>

                <a href="ajouter_ouvrage.php"
                    class="block px-6 py-3 hover:bg-gray-700 hover:text-white">
                    <span class="mr-3"></span> Ajouter un ouvrage
                </a>

            </nav>

            <div class="p-5 border-t border-gray-700">
                <a href="logout.php" class="text-sm hover:text-white">
                     Se déconnecter
                </a>
            </div>

        </aside>

        <!-- Contenu principal -->
        <div class="flex-1 flex flex-col">

            <!-- Barre supérieure -->
            <header class="bg-white h-16 flex items-center justify-between px-8 border-b">

                

                <div class="text-sm text-gray-600">
                    <span class="font-semibold">
                        <?= htmlspecialchars($email) ?>
                    </span>
                    <span class="ml-2">⌄</span>
                </div>

            </header>

            <!-- Zone de contenu -->
            <main class="p-8">

                <h1 class="text-2xl font-semibold text-gray-800 mb-2">
                    Bienvenue dans votre espace
                </h1>

                <p class="text-gray-500 mb-8">
                    Gérez et consultez les ouvrages de votre médiathèque.
                </p>

                <div class="bg-white rounded-lg shadow-sm p-8">

                    <div class="flex justify-between items-center border-b pb-5 mb-6">

                        <h2 class="text-xl font-semibold text-gray-700">
                            Catalogue des ouvrages
                        </h2>

                        <a href="ajouter_ouvrage.php"
                            class="bg-[#24B6CF] text-white px-4 py-2 rounded text-sm hover:bg-[#159DB5]">
                             Ajouter un ouvrage
                        </a>

                    </div>

                    <!-- Formulaire de recherche -->
                    <form method="GET" action="" class="flex gap-3 mb-6">

                        <input
                            type="text"
                            name="recherche"
                            placeholder="Rechercher par titre ou auteur..."
                            value="<?= htmlspecialchars($recherche) ?>"
                            class="flex-1 border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500"
                        >

                        <button type="submit"
                            class="bg-[#24B6CF] text-white px-6 py-3 rounded text-sm hover:bg-[#159DB5]">
                            Rechercher
                        </button>

                    </form>

                    <!-- Tableau des ouvrages -->
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm text-left">

                            <thead class="bg-[#252D36] text-white">

                                <tr>
                                    <th class="p-4">Titre</th>
                                    <th class="p-4">Auteur</th>
                                    <th class="p-4">ISBN</th>
                                    <th class="p-4">Année</th>
                                    <th class="p-4">Exemplaires</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php if (count($ouvrages) > 0): ?>

                                    <?php foreach ($ouvrages as $ouvrage): ?>

                                        <tr class="border-b hover:bg-gray-50">

                                            <td class="p-4">
                                                <?= htmlspecialchars($ouvrage['titre']) ?>
                                            </td>

                                            <td class="p-4">
                                                <?= htmlspecialchars($ouvrage['auteur']) ?>
                                            </td>

                                            <td class="p-4">
                                                <?= htmlspecialchars($ouvrage['isbn']) ?>
                                            </td>

                                            <td class="p-4">
                                                <?= htmlspecialchars($ouvrage['annee_publication']) ?>
                                            </td>

                                            <td class="p-4">
                                                <?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" class="p-6 text-center text-gray-500">
                                            Aucun ouvrage trouvé.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </main>

        </div>

    </div>

</body>
</html>
