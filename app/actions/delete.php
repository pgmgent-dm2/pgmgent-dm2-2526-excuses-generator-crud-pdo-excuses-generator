<?php

$id = $_GET['id'] ?? null;
if(!$id) redirect('/');

$stmt = $pdo->prepare("DELETE FROM excuses WHERE id = :id");
$stmt->execute([':id' => $id]);

redirect("/");