<?php

require 'fonctions.php';

/*
|--------------------------------------------------------------------------
| FORMULAIRE CONTACT
|--------------------------------------------------------------------------
*/

$erreurs_contact = [];
$succes_contact = false;

$nom = '';
$email = '';
$message = '';

/*
|--------------------------------------------------------------------------
| FORMULAIRE PROJET
|--------------------------------------------------------------------------
*/

$erreurs_projet = [];
$succes_projet = false;

$nom_complet = '';
$email_projet = '';
$nom_projet = '';
$description_projet = '';

/*
|--------------------------------------------------------------------------
| TRAITEMENT FORMULAIRES
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    |--------------------------------------------------------------------------
    | CONTACT
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['envoyer_contact'])) {

        $nom = nettoyer($_POST['nom'] ?? '');
        $email = nettoyer($_POST['email'] ?? '');
        $message = nettoyer($_POST['message'] ?? '');

        if (!champ_requis($nom)) {
            $erreurs_contact['nom'] =
                'Le nom est obligatoire.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs_contact['email'] =
                'Adresse email invalide.';
        }

        if (!champ_requis($message)) {
            $erreurs_contact['message'] =
                'Le message est obligatoire.';
        }

        if (empty($erreurs_contact)) {

            $succes_contact = true;

            /*
            |--------------------------------------------------------------------------
            | ENVOI EMAIL (OPTIONNEL)
            |--------------------------------------------------------------------------
            */

            /*
            $destinataire = "contact@monsite.com";

            $sujet = "Nouveau message de contact";

            $contenu = "
            Nom : $nom

            Email : $email

            Message :
            $message
            ";

            $headers = "From: $email";

            mail(
                $destinataire,
                $sujet,
                $contenu,
                $headers
            );
            */
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DEMANDE DE PROJET
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['envoyer_projet'])) {

        $nom_complet = nettoyer($_POST['nom_complet'] ?? '');

        $email_projet = nettoyer(
            $_POST['email_projet'] ?? ''
        );

        $nom_projet = nettoyer(
            $_POST['nom_projet'] ?? ''
        );

        $description_projet = nettoyer(
            $_POST['description_projet'] ?? ''
        );

        if (!champ_requis($nom_complet)) {

            $erreurs_projet['nom_complet'] =
                'Le nom complet est obligatoire.';
        }

        if (
            !filter_var(
                $email_projet,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $erreurs_projet['email_projet'] =
                'Adresse email invalide.';
        }

        if (!champ_requis($nom_projet)) {

            $erreurs_projet['nom_projet'] =
                'Le nom du projet est obligatoire.';
        }

        if (!champ_requis($description_projet)) {

            $erreurs_projet['description_projet'] =
                'La description du projet est obligatoire.';
        }

        if (empty($erreurs_projet)) {

            $succes_projet = true;
        }
    }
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
        content="Contactez Oumar Déme pour vos projets web, collaborations ou demandes d'information."
    >

    <title>Contact | Oumar Déme</title>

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

    <!-- HERO CONTACT -->
    <section class="contact-hero">

        <div class="container">

            <h1>
                Contactez-moi
            </h1>

            <p>
                Une question, un projet ou une collaboration ?
                N'hésitez pas à m'envoyer un message.
            </p>

        </div>

    </section>

    <!-- CONTACT -->
    <section class="contact-section">

        <div class="container">

            <div class="contact-grid">

                <!-- FORMULAIRE CONTACT -->
                <div class="contact-card">

                    <h2>
                        Envoyer un message
                    </h2>

                    <?php if ($succes_contact) : ?>

                        <div class="succes">

                            <i class="fas fa-check-circle"></i>

                            Votre message a été envoyé avec succès.

                        </div>

                    <?php endif; ?>

                    <form method="POST" class="contact-form">

                        <!-- NOM -->
                        <div class="form-group">

                            <label>
                                Nom
                            </label>

                            <input
                                type="text"
                                name="nom"
                                placeholder="Votre nom"
                                value="<?= htmlspecialchars($nom) ?>"
                            >

                            <?php if (isset($erreurs_contact['nom'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_contact['nom'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- EMAIL -->
                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="Votre email"
                                value="<?= htmlspecialchars($email) ?>"
                            >

                            <?php if (isset($erreurs_contact['email'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_contact['email'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- MESSAGE -->
                        <div class="form-group">

                            <label>
                                Message
                            </label>

                            <textarea
                                name="message"
                                rows="6"
                                placeholder="Votre message..."
                            ><?= htmlspecialchars($message) ?></textarea>

                            <?php if (isset($erreurs_contact['message'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_contact['message'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <button
                            type="submit"
                            name="envoyer_contact"
                            class="btn"
                        >
                            Envoyer le message
                        </button>

                    </form>

                </div>

                <!-- FORMULAIRE PROJET -->
                <div class="contact-card">

                    <h2>
                        Demande de projet
                    </h2>

                    <?php if ($succes_projet) : ?>

                        <div class="succes">

                            <i class="fas fa-check-circle"></i>

                            Votre demande de projet a été envoyée.

                        </div>

                    <?php endif; ?>

                    <form method="POST" class="project-form">

                        <!-- NOM -->
                        <div class="form-group">

                            <label>
                                Nom complet
                            </label>

                            <input
                                type="text"
                                name="nom_complet"
                                placeholder="Votre nom complet"
                                value="<?= htmlspecialchars($nom_complet) ?>"
                            >

                            <?php if (isset($erreurs_projet['nom_complet'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_projet['nom_complet'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- EMAIL -->
                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email_projet"
                                placeholder="Votre adresse email"
                                value="<?= htmlspecialchars($email_projet) ?>"
                            >

                            <?php if (isset($erreurs_projet['email_projet'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_projet['email_projet'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- PROJET -->
                        <div class="form-group">

                            <label>
                                Nom du projet
                            </label>

                            <input
                                type="text"
                                name="nom_projet"
                                placeholder="Titre du projet"
                                value="<?= htmlspecialchars($nom_projet) ?>"
                            >

                            <?php if (isset($erreurs_projet['nom_projet'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_projet['nom_projet'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <!-- DESCRIPTION -->
                        <div class="form-group">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description_projet"
                                rows="6"
                                placeholder="Décrivez votre projet..."
                            ><?= htmlspecialchars($description_projet) ?></textarea>

                            <?php if (isset($erreurs_projet['description_projet'])) : ?>

                                <p class="erreur">
                                    <?= $erreurs_projet['description_projet'] ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <button
                            type="submit"
                            name="envoyer_projet"
                            class="btn"
                        >
                            Soumettre la demande
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

    <!-- RECHERCHE -->
    <section class="search-section">

        <div class="container">

            <div class="search-card">

                <h2>
                    Rechercher un projet
                </h2>

                <form
                    method="GET"
                    action="projets.php"
                    class="search-form"
                >

                    <input
                        type="text"
                        name="q"
                        placeholder="Nom ou mot-clé du projet"
                        required
                    >

                    <button type="submit" class="btn">
                        Rechercher
                    </button>

                </form>

            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <?php require 'composants/pied-de-page.php'; ?>

    <!-- SCRIPT -->
    <script src="scripts.js"></script>

</body>

</html>