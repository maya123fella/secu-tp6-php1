
<?php
$etudiantsNote = [
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>

<table border="1">
    <tr>
        <th>Etudiant</th>
        <th>Note</th>
    </tr>

    <?php
    foreach ($etudiantsNote as $nom => $note) {
        if ($note >= 10) {
            $couleur = "lightgreen";
        } else {
            $couleur = "lightcoral";
        }
    ?>

    <tr style="background-color: <?php echo $couleur; ?>;">
        <td><?php echo $nom; ?></td>
        <td><?php echo $note; ?></td>
    </tr>

    <?php } ?>

</table>

</body>
</html>