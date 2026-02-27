    <footer class="site-footer">
        <div class="container">
            <div class="footer__grid">

                <!-- Brand column -->
                <div class="footer__brand">
                    <a href="/?lang=<?= $lang ?>" class="footer__logo">
                        Holiday <em>in Turkey</em>
                    </a>
                    <p class="footer__tagline"><?= t('footer.tagline') ?></p>
                    <div class="footer__social">
                        <a href="<?= CONTACT_URL ?>" target="_blank" rel="noopener noreferrer" class="footer__social-link" aria-label="Website">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Quick links column -->
                <div class="footer__links">
                    <h3 class="footer__links-title"><?= t('footer.nav_label') ?></h3>
                    <ul role="list">
                        <li><a href="#services"><?= t('footer.links.services') ?></a></li>
                        <li><a href="#why-us"><?= t('footer.links.why_us') ?></a></li>
                        <li><a href="#about"><?= t('footer.links.about') ?></a></li>
                        <li><a href="#contact"><?= t('footer.links.contact') ?></a></li>
                    </ul>
                </div>

                <!-- Contact column -->
                <div class="footer__contact">
                    <h3 class="footer__links-title"><?= t('nav.contact') ?></h3>
                    <ul role="list">
                        <li>
                            <a href="tel:<?= htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?= CONTACT_URL ?>" target="_blank" rel="noopener noreferrer">
                                holidaytoursinturkey.com
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom bar -->
            <div class="footer__bottom">
                <p class="footer__rights"><?= t('footer.rights') ?></p>
                <p class="footer__legal"><?= t('footer.legal_note') ?></p>
                <!-- Language switcher in footer -->
                <div class="footer__langs">
                    <?php foreach (SUPPORTED_LANGS as $l): ?>
                    <a href="<?= lang_url($l) ?>"
                       class="footer__lang-btn <?= $l === $lang ? 'is-active' : '' ?>"
                       <?= $l === $lang ? 'aria-current="true"' : '' ?>>
                        <?= strtoupper($l) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </footer>

    <!-- Scripts -->
    <script src="/assets/js/nav.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="/assets/js/animations.js?v=<?= ASSETS_VERSION ?>"></script>
    <script src="/assets/js/main.js?v=<?= ASSETS_VERSION ?>"></script>
</body>
</html>
