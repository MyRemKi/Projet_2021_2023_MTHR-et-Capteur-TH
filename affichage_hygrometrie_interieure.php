<?php
// affichage_temperature_interieure.php

session_start();

// On récupère nos variables de session
if (
    isset($_SESSION['utilisateur_db']) &&
    isset($_SESSION['motdepasse_db']) &&
    isset($_SESSION['host_db']) &&
    isset($_SESSION['nom_db'])
)
{
    echo '<!DOCTYPE html>';
    echo '<html lang="fr">';
    echo '<head>';
    echo '<title>MTHR</title>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="author" content="Eric Laly">';
    echo '<link rel="stylesheet" type="text/css" href="style/cours_html_css.css">';
    echo '<link rel="stylesheet" type="text/css" href="style/sommaire_vertical.css">';
    echo '</head>';

    echo '<body>';
    echo '<div id="conteneur">';

    echo '<div id="entete">';
    echo "<h1>Affichage de la Température et de l'Humidité Relative en F12</h1>";
    echo '</div>';

    echo '<div class="frame">';

    echo '<div class="gauche">';
    echo '<ul class="sommaire_vertical">';
    echo '<li><a href="affichage_temperature_interieure.php">T° et HR% en F11</a></li>';
    echo '<li><a href="affichage_hygrometrie_interieure.php">T° et HR% en F12</a></li>';
    echo '<li><a href="affichage_pression_atmospherique.php">T° et HR% en F13</a></li>';
    echo '<li><a href="logout.php">Déconnexion</a></li>';
    echo '</ul>';
    echo '</div>';

    // Affichage de la date en français
    echo '<center>';

    $jours = array(
        'Sunday'    => 'dimanche',
        'Monday'    => 'lundi',
        'Tuesday'   => 'mardi',
        'Wednesday' => 'mercredi',
        'Thursday'  => 'jeudi',
        'Friday'    => 'vendredi',
        'Saturday'  => 'samedi'
    );

    $mois = array(
        'January'   => 'janvier',
        'February'  => 'février',
        'March'     => 'mars',
        'April'     => 'avril',
        'May'       => 'mai',
        'June'      => 'juin',
        'July'      => 'juillet',
        'August'    => 'août',
        'September' => 'septembre',
        'October'   => 'octobre',
        'November'  => 'novembre',
        'December'  => 'décembre'
    );

    echo $jours[date('l')] . ' '
        . date('d') . ' '
        . $mois[date('F')] . ' '
        . date('Y')
        . ' à '
        . date('H\hi');

    echo '</center>';
    echo '<br>';

    // Connexion à PostgreSQL
    $db = pg_connect(
        'host=' . $_SESSION['host_db'] .
        ' user=' . $_SESSION['utilisateur_db'] .
        ' dbname=' . $_SESSION['nom_db'] .
        ' password=' . $_SESSION['motdepasse_db']
    );

    if (!$db)
    {
        echo 'Erreur de connexion à la base de données.<br>';
    }
    else
    {
        $sql = 'SELECT date_echantillon, temperature, humidite_relative FROM "donnees"';

        $resultat = pg_query($db, $sql);

        if ($resultat)
        {
            $lignes = pg_num_rows($resultat);

            echo $lignes . " valeurs de températures et d'humidités relatives en F12<br><br>";

            if ($lignes > 0)
            {
                echo '<table border="2" cellpadding="2">';
                echo '<tr>';
                echo '<th>Date</th>';
                echo '<th>Température</th>';
                echo '<th>Humidité Relative</th>';
                echo '</tr>';

                while ($ligne = pg_fetch_assoc($resultat))
                {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($ligne['date_echantillon']) . '</td>';
                    echo '<td>' . htmlspecialchars($ligne['temperature']) . ' °C</td>';
                    echo '<td>' . htmlspecialchars($ligne['humidite_relative']) . ' %</td>';
                    echo '</tr>';
                }

                echo '</table>';
            }
            else
            {
                echo 'Aucune donnée trouvée.';
            }
        }
        else
        {
            echo 'Erreur lors de l’exécution de la requête.';
        }

        pg_close($db);
    }

    echo '</div>';
    echo '</div>';

    echo '</body>';
    echo '</html>';
}
else
{
    echo 'Les variables ne sont pas déclarées.';
}
?>