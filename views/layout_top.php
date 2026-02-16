<?php /** @var string $pageTitle */ ?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title><?= e($pageTitle ?? 'Excuse CRUD') ?></title>
  <style>
    body { font-family: system-ui, sans-serif; margin: 24px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border-bottom: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
    .actions a { margin-right: 10px; }
    .badge { padding: 2px 8px; border: 1px solid #999; border-radius: 999px; font-size: 12px; }
    .error { background: #ffecec; padding: 10px; border: 1px solid #ffb3b3; }
    .nav a { margin-right: 10px; }
    .muted { color:#666; font-size: 12px; }
  </style>
</head>
<body>
  <h1><?= e($pageTitle ?? 'Excuse CRUD') ?></h1>

  <div class="nav">
    <a href="/?action=list">Overzicht</a>
    <a href="/?action=create">+ Nieuw excuus</a>
    <a href="/?action=random">🎲 Random excuus</a>
  </div>
  <hr>
