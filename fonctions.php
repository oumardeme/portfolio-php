<?php

/*
|--------------------------------------------------------------------------
| NETTOYAGE DES DONNÉES
|--------------------------------------------------------------------------
*/

/**
 * Nettoie une donnée envoyée par un formulaire.
 * - Supprime les espaces inutiles
 * - Protège contre les injections HTML
 */
function nettoyer(string $valeur): string
{
    return htmlspecialchars(trim($valeur));
}

/*
|--------------------------------------------------------------------------
| VALIDATION DES CHAMPS
|--------------------------------------------------------------------------
*/

/**
 * Vérifie qu’un champ n’est pas vide.
 */
function champ_requis(string $valeur): bool
{
    return !empty(trim($valeur));
}

/**
 * Vérifie si une adresse email est valide.
 */
function email_valide(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/*
|--------------------------------------------------------------------------
| RECHERCHE DANS LES PROJETS
|--------------------------------------------------------------------------
*/

/**
 * Filtre une liste de projets selon un mot-clé.
 *
 * @param array $projets  Liste des projets
 * @param string $motCle   Mot-clé de recherche
 * @return array           Résultat filtré
 */
function filtrer_projets(array $projets, string $motCle): array
{
    $resultats = [];

    $motCle = strtolower(trim($motCle));

    if ($motCle === '') {
        return $projets;
    }

    foreach ($projets as $projet) {

        $titre = strtolower($projet['titre'] ?? '');
        $description = strtolower($projet['description'] ?? '');

        if (
            str_contains($titre, $motCle) ||
            str_contains($description, $motCle)
        ) {
            $resultats[] = $projet;
        }
    }

    return $resultats;
}

/*
|--------------------------------------------------------------------------
| AIDE POUR AFFICHAGE SÉCURISÉ
|--------------------------------------------------------------------------
*/

/**
 * Affiche une valeur de manière sécurisée dans le HTML.
 */
function e(string $valeur): string
{
    return htmlspecialchars($valeur);
}
?>