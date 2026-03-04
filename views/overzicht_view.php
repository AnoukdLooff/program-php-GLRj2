<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Overzicht</title>
</head>
<body>
    <h1>Agenda</h1>
    <?php if ($aantalPunten > 0) { ?>
        <ul>
        <?php foreach ($agendapunten as $punt):?>
            <li>
                <strong>Onderwerp:</strong><p><?= $punt['onderwerp'] ?></p>
                <br>
                <p>Beschrijving:</p><p><?= $punt['beschrijving'] ?></p>
                <br>
                <p>Datum:</p><p><?= $punt['datum'] ?></p>
                <br>
                <a href="detail.php?ID=<?=$punt['agenda_id']?>">detail</a>
                <br>
                <a href="aanpas.php?ID=<?=$punt['agenda_id']?>">aanpassen</a>
                <br>
                <a href="verwijder.php?ID=<?=$punt['agenda_id']?>">verwijderen</a>
            </li>
            <hr>
            </ul>
        <?php endforeach; } else { ?>
        <p>Geen resultaten gevonden</p>
    <?php } ?>
    <a href="toevoegen.php"><button>Toevoegen</button></a>
</body>
</html>