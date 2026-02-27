<header class="site-header" id="site-header">
    <nav class="nav container" aria-label="Main navigation">

        <!-- Logo -->
        <a href="/?lang=<?= $lang ?>" class="nav__logo" aria-label="<?= SITE_NAME ?> - Home">
            <svg class="nav__logo-mark" width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <circle cx="14" cy="14" r="13" stroke="currentColor" stroke-width="1.5"/>
                <path d="M14 6 L18 11 L14 9 L10 11 Z" fill="currentColor"/>
                <path d="M14 22 L10 17 L14 19 L18 17 Z" fill="currentColor"/>
                <circle cx="14" cy="14" r="3" fill="currentColor"/>
            </svg>
            <span class="nav__logo-text">Holiday <em>in Turkey</em></span>
        </a>

        <!-- Desktop navigation links -->
        <ul class="nav__links" role="list">
            <li><a href="#services" class="nav__link"><?= t('nav.services') ?></a></li>
            <li><a href="#why-us"   class="nav__link"><?= t('nav.why_us') ?></a></li>
            <li><a href="#about"    class="nav__link"><?= t('nav.about') ?></a></li>
            <li><a href="#contact"  class="nav__link"><?= t('nav.contact') ?></a></li>
        </ul>

        <!-- Actions: lang switcher + mobile toggle -->
        <div class="nav__actions">
            <a href="<?= lang_url(t('nav.lang_switch_target')) ?>"
               class="lang-switch"
               aria-label="Switch to <?= t('nav.lang_switch_label') ?>">
                <span class="lang-switch__code"><?= t('nav.lang_switch_label') ?></span>
            </a>

            <button class="nav__toggle"
                    id="nav-toggle"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="nav-mobile">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </nav>

    <!-- Mobile menu -->
    <div class="nav__mobile" id="nav-mobile" aria-hidden="true" role="dialog" aria-label="Mobile navigation">
        <button class="nav__mobile-close" id="nav-mobile-close" aria-label="Close menu">&#x2715;</button>
        <ul role="list">
            <li><a href="#services" class="nav__mobile-link"><?= t('nav.services') ?></a></li>
            <li><a href="#why-us"   class="nav__mobile-link"><?= t('nav.why_us') ?></a></li>
            <li><a href="#about"    class="nav__mobile-link"><?= t('nav.about') ?></a></li>
            <li><a href="#contact"  class="nav__mobile-link"><?= t('nav.contact') ?></a></li>
            <li class="nav__mobile-divider">
                <a href="<?= lang_url(t('nav.lang_switch_target')) ?>" class="nav__mobile-link nav__mobile-lang">
                    <?= t('nav.lang_switch_label') ?>
                </a>
            </li>
        </ul>
    </div>
</header>
