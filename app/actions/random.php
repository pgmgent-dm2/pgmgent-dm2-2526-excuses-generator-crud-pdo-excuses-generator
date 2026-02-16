<?php
$category = trim((string)($_GET['category'] ?? ''));

if ($category !== '') {
  $stmt = $pdo->prepare("SELECT * FROM excuses WHERE category = :c ORDER BY RAND() LIMIT 1");
  $stmt->execute([':c' => $category]);
  $random = $stmt->fetch();
} else {
  $stmt = $pdo->query("SELECT * FROM excuses ORDER BY RAND() LIMIT 1");
  $random = $stmt->fetch();
}

$pageTitle = "Random excuus";

require __DIR__ . '/../../views/layout_top.php';

echo "<p><a href='/?action=list'>← Terug naar overzicht</a></p>";

if (!$random) {
  echo "<p>Geen excuses gevonden. Voeg er eerst een toe.</p>";
} else {
  echo "<h2>" . e($random['category']) . "</h2>";
  echo "<p><strong>Credibility:</strong> " . (int)$random['credibility'] . "/10</p>";
  echo "<p style='font-size:18px'><em>“" . e($random['text']) . "”</em></p>";
}

require __DIR__ . '/../../views/layout_bottom.php';
