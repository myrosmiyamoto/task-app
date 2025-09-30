<?php
require_once __DIR__ . '/lib/pdo.php';

// (1) URLの ?id= から削除対象のタスクIDを取得
$id = (int)($_GET['id'] ?? 0);

// (2) DELETE文でそのタスクを削除する
$stmt = db()->prepare('DELETE FROM tasks WHERE id = ?');
$stmt->execute([$id]);

// (3) 削除後は一覧ページへ戻る
header('Location: index.php');
