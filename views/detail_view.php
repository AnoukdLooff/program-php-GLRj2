<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail</title>
</head>
<body>
    <h1>Agendapunt</h1>
    <?php if ($agendapunt) { ?>
        <ul>
            <li>
                <strong>Onderwerp:</strong><p><?= htmlspecialchars($agendapunt['onderwerp']) ?></p>
                <br>
                <strong>Beschrijving:</strong><p><?= nl2br(htmlspecialchars($agendapunt['beschrijving'])) ?></p>
                <br>
                <strong>Datum:</strong><p><?= htmlspecialchars($agendapunt['datum']) ?></p>
            </li>
        </ul>
    <?php } else { ?>
        <p>Geen resultaat gevonden.</p>
    <?php } ?>
    <hr>

    <a href="overzicht.php"><button>Terug naar overzicht</button></a>
</body>
</html>
