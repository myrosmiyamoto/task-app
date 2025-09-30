<?php
require_once __DIR__ . '/lib/pdo.php';

// (1) URLの ?id= から編集したいタスクのIDを取り出す
// intキャストで数字以外を防ぐ
$id = (int)($_GET['id'] ?? 0);

// (2) DBからそのIDのタスクを1件だけ取り出す (SELECT文)
// 見つからなければ「Not Found」で終了
$stmt = db()->prepare('SELECT * FROM tasks WHERE id = ?');
$stmt->execute([$id]);
$task = $stmt->fetch();
if (!$task) {
    http_response_code(404);
    exit('Not Found');
}

// (3) フォームから送信(POST)されてきたら、UPDATE文でDBを更新する
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']  ?? ''); // タイトル
    $detail   = trim($_POST['detail'] ?? ''); // 詳細
    $due_date = $_POST['due_date'] ?: null;   // 期限（空ならNULL）
    $done     = isset($_POST['done']) ? 1 : 0; // 完了チェックボックス

    if ($title !== '') {
        // UPDATE文でタスクを更新
        $up = db()->prepare('UPDATE tasks SET title=?, detail=?, due_date=?, done=? WHERE id=?');
        $up->execute([$title, $detail, $due_date, $done, $id]);

        // 更新後は一覧ページに戻る（リロードによる二重送信防止）
        header('Location: index.php');
        exit;
    }
}

// HTML出力時にXSS対策で文字をエスケープ
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>タスク編集</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:720px">
  <h1 class="mb-4">タスク編集</h1>

  <!-- 編集フォーム（初期値はDBの値で埋める） -->
  <form method="post" action="">
    <div class="mb-2">
      <label class="form-label">タイトル *</label>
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

    <button class="btn btn-primary">保存</button>
    <a class="btn btn-secondary" href="index.php">戻る</a>
  </form>
</div>
</body>
</html>
