<?php
// includes/lang.php - Language detection, loading, and helper functions

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

/**
 * Detect the active language using priority:
 * 1. ?lang= query string
 * 2. $_SESSION['lang']
 * 3. Browser Accept-Language header
 * 4. DEFAULT_LANG constant
 */
function detect_language(): string {
    // 1. Query string
    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $_GET['lang'];
        return $_GET['lang'];
    }
    // 2. Session
    if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], SUPPORTED_LANGS, true)) {
        return $_SESSION['lang'];
    }
    // 3. Browser Accept-Language header
    $browser = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '', 0, 2);
    if (in_array($browser, SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $browser;
        return $browser;
    }
    // 4. Default
    return DEFAULT_LANG;
}

$lang = detect_language();
$translations = require __DIR__ . '/../lang/' . $lang . '.php';

// Merge DB overrides into translations
$dbOverrides = get_translations_overrides($lang);
if (!empty($dbOverrides)) {
    apply_overrides($translations, $dbOverrides);
}

/**
 * Translate a dot-notation key and return an XSS-safe string.
 * Example: t('hero.headline') -> "Türkiye'nin Büyüsünü Keşfedin"
 */
function t(string $key): string {
    global $translations;
    $parts = explode('.', $key);
    $value = $translations;
    foreach ($parts as $part) {
        if (!is_array($value) || !isset($value[$part])) {
            return '[' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . ']';
        }
        $value = $value[$part];
    }
    return is_string($value)
        ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
        : '[' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . ']';
}

/**
 * Return an array value from translations (for foreach loops).
 * Example: t_arr('services.items') -> array of service items
 */
function t_arr(string $key): array {
    global $translations;
    $parts = explode('.', $key);
    $value = $translations;
    foreach ($parts as $part) {
        if (!is_array($value) || !isset($value[$part])) {
            return [];
        }
        $value = $value[$part];
    }
    return is_array($value) ? $value : [];
}

/**
 * Build the current page URL with a different lang parameter.
 */
function lang_url(string $targetLang): string {
    $params = $_GET;
    $params['lang'] = $targetLang;
    // Remove anchor (fragment) if any - not accessible server-side anyway
    return '?' . http_build_query($params);
}
