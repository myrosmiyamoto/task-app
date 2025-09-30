<?php
require_once __DIR__ . '/lib/pdo.php';

// ========= Create: 新規登録処理 =========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
    $due_date = $_POST['due_date'] ?: null;

    if ($title !== '') {
        $stmt = db()->prepare('INSERT INTO tasks (title, detail, due_date) VALUES (?, ?, ?)');
        $stmt->execute([$title, $detail, $due_date]);
        header('Location: index.php'); // リロードで二重送信防止
        exit;
    }
}

// ========= Read: 一覧取得（並び順：未完→完了、期限昇順、作成降順） =========
$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $stmt = db()->prepare("
        SELECT * FROM tasks
        WHERE title LIKE ? OR detail LIKE ?
        ORDER BY done ASC, due_date IS NULL, due_date ASC, id DESC
    ");
    $like = '%' . $keyword . '%';
    $stmt->execute([$like, $like]);
} else {
    $stmt = db()->query("
        SELECT * FROM tasks
        ORDER BY done ASC, due_date IS NULL, due_date ASC, id DESC
    ");
}
$tasks = $stmt->fetchAll();

// HTMLエスケープ用
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>タスク管理</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- 見栄え用に Bootstrap CDN（教材用なので直リンク）-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <h1 class="mb-4">タスク管理（PHP + MySQL）</h1>

  <!-- 検索フォーム -->
  <form class="row g-2 mb-3" method="get" action="">
    <div class="col-sm-10">
      <input class="form-control" type="search" name="q" placeholder="キーワード検索" value="<?=h($keyword)?>">
    </div>
    <div class="col-sm-2 d-grid">
      <button class="btn btn-outline-secondary">検索</button>
    </div>
  </form>

  <!-- 新規作成フォーム -->
  <div class="card mb-4">
    <div class="card-header">新規タスク</div>
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-2">
          <label class="form-label">タイトル<span class="text-danger">*</span></label>
          <input class="form-control" name="title" required>
        </div>
        <div class="mb-2">
          <label class="form-label">詳細</label>
          <textarea class="form-control" name="detail" rows="3"></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">期限</label>
          <input class="form-control" type="date" name="due_date">
        </div>
        <button class="btn btn-primary">追加</button>
      </form>
    </div>
  </div>

  <!-- 一覧表示 -->
  <div class="card">
    <div class="card-header">タスク一覧</div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
        <tr>
          <th style="width:5%">#</th>
          <th>タイトル</th>
          <th style="width:18%">期限</th>
          <th style="width:10%">状態</th>
          <th style="width:20%">操作</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!$tasks): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">タスクはありません</td></tr>
        <?php else: foreach($tasks as $t): ?>
          <tr class="<?= $t['done'] ? 'table-success' : '' ?>">
            <td><?= (int)$t['id'] ?></td>
            <td>
              <div class="fw-semibold"><?= h($t['title']) ?></div>
              <?php if ($t['detail']): ?>
                <div class="small text-muted"><?= nl2br(h($t['detail'])) ?></div>
              <?php endif; ?>
            </td>
            <td><?= h($t['due_date'] ?: '—') ?></td>
            <td><?= $t['done'] ? '完了' : '未完' ?></td>
            <td>
              <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$t['id'] ?>">編集</a>
              <a class="btn btn-sm btn-outline-success" href="toggle.php?id=<?= (int)$t['id'] ?>">
                <?= $t['done'] ? '未完に戻す' : '完了にする' ?>
              </a>
              <a class="btn btn-sm btn-outline-danger"
                 href="delete.php?id=<?= (int)$t['id'] ?>"
                 onclick="return confirm('削除しますか？');">削除</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <p class="text-muted small mt-3">* 並び順: 未完 → 完了 / 期限あり → 期限未設定 / 新しい順</p>
</div>
</body>
</html>
