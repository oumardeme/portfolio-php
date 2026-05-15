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
        content="Découvrez le parcours, les compétences et la passion de Oumar Déme, développeur web et étudiant en génie logiciel."
    >

    <title>À propos | Oumar Déme</title>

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

    <!-- ABOUT -->
    <section class="about-page">

        <div class="container about-content">

            <!-- TEXTE -->
            <div class="about-text">

                <p class="subtitle">
                    👨‍💻 À propos de moi
                </p>

                <h1>
                    Oumar Déme
                </h1>

                <h2>
                    Étudiant en Génie Logiciel & Administration Réseaux
                </h2>

                <p>

                    Je suis étudiant en Licence 2 à l'ESTM,
                    passionné par le développement web,
                    les réseaux informatiques
                    et les nouvelles technologies.

                    J’aime concevoir des sites modernes,
                    responsives et performants tout en
                    développant mes compétences
                    en programmation et administration système.

                </p>

                <a href="contact.php" class="btn">
                    Me contacter
                </a>

            </div>

            <!-- IMAGE -->
            <div class="about-image">

                <img
                    src="image/image.png"
                    alt="Portrait de Oumar Déme"
                    loading="lazy"
                >

            </div>

        </div>

    </section>

    <!-- PARCOURS -->
    <section class="parcours">

        <div class="container">

            <h2 class="section-title">
                Parcours Académique
            </h2>

            <div class="parcours-content">

                <div class="parcours-card">

                    <i class="fas fa-graduation-cap"></i>

                    <h3>
                        Baccalauréat Scientifique
                    </h3>

                    <p>
                        Obtention du baccalauréat
                        dans une série scientifique.
                    </p>

                </div>

                <div class="parcours-card">

                    <i class="fas fa-university"></i>

                    <h3>
                        Études à l'ESTM
                    </h3>

                    <p>
                        Formation en Génie Logiciel
                        et Administration Réseaux.
                    </p>

                </div>

                <div class="parcours-card">

                    <i class="fas fa-laptop-code"></i>

                    <h3>
                        Développement Web
                    </h3>

                    <p>
                        Création de projets web modernes
                        avec plusieurs technologies.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- COMPÉTENCES -->
    <section class="skills">

        <div class="container">

            <h2 class="section-title">
                Mes Compétences
            </h2>

            <div class="competences">

                <div class="card">
                    <i class="fab fa-html5"></i>
                    <h3>HTML5</h3>
                </div>

                <div class="card">
                    <i class="fab fa-css3-alt"></i>
                    <h3>CSS3</h3>
                </div>

                <div class="card">
                    <i class="fab fa-js"></i>
                    <h3>JavaScript</h3>
                </div>

                <div class="card">
                    <i class="fab fa-java"></i>
                    <h3>Java</h3>
                </div>

                <div class="card">
                    <i class="fab fa-python"></i>
                    <h3>Python</h3>
                </div>

                <div class="card">
                    <i class="fas fa-database"></i>
                    <h3>PHP & SQL</h3>
                </div>

                <div class="card">
                    <i class="fas fa-project-diagram"></i>
                    <h3>Merise</h3>
                </div>

                <div class="card">
                    <i class="fas fa-microchip"></i>
                    <h3>Arduino</h3>
                </div>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php require 'composants/pied-de-page.php'; ?>

    <!-- SCRIPT -->
    <script src="scripts.js"></script>

</body>

</html>