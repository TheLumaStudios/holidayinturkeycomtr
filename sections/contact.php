<section class="section contact" id="contact" aria-labelledby="contact-heading">
    <div class="container">
        <div class="contact__inner" data-reveal>

            <span class="section__label"><?= t('contact.section_label') ?></span>
            <h2 class="contact__title" id="contact-heading"><?= t('contact.section_title') ?></h2>
            <p class="contact__tagline"><?= t('contact.tagline') ?></p>

            <!-- Primary CTA linking to the main booking site -->
            <a href="<?= t('contact.cta_url') ?>"
               class="btn btn--cta btn--xl"
               target="_blank"
               rel="noopener noreferrer">
                <?= t('contact.cta_button') ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                    <polyline points="15 3 21 3 21 9"/>
                    <line x1="10" y1="14" x2="21" y2="3"/>
                </svg>
            </a>

            <!-- Contact details -->
            <div class="contact__details">
                <a href="tel:<?= htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8') ?>" class="contact__detail">
                    <span class="contact__detail-label"><?= t('contact.phone_label') ?></span>
                    <span class="contact__detail-value"><?= htmlspecialchars(CONTACT_PHONE, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <a href="mailto:<?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?>" class="contact__detail">
                    <span class="contact__detail-label"><?= t('contact.email_label') ?></span>
                    <span class="contact__detail-value"><?= htmlspecialchars(CONTACT_EMAIL, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            </div>

        </div>
    </div>
</section>
