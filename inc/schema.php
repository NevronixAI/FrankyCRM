<?php
// Database schema (MySQL/MariaDB and SQLite)
function schema_sql(string $driver): array
{
    $my = $driver === 'mysql';
    $id   = $my ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $fk   = $my ? 'INT UNSIGNED' : 'INTEGER';
    $tail = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';

    return [
        "CREATE TABLE IF NOT EXISTS users (
            id $id,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'user',
            active TINYINT NOT NULL DEFAULT 1,
            lang VARCHAR(10) NULL,
            created_at DATETIME NOT NULL
        )$tail",

        "CREATE TABLE IF NOT EXISTS deals (
            id $id,
            title VARCHAR(200) NOT NULL,
            company VARCHAR(200) NOT NULL DEFAULT '',
            contact_name VARCHAR(150) NOT NULL DEFAULT '',
            contact_email VARCHAR(190) NOT NULL DEFAULT '',
            contact_phone VARCHAR(50) NOT NULL DEFAULT '',
            value DECIMAL(14,2) NOT NULL DEFAULT 0,
            stage VARCHAR(30) NOT NULL DEFAULT 'new',
            owner_id $fk NULL,
            due_date DATE NULL,
            description TEXT,
            created_by $fk NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            closed_at DATETIME NULL,
            FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )$tail",

        "CREATE TABLE IF NOT EXISTS tasks (
            id $id,
            deal_id $fk NULL,
            title VARCHAR(200) NOT NULL,
            description TEXT,
            assignee_id $fk NULL,
            due_date DATE NULL,
            priority VARCHAR(10) NOT NULL DEFAULT 'normal',
            status VARCHAR(20) NOT NULL DEFAULT 'open',
            created_by $fk NULL,
            created_at DATETIME NOT NULL,
            completed_at DATETIME NULL,
            FOREIGN KEY (deal_id) REFERENCES deals(id) ON DELETE CASCADE,
            FOREIGN KEY (assignee_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )$tail",

        "CREATE TABLE IF NOT EXISTS notes (
            id $id,
            deal_id $fk NOT NULL,
            user_id $fk NULL,
            body TEXT NOT NULL,
            created_at DATETIME NOT NULL,
            FOREIGN KEY (deal_id) REFERENCES deals(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )$tail",

        "CREATE TABLE IF NOT EXISTS files (
            id $id,
            deal_id $fk NOT NULL,
            user_id $fk NULL,
            original_name VARCHAR(255) NOT NULL,
            stored_name VARCHAR(100) NOT NULL,
            mime VARCHAR(150) NOT NULL DEFAULT '',
            size INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            FOREIGN KEY (deal_id) REFERENCES deals(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )$tail",

        "CREATE TABLE IF NOT EXISTS activity (
            id $id,
            user_id $fk NULL,
            deal_id $fk NULL,
            action VARCHAR(50) NOT NULL,
            details VARCHAR(255) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            FOREIGN KEY (deal_id) REFERENCES deals(id) ON DELETE CASCADE
        )$tail",

        "CREATE INDEX idx_deals_stage ON deals(stage)",
        "CREATE INDEX idx_deals_due ON deals(due_date)",
        "CREATE INDEX idx_tasks_due ON tasks(due_date, status)",
        "CREATE INDEX idx_tasks_assignee ON tasks(assignee_id, status)",
        "CREATE INDEX idx_activity_created ON activity(created_at)",
    ];
}
