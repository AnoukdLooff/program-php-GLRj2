<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verwijder</title>
</head>
<body>
<h1>Agendapunt verwijderen</h1>
<?php if (count($agendapunt) == 1) { ?>
    <ul>
        <?php foreach ($agendapunt as $punt):?>
            <li>
                <strong>Onderwerp:</strong><p><?= $punt['onderwerp'] ?></p>
                <br>
                <p>Beschrijving:</p><p><?= $punt['beschrijving'] ?></p>
                <br>
                <p>Datum:</p><p><?= $punt['datum'] ?></p>
                <br>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>
<?php } else { ?> <p>Geen resultaat gevonden</p> <?php } ?>

<p>Weet je zeker dat je dit agendapunt wilt verwijderen?
    <a href="verwijder_verwerk.php?ID=<?=$punt['agenda_id']?>">Ja</a></p>

<a href="overzicht.php"><button>Terug naar overzicht</button></a>
</body>
</html>