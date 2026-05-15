```php id="0i0xwz"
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
        content="Portfolio de Oumar Déme, développeur web et étudiant en génie logiciel."
    >

    <title>Oumar Déme | Développeur Web</title>

    <!-- Favicon -->
    <link rel="icon" href="image/favicon.png">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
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

    <!-- HERO -->
    <section class="hero">

        <div class="container hero-content">

            <!-- TEXTE -->
            <div class="hero-text">

                <p class="subtitle">
                    👋 Bonjour, je suis
                </p>

                <h1>
                    Oumar Déme
                </h1>

                <h2>
                    Développeur Web & Étudiant en Génie Logiciel
                </h2>

                <p class="description">
                    Je conçois des sites web modernes,
                    rapides et responsives.
                </p>

                <!-- BOUTONS -->
                <div class="hero-buttons">

                    <a href="projets.php" class="btn">
                        Voir mes projets
                    </a>

                    <a href="cv.php" class="btn btn-outline">
                        Voir mon CV
                    </a>

                    <a href="contact.php" class="btn">
                        Contact
                    </a>

                </div>

                <!-- RÉSEAUX -->
                <div class="social-icons">

                    <a
                        href="https://github.com/"
                        target="_blank"
                    >
                        <i class="fab fa-github"></i>
                    </a>

                    <a
                        href="https://linkedin.com/"
                        target="_blank"
                    >
                        <i class="fab fa-linkedin"></i>
                    </a>

                    <a
                        href="https://facebook.com/"
                        target="_blank"
                    >
                        <i class="fab fa-facebook"></i>
                    </a>

                    <a
                        href="https://instagram.com/"
                        target="_blank"
                    >
                        <i class="fab fa-instagram"></i>
                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- A PROPOS -->
    <section class="about container">

        <h2 class="section-title">
            À propos de moi
        </h2>

        <p class="about-text">

            Étudiant passionné par le développement web,
            le design moderne et les nouvelles technologies.

        </p>

    </section>

    <!-- SERVICES -->
    <section class="services container">

        <h2 class="section-title">
            Mes Services
        </h2>

        <div class="service-content">

            <div class="service-card">

                <i class="fas fa-code"></i>

                <h3>
                    Développement Web
                </h3>

                <p>
                    Création de sites modernes avec
                    HTML, CSS, JavaScript et PHP.
                </p>

            </div>

            <div class="service-card">

                <i class="fas fa-mobile-alt"></i>

                <h3>
                    Responsive Design
                </h3>

                <p>
                    Interfaces adaptées aux mobiles
                    et ordinateurs.
                </p>

            </div>

            <div class="service-card">

                <i class="fas fa-network-wired"></i>

                <h3>
                    Réseaux
                </h3>

                <p>
                    Administration réseau et sécurité.
                </p>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php require 'composants/pied-de-page.php'; ?>

    <!-- SCRIPT -->
    <script src="scripts.js"></script>

</body>

</html>
```
