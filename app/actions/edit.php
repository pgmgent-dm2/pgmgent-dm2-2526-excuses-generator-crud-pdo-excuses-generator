<?php
$pageTitle = "Excuus bewerken";
$errors = [];

// haal de id uit de url query params
$excuseId = $_GET['id'] ?? 0;

$statement = $pdo->prepare("SELECT * FROM excuses WHERE id = :id");
$statement->bindParam(":id", $excuseId);
$statement->execute();
$excuse = $statement->fetch();

require __DIR__ . '/../../views/layout_top.php';
require __DIR__ . '/../../views/form.view.php';
require __DIR__ . '/../../views/layout_bottom.php';
