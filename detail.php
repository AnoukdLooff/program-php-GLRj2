<?php
require 'config.php';

$ID = $_GET['ID'];

$query = "SELECT * FROM agenda WHERE agenda_id = :ID";
$stmt = $pdo->prepare($query);
$stmt->bindParam(":ID", $ID);
$stmt->execute();

$agendapunt = $stmt->fetch();

include 'views/detail_view.php';