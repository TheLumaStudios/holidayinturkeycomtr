<?php
// includes/db.php - SQLite database connection and helpers

function get_db(): PDO {
    static $db = null;
    if ($db === null) {
        $dbPath = __DIR__ . '/../data/site.db';
        $exists = file_exists($dbPath);
        $db = new PDO('sqlite:' . $dbPath);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA journal_mode=WAL');
        if (!$exists) {
            init_db($db);
        }
    }
    return $db;
}

function init_db(PDO $db): void {
    $db->exec('
        CREATE TABLE IF NOT EXISTS admin_users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS translations (
            lang TEXT NOT NULL,
            key TEXT NOT NULL,
            value TEXT NOT NULL,
            PRIMARY KEY (lang, key)
        );
    ');
}

function db_ready(): bool {
    $dbPath = __DIR__ . '/../data/site.db';
    if (!file_exists($dbPath)) return false;
    try {
        $db = get_db();
        $stmt = $db->query('SELECT COUNT(*) FROM admin_users');
        return (int)$stmt->fetchColumn() > 0;
    } catch (Exception $e) {
        return false;
    }
}

function get_setting(string $key, string $default = ''): string {
    try {
        $db = get_db();
        $stmt = $db->prepare('SELECT value FROM settings WHERE key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function get_all_settings(): array {
    try {
        $db = get_db();
        $stmt = $db->query('SELECT key, value FROM settings');
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

function save_setting(string $key, string $value): void {
    $db = get_db();
    $stmt = $db->prepare('INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)');
    $stmt->execute([$key, $value]);
}

function get_translations_overrides(string $lang): array {
    try {
        $db = get_db();
        $stmt = $db->prepare('SELECT key, value FROM translations WHERE lang = ?');
        $stmt->execute([$lang]);
        $overrides = [];
        while ($row = $stmt->fetch()) {
            $overrides[$row['key']] = $row['value'];
        }
        return $overrides;
    } catch (Exception $e) {
        return [];
    }
}

function save_translation(string $lang, string $key, string $value): void {
    $db = get_db();
    $stmt = $db->prepare('INSERT OR REPLACE INTO translations (lang, key, value) VALUES (?, ?, ?)');
    $stmt->execute([$lang, $key, $value]);
}

/**
 * Apply dot-notation overrides to a nested array.
 * e.g. key "services.items.0.title" sets $arr['services']['items'][0]['title']
 */
function apply_overrides(array &$arr, array $overrides): void {
    foreach ($overrides as $dotKey => $value) {
        $parts = explode('.', $dotKey);
        $ref = &$arr;
        foreach ($parts as $i => $part) {
            if ($i === count($parts) - 1) {
                $ref[$part] = $value;
            } else {
                if (!isset($ref[$part]) || !is_array($ref[$part])) {
                    $ref[$part] = [];
                }
                $ref = &$ref[$part];
            }
        }
        unset($ref);
    }
}
