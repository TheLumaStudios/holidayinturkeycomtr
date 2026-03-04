<?php
// admin/dashboard.php - Main admin panel with tabbed interface
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/auth.php';
require_admin();

$csrf = generate_csrf();
$settings = get_all_settings();
$supported_langs = ['tr', 'en', 'cs', 'sk'];
$lang_labels = ['tr' => 'Turkce', 'en' => 'English', 'cs' => 'Cestina', 'sk' => 'Slovencina'];

// Load all translations (PHP defaults + DB overrides) for each language
$all_translations = [];
foreach ($supported_langs as $l) {
    $file = __DIR__ . '/../lang/' . $l . '.php';
    $base = file_exists($file) ? require $file : [];
    $overrides = get_translations_overrides($l);
    apply_overrides($base, $overrides);
    $all_translations[$l] = $base;
}

// Helper: get setting with fallback to config.php defaults
$defaults = [
    'site_name' => 'Holiday in Turkey',
    'contact_phone' => '+90 XXX XXX XX XX',
    'contact_email' => 'info@holidaytoursinturkey.com',
    'contact_url' => 'https://holidaytoursinturkey.com/',
];
function s(string $key) : string {
    global $settings, $defaults;
    return htmlspecialchars($settings[$key] ?? $defaults[$key] ?? '', ENT_QUOTES, 'UTF-8');
}

// Helper: get translation value using dot notation
function tv(string $lang, string $dotKey): string {
    global $all_translations;
    $parts = explode('.', $dotKey);
    $val = $all_translations[$lang] ?? [];
    foreach ($parts as $p) {
        if (!is_array($val) || !isset($val[$p])) return '';
        $val = $val[$p];
    }
    return is_string($val) ? htmlspecialchars($val, ENT_QUOTES, 'UTF-8') : '';
}

$admin_user = $_SESSION['admin_user'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yonetim Paneli</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/admin/assets/admin.css">
</head>
<body class="dashboard-page">

<!-- Top Bar -->
<header class="topbar">
    <div class="topbar__left">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        <span class="topbar__title">Yonetim Paneli</span>
    </div>
    <div class="topbar__right">
        <a href="/" target="_blank" class="topbar__link">Siteyi Gor</a>
        <span class="topbar__user"><?= htmlspecialchars($admin_user) ?></span>
        <form method="POST" action="/admin/auth.php" style="display:inline">
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="topbar__logout">Cikis</button>
        </form>
    </div>
</header>

<div class="dashboard">
    <!-- Sidebar Tabs -->
    <nav class="sidebar">
        <button class="sidebar__tab is-active" data-tab="settings">Site Ayarlari</button>
        <button class="sidebar__tab" data-tab="seo">SEO / Meta</button>
        <button class="sidebar__tab" data-tab="hero">Hero</button>
        <button class="sidebar__tab" data-tab="services">Hizmetler</button>
        <button class="sidebar__tab" data-tab="why_us">Neden Biz</button>
        <button class="sidebar__tab" data-tab="about">Hakkimizda</button>
        <button class="sidebar__tab" data-tab="contact">Iletisim</button>
        <button class="sidebar__tab" data-tab="footer">Footer</button>
    </nav>

    <!-- Content Area -->
    <main class="content">
        <!-- CSRF token for all forms -->
        <input type="hidden" id="csrf_token" value="<?= $csrf ?>">

        <!-- ===== SITE SETTINGS ===== -->
        <section class="tab-panel is-active" id="panel-settings">
            <div class="panel-header">
                <h2>Site Ayarlari</h2>
                <p>Genel site yapilandirmasi</p>
            </div>
            <form class="admin-form" data-type="settings">
                <div class="form-group">
                    <label>Telefon</label>
                    <input type="text" name="contact_phone" value="<?= s('contact_phone') ?>">
                </div>
                <div class="form-group">
                    <label>E-posta</label>
                    <input type="email" name="contact_email" value="<?= s('contact_email') ?>">
                </div>
                <button type="submit" class="btn btn--save">Kaydet</button>
            </form>
        </section>

        <!-- ===== SEO / META ===== -->
        <section class="tab-panel" id="panel-seo">
            <div class="panel-header">
                <h2>SEO / Meta</h2>
                <p>Arama motoru ve sosyal medya ayarlari</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Sayfa Basligi</label>
                        <input type="text" name="meta.title" value="<?= tv($l, 'meta.title') ?>">
                    </div>
                    <div class="form-group">
                        <label>Aciklama (Description)</label>
                        <textarea name="meta.description" rows="2"><?= tv($l, 'meta.description') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Anahtar Kelimeler</label>
                        <input type="text" name="meta.keywords" value="<?= tv($l, 'meta.keywords') ?>">
                    </div>
                    <div class="form-group">
                        <label>OG Baslik</label>
                        <input type="text" name="meta.og_title" value="<?= tv($l, 'meta.og_title') ?>">
                    </div>
                    <div class="form-group">
                        <label>OG Aciklama</label>
                        <textarea name="meta.og_desc" rows="2"><?= tv($l, 'meta.og_desc') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== HERO ===== -->
        <section class="tab-panel" id="panel-hero">
            <div class="panel-header">
                <h2>Hero Bolumu</h2>
                <p>Ana sayfa ust banner alani</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Ust Etiket (Eyebrow)</label>
                        <input type="text" name="hero.eyebrow" value="<?= tv($l, 'hero.eyebrow') ?>">
                    </div>
                    <div class="form-group">
                        <label>Ana Baslik</label>
                        <input type="text" name="hero.headline" value="<?= tv($l, 'hero.headline') ?>">
                    </div>
                    <div class="form-group">
                        <label>Alt Baslik</label>
                        <textarea name="hero.subheadline" rows="2"><?= tv($l, 'hero.subheadline') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Birincil Buton Metni</label>
                        <input type="text" name="hero.cta_primary" value="<?= tv($l, 'hero.cta_primary') ?>">
                    </div>
                    <div class="form-group">
                        <label>Ikincil Buton Metni</label>
                        <input type="text" name="hero.cta_secondary" value="<?= tv($l, 'hero.cta_secondary') ?>">
                    </div>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== SERVICES ===== -->
        <section class="tab-panel" id="panel-services">
            <div class="panel-header">
                <h2>Hizmetler</h2>
                <p>6 hizmet karti icerigi</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Bolum Etiketi</label>
                        <input type="text" name="services.section_label" value="<?= tv($l, 'services.section_label') ?>">
                    </div>
                    <div class="form-group">
                        <label>Bolum Basligi</label>
                        <input type="text" name="services.section_title" value="<?= tv($l, 'services.section_title') ?>">
                    </div>
                    <?php for ($i = 0; $i < 6; $i++): ?>
                    <fieldset class="form-fieldset">
                        <legend>Hizmet <?= $i + 1 ?></legend>
                        <div class="form-group">
                            <label>Ikon (city, nature, culture, sea, food, private)</label>
                            <input type="text" name="services.items.<?= $i ?>.icon" value="<?= tv($l, "services.items.$i.icon") ?>">
                        </div>
                        <div class="form-group">
                            <label>Baslik</label>
                            <input type="text" name="services.items.<?= $i ?>.title" value="<?= tv($l, "services.items.$i.title") ?>">
                        </div>
                        <div class="form-group">
                            <label>Aciklama</label>
                            <textarea name="services.items.<?= $i ?>.description" rows="2"><?= tv($l, "services.items.$i.description") ?></textarea>
                        </div>
                    </fieldset>
                    <?php endfor; ?>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== WHY US ===== -->
        <section class="tab-panel" id="panel-why_us">
            <div class="panel-header">
                <h2>Neden Biz</h2>
                <p>Istatistikler ve ozellikler</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Bolum Etiketi</label>
                        <input type="text" name="why_us.section_label" value="<?= tv($l, 'why_us.section_label') ?>">
                    </div>
                    <div class="form-group">
                        <label>Bolum Basligi</label>
                        <input type="text" name="why_us.section_title" value="<?= tv($l, 'why_us.section_title') ?>">
                    </div>
                    <h3 class="form-section-title">Istatistikler</h3>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <fieldset class="form-fieldset form-fieldset--inline">
                        <legend>Istatistik <?= $i + 1 ?></legend>
                        <div class="form-group">
                            <label>Deger</label>
                            <input type="text" name="why_us.stats.<?= $i ?>.stat" value="<?= tv($l, "why_us.stats.$i.stat") ?>">
                        </div>
                        <div class="form-group">
                            <label>Etiket</label>
                            <input type="text" name="why_us.stats.<?= $i ?>.label" value="<?= tv($l, "why_us.stats.$i.label") ?>">
                        </div>
                    </fieldset>
                    <?php endfor; ?>
                    <h3 class="form-section-title">Ozellikler</h3>
                    <?php for ($i = 0; $i < 3; $i++): ?>
                    <fieldset class="form-fieldset">
                        <legend>Ozellik <?= $i + 1 ?></legend>
                        <div class="form-group">
                            <label>Baslik</label>
                            <input type="text" name="why_us.features.<?= $i ?>.title" value="<?= tv($l, "why_us.features.$i.title") ?>">
                        </div>
                        <div class="form-group">
                            <label>Aciklama</label>
                            <textarea name="why_us.features.<?= $i ?>.desc" rows="2"><?= tv($l, "why_us.features.$i.desc") ?></textarea>
                        </div>
                    </fieldset>
                    <?php endfor; ?>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== ABOUT ===== -->
        <section class="tab-panel" id="panel-about">
            <div class="panel-header">
                <h2>Hakkimizda</h2>
                <p>Hikaye, misyon ve degerler</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Bolum Etiketi</label>
                        <input type="text" name="about.section_label" value="<?= tv($l, 'about.section_label') ?>">
                    </div>
                    <div class="form-group">
                        <label>Bolum Basligi</label>
                        <input type="text" name="about.section_title" value="<?= tv($l, 'about.section_title') ?>">
                    </div>
                    <div class="form-group">
                        <label>Hikaye Basligi</label>
                        <input type="text" name="about.story_title" value="<?= tv($l, 'about.story_title') ?>">
                    </div>
                    <div class="form-group">
                        <label>Hikaye Metni</label>
                        <textarea name="about.story_text" rows="3"><?= tv($l, 'about.story_text') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Misyon Basligi</label>
                        <input type="text" name="about.mission_title" value="<?= tv($l, 'about.mission_title') ?>">
                    </div>
                    <div class="form-group">
                        <label>Misyon Metni</label>
                        <textarea name="about.mission_text" rows="3"><?= tv($l, 'about.mission_text') ?></textarea>
                    </div>
                    <h3 class="form-section-title">Degerler</h3>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <fieldset class="form-fieldset form-fieldset--inline">
                        <legend>Deger <?= $i + 1 ?></legend>
                        <div class="form-group">
                            <label>Baslik</label>
                            <input type="text" name="about.values.<?= $i ?>.title" value="<?= tv($l, "about.values.$i.title") ?>">
                        </div>
                        <div class="form-group">
                            <label>Aciklama</label>
                            <input type="text" name="about.values.<?= $i ?>.desc" value="<?= tv($l, "about.values.$i.desc") ?>">
                        </div>
                    </fieldset>
                    <?php endfor; ?>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== CONTACT ===== -->
        <section class="tab-panel" id="panel-contact">
            <div class="panel-header">
                <h2>Iletisim</h2>
                <p>Iletisim bolumu icerigi</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Bolum Etiketi</label>
                        <input type="text" name="contact.section_label" value="<?= tv($l, 'contact.section_label') ?>">
                    </div>
                    <div class="form-group">
                        <label>Baslik</label>
                        <input type="text" name="contact.section_title" value="<?= tv($l, 'contact.section_title') ?>">
                    </div>
                    <div class="form-group">
                        <label>Slogan</label>
                        <input type="text" name="contact.tagline" value="<?= tv($l, 'contact.tagline') ?>">
                    </div>
                    <div class="form-group">
                        <label>CTA Buton Metni</label>
                        <input type="text" name="contact.cta_button" value="<?= tv($l, 'contact.cta_button') ?>">
                    </div>
                    <div class="form-group">
                        <label>CTA URL</label>
                        <input type="url" name="contact.cta_url" value="<?= tv($l, 'contact.cta_url') ?>">
                    </div>
                    <div class="form-group">
                        <label>Telefon Etiketi</label>
                        <input type="text" name="contact.phone_label" value="<?= tv($l, 'contact.phone_label') ?>">
                    </div>
                    <div class="form-group">
                        <label>E-posta Etiketi</label>
                        <input type="text" name="contact.email_label" value="<?= tv($l, 'contact.email_label') ?>">
                    </div>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

        <!-- ===== FOOTER ===== -->
        <section class="tab-panel" id="panel-footer">
            <div class="panel-header">
                <h2>Footer</h2>
                <p>Alt bilgi icerigi</p>
            </div>
            <?php foreach ($supported_langs as $l): ?>
            <div class="lang-block" data-lang="<?= $l ?>">
                <form class="admin-form" data-type="translations" data-lang="<?= $l ?>">
                    <div class="form-group">
                        <label>Slogan</label>
                        <input type="text" name="footer.tagline" value="<?= tv($l, 'footer.tagline') ?>">
                    </div>
                    <div class="form-group">
                        <label>Telif Hakki</label>
                        <input type="text" name="footer.rights" value="<?= tv($l, 'footer.rights') ?>">
                    </div>
                    <div class="form-group">
                        <label>Yasal Not</label>
                        <input type="text" name="footer.legal_note" value="<?= tv($l, 'footer.legal_note') ?>">
                    </div>
                    <button type="submit" class="btn btn--save">Kaydet</button>
                </form>
            </div>
            <?php endforeach; ?>
        </section>

    </main>
</div>

<!-- Toast notification -->
<div class="toast" id="toast"></div>

<script src="/admin/assets/admin.js"></script>
</body>
</html>
