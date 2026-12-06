
<?php
$serveurs = [
    "api-01" => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02" => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod" => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01" => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02" => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

$total_online_servers = 0;
$somme_scores = 0;
$best_serv = "";
$best_score = -1;

foreach ($serveurs as $nom => $serveur) {
    $score = 100 - ($serveur["cpu"] + $serveur["ram"]) / 2;

    if ($serveur["status"] == "1") {
        $total_online_servers++;
    }

    $somme_scores += $score;

    if ($score > $best_score) {
        $best_score = $score;
        $best_serv = $nom;
    }
}

$moy_scores = $somme_scores / count($serveurs);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>

<table border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php
    foreach ($serveurs as $nom => $serveur) {
        $cpu = $serveur["cpu"];
        $ram = $serveur["ram"];
        $status = $serveur["status"];

        $score = 100 - ($cpu + $ram) / 2;

        if ($status == "0") {
            $etat = "ATTENTION";
            $couleur = "gray";
            $statusTexte = "offline";
        } elseif ($cpu > 85 || $ram > 90) {
            $etat = "CRITIQUE";
            $couleur = "lightcoral";
            $statusTexte = "online";
        } elseif ($score >= 50) {
            $etat = "OK";
            $couleur = "lightgreen";
            $statusTexte = "online";
        } else {
            $etat = "ATTENTION";
            $couleur = "orange";
            $statusTexte = "online";
        }
    ?>

    <tr style="background-color: <?php echo $couleur; ?>;">
        <td><?php echo $nom; ?></td>
        <td><?php echo $cpu; ?></td>
        <td><?php echo $ram; ?></td>
        <td><?php echo $statusTexte; ?></td>
        <td><?php echo $score; ?></td>
        <td><?php echo $etat; ?></td>
    </tr>

    <?php } ?>

</table>

<h3>Résumé</h3>

<p>
    Serveurs online:
    <?php echo $total_online_servers; ?>
</p>

<p>
    Score moyen:
    <?php echo $moy_scores; ?>
</p>

<p>
    Meilleur serveur:
    <?php echo $best_serv . " (" . $best_score . ")"; ?>
</p>

</body>
</html>