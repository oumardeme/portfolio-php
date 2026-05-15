<?php

require 'fonctions.php';

/*
|--------------------------------------------------------------------------
| TABLEAU DES PROJETS
|--------------------------------------------------------------------------
*/

$projets = [

    [
        'titre' => 'Portfolio Web',
        'description' =>
            'Création d’un portfolio moderne en HTML, CSS et PHP.',

        'image' => 'image/projet&.png',

        'video' => 'videos/video0.mp4',

        'technologies' => [
            'HTML',
            'CSS',
            'PHP'
        ]
    ],

    [
        'titre' => 'Poubelle Intelligente',

        'description' =>
            'Projet Arduino automatisé avec capteur de mouvement.',

        'image' => 'image/projet3.png',

        'video' => 'videos/video.mp4',

        'technologies' => [
            'Arduino',
            'C++',
            'Capteurs'
        ]
    ],

    [
        'titre' => 'Technologies IP',

        'description' =>
            'Projet sur les technologies IP et réseaux informatiques.',

        'image' => 'image/projet0.png',

        'video' => 'videos/video&.mp4',

        'technologies' => [
            'Réseaux',
            'IP',
            'Cisco'
        ]
    ]

];

/*
|--------------------------------------------------------------------------
| RECHERCHE
|--------------------------------------------------------------------------
*/

$mot_cle = nettoyer($_GET['q'] ?? '');

$resultats = [];

if ($mot_cle !== '') {

    foreach ($projets as $projet) {

        if (

            stripos(
                $projet['titre'],
                $mot_cle
            ) !== false ||

            stripos(
                $projet['description'],
                $mot_cle
            ) !== false

        ) {

            $resultats[] = $projet;
        }
    }

} else {

    $resultats = $projets;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Découvrez les projets web, réseaux et Arduino réalisés par Oumar Déme."
    >

    <title>
        Projets | Oumar Déme
    </title>

    <!-- GOOGLE FONTS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- FONT AWESOME -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- NAVIGATION -->
    <?php require 'composants/navigation.php'; ?>
    <button onclick="toggleMenu()" class="menu-btn">
    ☰
</button>

    <!-- HERO -->
    <section class="projects-hero">

        <div class="container">

            <h1>
                Mes Projets
            </h1>

            <p>
                Découvrez quelques projets réalisés
                en développement web, réseaux
                et systèmes embarqués.
            </p>

        </div>

    </section>

    <!-- SECTION PROJETS -->
    <section class="projects-section">

        <div class="container">

            <!-- RECHERCHE -->
            <form method="GET" class="search-form">

                <input
                    type="text"
                    name="q"
                    placeholder="Rechercher un projet..."
                    value="<?= htmlspecialchars($mot_cle) ?>"
                >

                <button
                    type="submit"
                    class="btn"
                >
                    <i class="fas fa-search"></i>
                    Rechercher
                </button>

            </form>

            <!-- RESULTATS -->
            <div class="projects-container">

                <?php if (!empty($resultats)) : ?>

                    <?php foreach ($resultats as $projet) : ?>

                        <div class="project-card">

                            <!-- IMAGE -->
                            <div class="project-image">

                                <img
                                    src="<?= htmlspecialchars($projet['image']) ?>"
                                    alt="<?= htmlspecialchars($projet['titre']) ?>"
                                    loading="lazy"
                                >

                            </div>

                            <!-- CONTENU -->
                            <div class="project-content">

                                <h2>
                                    <?= htmlspecialchars($projet['titre']) ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars($projet['description']) ?>
                                </p>

                                <!-- VIDEO -->
                                <video controls>

                                    <source
                                        src="<?= htmlspecialchars($projet['video']) ?>"
                                        type="video/mp4"
                                    >

                                    Votre navigateur
                                    ne supporte pas la vidéo.

                                </video>

                                <!-- TECHNOLOGIES -->
                                <div class="technologies">

                                    <?php foreach ($projet['technologies'] as $tech) : ?>

                                        <span class="badge">

                                            <?= htmlspecialchars($tech) ?>

                                        </span>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else : ?>

                    <div class="empty">

                        <i class="fas fa-folder-open"></i>

                        <p>
                            PROJETS RÉALISÉS.


                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php require 'composants/pied-de-page.php'; ?>

    <!-- SCRIPT -->
    <script src="scripts.js"></script>

</body>

</html>