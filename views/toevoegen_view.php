<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toevoegen</title>
</head>
<body>
<h1>Agendapunten toevoegen</h1>
<form action="toevoegen.php" method="POST" enctype="multipart/form-data">
    <label for="onderwerp">Onderwerp:</label>
    <input type="text" id="onderwerp" name="onderwerp" required><br><br>

    <label for="beschrijving">Beschrijving:</label>
    <textarea id="beschrijving" name="beschrijving" required></textarea><br><br>

    <label for="datum">Datum:</label>
    <input type="date" id="datum" name="datum" required><br><br>

    <input type="submit" value="Toevoegen">
</form>
<br><hr>
<a href="overzicht.php"><button>Terug naar overzicht</button></a>
</body>
</html>