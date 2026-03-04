<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $onderwerp = trim($_POST['onderwerp']);
    $beschrijving = trim($_POST['beschrijving']);
    $datum = $_POST['datum'];


    if (empty($onderwerp)) {
        echo "Onderwerp is verplicht.<br>";
        exit;
    }

    if (empty($beschrijving)) {
        echo "Beschrijving is verplicht.<br>";
        exit;
    }

    if (empty($datum)) {
        echo "Datum is verplicht.<br>";
        exit;
    }
    //voor het controleren van de waarde van een datum, check lesstof pagina 30)

    $sql = "INSERT INTO agenda (onderwerp, beschrijving, datum) 
VALUES (:onderwerp, :beschrijving, :datum)";


    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':onderwerp', $onderwerp);
    $stmt->bindParam(':beschrijving', $beschrijving);
    $stmt->bindParam(':datum', $datum);



    if ($stmt->execute()) {
        echo "Agendapunt succesvol toegevoegd!<br>";
    } else {
        echo "Er is een fout opgetreden bij het toevoegen van het agendapunt.<br>";
    }
} else {
    echo "Er is geen formulier gevonden.<br>";
}

include 'views/toevoegen_view.php';

//check voor security de lesstof pagina 27 en 28 (isset, http_referer en CSRF token)