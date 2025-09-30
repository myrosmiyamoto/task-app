<?php
require_once __DIR__ . '/lib/pdo.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM tasks WHERE id = ?');
$stmt->execute([$id]);
$task = $stmt->fetch();
if (!$task) { http_response_code(404); exit('Not Found'); }

// Update 処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
    $due_date = $_POST['due_date'] ?: null;
    $done = isset($_POST['done']) ? 1 : 0;

    if ($title !== '') {
        $up = db()->prepare('UPDATE tasks SET title=?, detail=?, due_date=?, done=? WHERE id=?');
        $up->execute([$title, $detail, $due_date, $done, $id]);
        header('Location: index.php');
        exit;
    }
}

// エスケープ
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>タスク編集</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:720px">
  <h1 class="mb-4">タスク編集</h1>
  <form method="post" action="">
    <div class="mb-2">
      <label class="form-label">タイトル<span class="text-danger">*</span></label>
      <input class="form-control" name="title" value="<?=h($task['title'])?>" required>
    </div>
    <div class="mb-2">
      <label class="form-label">詳細</label>
      <textarea class="form-control" name="detail" rows="4"><?=h($task['detail'])?></textarea>
    </div>
    <div class="mb-2">
      <label class="form-label">期限</label>
      <input class="form-control" type="date" name="due_date" value="<?=h($task['due_date'])?>">
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="done" name="done" <?= $task['done'] ? 'checked' : '' ?>>
      <label class="form-check-label" for="done">完了</label>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary">保存</button>
      <a class="btn btn-secondary" href="index.php">戻る</a>
    </div>
  </form>
</div>
</body>
</html>
