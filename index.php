<?php
// index.php - Front controller

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/lang.php';  // defines $lang, $translations, t(), t_arr(), lang_url()

include __DIR__ . '/includes/head.php';       // <!DOCTYPE html> ... <body>
include __DIR__ . '/includes/header.php';     // <header> nav

include __DIR__ . '/sections/hero.php';
include __DIR__ . '/sections/services.php';
include __DIR__ . '/sections/why-us.php';
include __DIR__ . '/sections/about.php';
include __DIR__ . '/sections/contact.php';

include __DIR__ . '/includes/footer.php';     // <footer> ... </html>
