<?php
$pageTitle = "Nieuw excuus";
$errors = [];

if(!empty($_POST)) {
    // get data from POST request
    $postData = $_POST; // array with keys & values from the form

    // data
    $excuse = trim((string) $postData['text']);
    $credibility = (int) $postData['credibility'] ?? 5;

    if($excuse === "") $errors[] = "Excuse is een verplicht veld";

    // no errors means, add to db
    if(empty($errors)) {
        // sql query schrijven
        $sql = "INSERT INTO excuses (value, credibility) VALUES (:excuse, :credibility)";
        
        // prepare & exec
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':excuse' => $excuse,
            ':credibility' => $credibility
        ]);
    
        redirect("/");
    }

    // errors, so stay on the form
}




require __DIR__ . '/../../views/layout_top.php';
require __DIR__ . '/../../views/form.view.php';
require __DIR__ . '/../../views/layout_bottom.php';
