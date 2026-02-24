<?php

// echo "Dear student, you have reached index.php ";
// echo "🌈";

// @todo: Load configuration file
$config = require __DIR__ . "/../app/config.php";

// @todo: Include database connection file
require __DIR__ . "/../app/db.php";

// @todo: Include functions file
require __DIR__ . "/../app/functions.php";

// composer libraries gebruiken
require __DIR__ . "/../vendor/autoload.php";

// @todo: Initialize PDO database connection
$pdo = db($config);

// @todo: Get action from query parameter (default to 'list')
$action = $_GET["action"] ?? "list";

// switch the requested action and include the corresponding file
switch($action) {
    case "create": require __DIR__ . "/../app/actions/create.php"; break;
    case "edit": require __DIR__ . "/../app/actions/edit.php"; break;
    case "delete": require __DIR__ . "/../app/actions/delete.php"; break;
    case "random": require __DIR__ . "/../app/actions/random.php"; break;
    default: require __DIR__ . "/../app/actions/list.php"; break;
}