<?php
declare(strict_types=1);

/** Escapes a string for safe output in HTML */
function e(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/** Redirects to a given URL */
function redirect(string $url): void
{
  header("Location: {$url}");
  exit;
}
