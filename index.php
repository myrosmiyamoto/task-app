<?php
require_once __DIR__ . '/lib/pdo.php'; // DB接続用の関数を読み込む

// ================================
// ① 新規タスク追加処理 (Create)
// ================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // フォームから送られてきた値を取り出す
    $title   = trim($_POST['title'] ?? '');   // タスク名
    $detail  = trim($_POST['detail'] ?? '');  // 詳細
    $due_date = $_POST['due_date'] ?: null;   // 期限（入力がなければNULL）

    // タイトルが空でなければDBに登録する
    if ($title !== '') {
        $stmt = db()->prepare('INSERT INTO tasks (title, detail, due_date) VALUES (?, ?, ?)');
        $stmt->execute([$title, $detail, $due_date]);

        // 二重送信を防ぐためにリダイレクト
        header('Location: index.php');
        exit;
    }
}

// ================================
// ② タスク一覧取得処理 (Read)
// ================================
// 並び順の工夫：
//   - done=0（未完）を先に
//   - due_date（期限あり）を先に
//   - 新しいタスク(id DESC)を先に
$stmt = db()->query("
  SELECT * FROM tasks
  ORDER BY done ASC, due_date IS NULL, due_date ASC, id DESC
");
$tasks = $stmt->fetchAll();

// ================================
// ③ HTML表示用の補助関数
// ================================
// htmlspecialcharsで画面に出す前にサニタイズ
// XSS (クロスサイトスクリプティング) 攻撃防止
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>タスク管理（最小CRUD）</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- デザインを整えるためにBootstrapを利用 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <h1 class="mb-4">タスク管理（PHP + MySQL）</h1>

  <!-- ================================
       新規タスク追加フォーム
       (入力して送信すると①の処理が実行される)
  ================================= -->
  <div class="card mb-4">
    <div class="card-header">新規タスク</div>
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-2">
          <label class="form-label">タイトル <span class="text-danger">*</span></label>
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

  <!-- ================================
       タスク一覧表示 (②の結果を使う)
       - IDは表示せず、ユーザーに必要な情報だけ見せる
       - 各タスクには「編集」「完了切替」「削除」ボタンをつける
  ================================= -->
  <div class="card">
    <div class="card-header">タスク一覧</div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>タイトル</th>
            <th style="width:18%">期限</th>
            <th style="width:10%">状態</th>
            <th style="width:22%">操作</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$tasks): ?>
          <!-- タスクが0件のときのメッセージ -->
          <tr><td colspan="4" class="text-center text-muted py-4">タスクはありません</td></tr>
        <?php else: foreach ($tasks as $t): ?>
          <!-- タスク1件分を表示 -->
          <tr class="<?= $t['done'] ? 'table-success' : '' ?>">
            <td>
              <!-- タイトル -->
              <div class="fw-semibold"><?= h($t['title']) ?></div>
              <!-- 詳細があるときは小さな文字で表示 -->
              <?php if ($t['detail']): ?>
                <div class="small text-muted"><?= nl2br(h($t['detail'])) ?></div>
              <?php endif; ?>
            </td>
            <td><?= h($t['due_date'] ?: '—') ?></td>
            <td><?= $t['done'] ? '完了' : '未完' ?></td>
            <td class="d-flex gap-1">
              <!-- 編集画面へ (edit.php) -->
              <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$t['id'] ?>">編集</a>
              <!-- 完了⇔未完の切替 (toggle.php) -->
              <a class="btn btn-sm btn-outline-success" href="toggle.php?id=<?= (int)$t['id'] ?>">
                <?= $t['done'] ? '未完に戻す' : '完了にする' ?>
              </a>
              <!-- 削除処理 (delete.php) -->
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

  <p class="text-muted small mt-3">※ 並び順: 未完 → 完了 / 期限あり → 期限なし / 新しい順</p>
</div>
</body>
</html>
