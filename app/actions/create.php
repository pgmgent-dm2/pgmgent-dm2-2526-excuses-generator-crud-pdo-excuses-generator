<?php
$pageTitle = "Nieuw excuus";
$errors = [];

if(!empty($_POST)) {
    // get data from POST request
    $postData = $_POST; // array with keys & values from the form

    // data
    $value = trim((string) $postData['text']);
    $credibility = (int) $postData['credibility'] ?? 5;

    if($value === "") $errors[] = "Excuse is een verplicht veld";
    if(strlen($value) > 255) $errors[] = "Excuse mag max. 255 karakters zijn";

    // no errors means, add to db
    if(empty($errors)) {
        // sql query schrijven
        $sql = "INSERT INTO excuses (value, credibility) VALUES (:value, :credibility)";
        
        // prepare & exec
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':value' => $value,
            ':credibility' => $credibility
        ]);
    
        redirect("/");
    }

    $excuse = [
        'value' => $value,
        'credibility' => $credibility
    ];

    // errors, so stay on the form
}




require __DIR__ . '/../../views/layout_top.php';
require __DIR__ . '/../../views/form.view.php';
require __DIR__ . '/../../views/layout_bottom.php';
