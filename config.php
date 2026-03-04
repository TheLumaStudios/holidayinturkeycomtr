<?php
// config.php - Site-wide configuration (reads from DB if available, falls back to defaults)

require_once __DIR__ . '/includes/db.php';

// Load settings from DB with hardcoded fallbacks
define('SITE_NAME',     get_setting('site_name', 'Holiday in Turkey'));
define('SITE_URL',      '');  // Leave empty for relative URLs; set full URL in production
define('SUPPORTED_LANGS', ['tr', 'en', 'cs', 'sk']);
define('DEFAULT_LANG',  'tr');
define('CONTACT_URL',   get_setting('contact_url', 'https://holidaytoursinturkey.com/'));
define('CONTACT_PHONE', get_setting('contact_phone', '+90 XXX XXX XX XX'));
define('CONTACT_EMAIL', get_setting('contact_email', 'info@holidaytoursinturkey.com'));
define('ASSETS_VERSION', '1.0.1');
