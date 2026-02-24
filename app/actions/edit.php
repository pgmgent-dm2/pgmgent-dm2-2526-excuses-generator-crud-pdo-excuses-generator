<?php
$pageTitle = "Excuus bewerken";
$errors = [];

// haal de id uit de url query params
$excuseId = $_GET['id'] ?? 0;

dump($excuseId);

if(!empty($_POST) && $excuseId) {

    // get data from POST request
    $postData = $_POST; // array with keys & values from the form

    // data
    $value = trim((string) $postData['text']);
    $credibility = (int) $postData['credibility'] ?? 5;

    if($value === "") $errors[] = "Excuse is een verplicht veld";
    if(strlen($value) > 255) $errors[] = "Excuse mag max. 255 karakters zijn";

    // no errors means, add to db
    if(empty($errors)) {
        try {

            $stmt = $pdo->prepare("UPDATE excuses SET value = :value, credibility = :credibility WHERE id = :id");

            $stmt->execute([
                ':value' => $value,
                ':credibility' => $credibility,
                ':id' => $excuseId
            ]);

            redirect("/");

        } catch (PDOException $e) {
            $errors[] = "Er is een fout opgetreden bij het updaten van het excuus: " . $e->getMessage();
        }
    }
}

$statement = $pdo->prepare("SELECT * FROM excuses WHERE id = :id");
$statement->bindParam(":id", $excuseId);
$statement->execute();
$excuse = $statement->fetch();

require __DIR__ . '/../../views/layout_top.php';
require __DIR__ . '/../../views/form.view.php';
require __DIR__ . '/../../views/layout_bottom.php';
