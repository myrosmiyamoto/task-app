<?php
require_once __DIR__ . '/lib/pdo.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare('UPDATE tasks SET done = 1 - done WHERE id = ?');
$stmt->execute([$id]);

header('Location: index.php');
