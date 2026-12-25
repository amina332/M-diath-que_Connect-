<?php

session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {    //isset comme existe
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

require_once 'db.php';

$message = "";

// Vérifier si le formulaire a été envoyé
if (isset($_POST['ajouter'])) {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn = trim($_POST['isbn']);
    $annee = $_POST['annee_publication'];
    $exemplaires = $_POST['nombre_exemplaires'];

    if (                               //verification du champs
        !empty($titre) &&                  //titre n est pas vide
        !empty($auteur) &&
        !empty($isbn) &&
        $annee !== "" &&
        $exemplaires !== ""
    ) {
//enregistrer le livre dans bd
        $sql = "INSERT INTO ouvrages
                (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                VALUES (:titre, :auteur, :isbn, :annee, :exemplaires)";

        $stmt = $pdo->prepare($sql);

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
    <title>Nouvel ouvrage - Médiathèque Connect</title>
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

                <a href="index.php" class="block px-6 py-3 hover:bg-gray-700 hover:text-white">
                    <span class="mr-3"></span> Accueil
                </a>

                <a href="ouvrages.php" class="block px-6 py-3 hover:bg-gray-700 hover:text-white">
                    <span class="mr-3"></span> Catalogue
                </a>

                <a href="ajouter_ouvrage.php"
                    class="block px-6 py-3 bg-[#34414D] text-cyan-400 border-l-4 border-cyan-400">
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

                <span class="text-gray-400 text-xl">☰</span>

                <div class="text-sm text-gray-600">
                    <span class="font-semibold">
                        <?= htmlspecialchars($email) ?>
                    </span>
                    <span class="ml-2">⌄</span>
                </div>

            </header>

            <!-- Zone de contenu -->
            <main class="p-8">

                <h1 class="text-2xl font-semibold text-gray-800 mb-8">
                    Nouvel ouvrage
                </h1>

                <div class="bg-white rounded-lg shadow-sm p-8">

                    <?php if ($message != ""): ?>
                        <p class="mb-6 bg-emerald-100 text-emerald-700 p-3 rounded">
                            <?= htmlspecialchars($message) ?>
                        </p>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                            <!-- Informations de l'ouvrage -->
                            <div class="lg:col-span-2">

                                <div class="flex justify-between items-center border-b pb-4 mb-6">
                                    <h2 class="font-semibold text-gray-700">
                                        Informations de l'ouvrage
                                    </h2>
                                    <span class="text-xs text-gray-400">
                                        * Champs obligatoires
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                    <div>
                                        <label class="block text-sm text-gray-600 mb-2">
                                            Titre *
                                        </label>
                                        <input type="text" name="titre" required placeholder="Nom de l'ouvrage"
                                            class="w-full border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm text-gray-600 mb-2">
                                            Auteur *
                                        </label>
                                        <input type="text" name="auteur" required placeholder="Nom de l'auteur"
                                            class="w-full border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm text-gray-600 mb-2">
                                            ISBN *
                                        </label>
                                        <input type="text" name="isbn" required placeholder="Ex : 9781234567890"
                                            class="w-full border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm text-gray-600 mb-2">
                                            Année de publication *
                                        </label>
                                        <input type="number" name="annee_publication" required placeholder="Ex : 2024"
                                            class="w-full border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm text-gray-600 mb-2">
                                            Nombre d'exemplaires *
                                        </label>
                                        <input type="number" name="nombre_exemplaires" min="0" required
                                            placeholder="Ex : 5"
                                            class="w-full border border-gray-300 rounded p-3 text-sm focus:outline-none focus:border-cyan-500">
                                    </div>

                                </div>

                            </div>



                        </div>

                        <!-- Boutons -->
                        <div class="border-t mt-8 pt-6 flex justify-end gap-3">

                            <a href="index.php"
                                class="px-5 py-3 text-sm text-gray-600 border rounded hover:bg-gray-100">
                                Annuler
                            </a>

                            <button type="submit" name="ajouter"
                                class="px-6 py-3 text-sm text-white bg-[#24B6CF] rounded hover:bg-[#159DB5]">
                                + Ajouter l'ouvrage
                            </button>

                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

</body>

</html>