<?php
$pageTitle = "Excuse Generator";

// use the factory to create a Faker\Generator instance
$faker = Faker\Factory::create();
// generate data by calling methods
dump($faker->name());

// @todo tssdoor: get all data from the excuses table
$statement = $pdo->prepare("SELECT * FROM excuses");
$statement->execute();
$excuses = $statement->fetchAll();

require __DIR__ . '/../../views/layout_top.php';
require __DIR__ . '/../../views/list.view.php';
require __DIR__ . '/../../views/layout_bottom.php';
