<?php
session_start();

if (
    isset($_SESSION['utilisateur_db']) &&
    isset($_SESSION['motdepasse_db']) &&
    isset($_SESSION['host_db']) &&
    isset($_SESSION['nom_db'])
)
{
    echo '<html><head>';
    echo '<title>MTHR</title>';
    echo '<meta charset="UTF-8">';
    echo '<link rel="stylesheet" href="style/cours_html_css.css">';
    echo '<link rel="stylesheet" href="style/sommaire_vertical.css">';
    echo '</head><body>';

    echo '<div id="conteneur">';
    echo '<div id="entete"><h1>Température et Humidité F11</h1></div>';
    echo '<div class="frame">';

    echo '<div class="gauche">
            <ul class="sommaire_vertical">
                <li><a href="affichage_temperature_interieure.php">F11</a></li>
                <li><a href="logout.php">Déconnexion</a></li>
            </ul>
          </div>';

    // Date FR sans strftime
    $jours = [
        'Sunday'=>'dimanche','Monday'=>'lundi','Tuesday'=>'mardi',
        'Wednesday'=>'mercredi','Thursday'=>'jeudi','Friday'=>'vendredi','Saturday'=>'samedi'
    ];

    $mois = [
        'January'=>'janvier','February'=>'février','March'=>'mars','April'=>'avril',
        'May'=>'mai','June'=>'juin','July'=>'juillet','August'=>'août',
        'September'=>'septembre','October'=>'octobre','November'=>'novembre','December'=>'décembre'
    ];

    echo '<center>'
        .$jours[date('l')].' '.date('d').' '
        .$mois[date('F')].' '.date('Y').' à '.date('H\hi')
        .'</center><br>';

    // 🔥 CONNEXION MYSQL (IMPORTANT)
    $db = new mysqli(
        $_SESSION['host_db'],
        $_SESSION['utilisateur_db'],
        $_SESSION['motdepasse_db'],
        $_SESSION['nom_db']
    );

    if ($db->connect_error)
    {
        die("Erreur connexion DB : " . $db->connect_error);
    }

    $sql = "SELECT date_echantillon, temperature, humidite_relative
            FROM donnees
            ORDER BY id_donnees DESC";

    $result = $db->query($sql);

    if ($result)
    {
        echo "<center>";
        echo "<table border='2' cellpadding='2'>";
        echo "<tr><td>Date</td><td>Température</td><td>Humidité</td></tr>";

        while ($row = $result->fetch_assoc())
        {
            echo "<tr>
                    <td>{$row['date_echantillon']}</td>
                    <td>{$row['temperature']} °C</td>
                    <td>{$row['humidite_relative']} %</td>
                  </tr>";
        }

        echo "</table></center>";
    }

    echo '</div></div></body></html>';
}
else
{
    echo "Session non valide";
}
?>