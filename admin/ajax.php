<?php
// admin/ajax.php - AJAX save endpoint for settings and translations
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json');

// Must be logged in
if (!admin_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Oturum suresi dolmus.']);
    exit;
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Gecersiz istek.']);
    exit;
}

// Parse JSON body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Gecersiz veri.']);
    exit;
}

// Verify CSRF
if (!verify_csrf($input['csrf'] ?? '')) {
    echo json_encode(['success' => false, 'error' => 'CSRF dogrulama hatasi.']);
    exit;
}

$type = $input['type'] ?? '';
$data = $input['data'] ?? [];

if (empty($data)) {
    echo json_encode(['success' => false, 'error' => 'Veri bos.']);
    exit;
}

try {
    $db = get_db();

    if ($type === 'settings') {
        $db->beginTransaction();
        foreach ($data as $key => $value) {
            save_setting($key, $value);
        }
        $db->commit();
        echo json_encode(['success' => true]);

    } elseif ($type === 'translations') {
        $lang = $input['lang'] ?? '';
        $validLangs = ['tr', 'en', 'cs', 'sk'];
        if (!in_array($lang, $validLangs, true)) {
            echo json_encode(['success' => false, 'error' => 'Gecersiz dil.']);
            exit;
        }
        $db->beginTransaction();
        foreach ($data as $key => $value) {
            save_translation($lang, $key, $value);
        }
        $db->commit();
        echo json_encode(['success' => true]);

    } else {
        echo json_encode(['success' => false, 'error' => 'Gecersiz tip.']);
    }

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode(['success' => false, 'error' => 'Veritabani hatasi: ' . $e->getMessage()]);
}
