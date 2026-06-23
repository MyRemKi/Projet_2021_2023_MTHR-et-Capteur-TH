<?php
// accueil_principal_mthr.php

// On démarre la session
session_start();

// On récupère nos variables de session
if (
    isset($_SESSION['utilisateur_db']) &&
    isset($_SESSION['motdepasse_db']) &&
    isset($_SESSION['host_db']) &&
    isset($_SESSION['nom_db'])
) {

    echo '<!DOCTYPE html>';
    echo '<html lang="fr">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<title>MTHR</title>';
    echo '<meta name="author" content="Remi Kalkan">';
    echo '<link rel="stylesheet" type="text/css" href="style/cours_html_css.css">';
    echo '<link rel="stylesheet" type="text/css" href="style/sommaire_vertical.css">';
    echo '</head>';

    echo '<body>';
    echo '<div id="conteneur">';

    echo '<div id="entete">';
    echo "<h1>Affichage de la Température et de l'Humidité Relative des Salles de SN</h1>";
    echo '</div>';

    echo '<div class="frame">';

    echo '<div class="gauche">';
    echo '<ul class="sommaire_vertical">';
    echo '<li><a href="affichage_temperature_interieure.php">T° et HR% en F11</a></li>';
    echo '<li><a href="logout.php">Déconnexion</a></li>';
    echo '</ul>';
    echo '</div>';

    // Affichage de la date en français
    echo '<center>';

    $date = new DateTime('now', new DateTimeZone('Europe/Paris'));

    $formatter = new IntlDateFormatter(
        'fr_FR',
        IntlDateFormatter::FULL,
        IntlDateFormatter::SHORT,
        'Europe/Paris',
        IntlDateFormatter::GREGORIAN,
        "EEEE d MMMM yyyy 'à' HH'h'mm"
    );

    echo $formatter->format($date);

    echo '</center>';
    echo '<br>';

    echo '</div>'; // frame
    echo '</div>'; // conteneur

    echo '</body>';
    echo '</html>';

} else {

    echo 'Les variables ne sont pas déclarées.';

}
?>