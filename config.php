<?php
// ============================================
//  DB接続に使う定数を定義する設定ファイル
//  ※ 環境に合わせて値を書き換えてください
//  Host:     DBサーバの場所
//  Database: 今回作成したDB名 (todo_app)
//  User:     XAMPPの既定は root
//  Password: XAMPPの既定は 空文字（""）
// ============================================

define('DB_HOST', '127.0.0.1'); // または 'localhost' の同じPC内という意味
define('DB_NAME', 'todo_app');
define('DB_USER', 'root');
define('DB_PASS', '');          // 既定は空。パスワードを付けたらここも変更
