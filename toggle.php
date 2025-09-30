<?php
require_once __DIR__ . '/lib/pdo.php';

// (1) URLの ?id= から対象のタスクIDを取得
$id = (int)($_GET['id'] ?? 0);

// (2) doneカラムを「1 - done」で反転する
//   → 未完(0)なら1、完了(1)なら0に変わる
$stmt = db()->prepare('UPDATE tasks SET done = 1 - done WHERE id = ?');
$stmt->execute([$id]);

// (3) 更新後は一覧ページへ戻る
header('Location: index.php');
