<?php
require 'config.php';

$ID = $_GET['ID'];

try {
    $query = "DELETE FROM agenda WHERE agenda_id = :ID";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':ID', $ID);
    $stmt->execute();

    if ($stmt->rowCount()) {
        $resultaat = "Het agendapunt is verwijderd!";
    } else {
        $resultaat = "Er is iets fout gegaan, we hebben het agendapunt niet kunnen verwijderen";
    }
    include 'views/verwijder_verwerk_view.php';
} catch (PDOException $e) {
    echo "<p>OEPS</p>";
    echo "<p>Query: " . $query . "</p>\n";
    echo "<p>Error: " . $e->getMessage() . "</p>\n";
    exit;
}