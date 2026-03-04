<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aanpassen</title>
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

    <h1>Agendapunt aanpasen</h1>
    <form action="aanpas_verwerk.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="ID" value="<?= $agendapunt['agenda_id'] ?>" required>

        <label for="onderwerp">Onderwerp:</label>
        <input type="text" id="onderwerp" name="onderwerp" value="<?= htmlspecialchars($agendapunt['onderwerp']) ?>" required><br><br>

        <label for="beschrijving">Beschrijving:</label>
        <textarea id="beschrijving" name="beschrijving" required><?= htmlspecialchars($agendapunt['beschrijving']) ?></textarea><br><br>

        <label for="datum">Datum:</label>
        <input type="date" id="datum" name="datum" value="<?= htmlspecialchars($agendapunt['datum']) ?>" required><br><br>

        <input type="submit" value="Aanpassen">
    </form>
    <br><hr>


    <a href="overzicht.php"><button>Terug naar overzicht</button></a>
</body>
</html>