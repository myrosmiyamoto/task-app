-- DB とテーブルを作成（互換性の高い照合順序）
CREATE DATABASE IF NOT EXISTS todo_app
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE todo_app;

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,        -- タスク名
  detail TEXT NULL,                   -- 詳細
  due_date DATE NULL,                 -- 期限
  done TINYINT(1) NOT NULL DEFAULT 0, -- 完了フラグ (0:未,1:完了)
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
