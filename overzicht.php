<?php
require 'config.php';

$query = "SELECT * FROM agenda";
$stmt = $pdo->prepare($query);
$stmt->execute();

$agendapunten = $stmt->fetchAll();
$aantalPunten = count($agendapunten);


include 'views/overzicht_view.php';