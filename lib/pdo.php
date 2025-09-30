<?php
// ============================================
//  PDO (PHP Data Objects) を使ってMySQLへ接続する
// ============================================

require_once __DIR__ . '/../config.php';

function db(): PDO {
    // static 変数でPDOインスタンスを保持し、
    // 同一リクエスト内で使い回す（何度も接続を作らないようにしている）
    static $pdo = null;

    if ($pdo === null) {
        // DSN (Data Source Name): 接続文字列
        // config.phpから値を取得して接続先の設定をしている
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        // PDOの各種オプション
        $opt = [
            PDO::ATTR_ERRMODE                => PDO::ERRMODE_EXCEPTION, // エラーが起きたときの処理（例外を出す）
            PDO::ATTR_DEFAULT_FETCH_MODE     => PDO::FETCH_ASSOC,       // 連想配列で取得
            PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,                  // 複文の実行を許可しない
            PDO::ATTR_EMULATE_PREPARES       => false,                  // 動的プレースホルダを使用しない（静的プレースホルダを使用）
        ];

        // 実際に接続を作成
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opt);
    }

    return $pdo;
}
