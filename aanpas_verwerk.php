<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $ID = $_POST['ID'];
    $onderwerp = trim($_POST['onderwerp']);
    $beschrijving = trim($_POST['beschrijving']);
    $datum = $_POST['datum'];


    $sql = "UPDATE agenda
            SET onderwerp = :onderwerp, beschrijving = :beschrijving, datum = :datum
            WHERE agenda_id = :ID";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':onderwerp', $onderwerp);
    $stmt->bindParam(':beschrijving', $beschrijving);
    $stmt->bindParam(':datum', $datum);
    $stmt->bindParam(':ID', $ID, PDO::PARAM_INT);


    try {
        $stmt->execute();
        $resultaat = "Agendapunt succesvol aangepast!<br>";
    } catch (PDOException $e) {
        $resultaat = "Er is een fout opgetreden bij het aanpassen van het agendapunt.<br>";
        echo $e->getMessage();
    }

} else {
    echo "Er is geen formulier gevonden.<br>";
}

include 'views/aanpas_verwerk_view.php';
