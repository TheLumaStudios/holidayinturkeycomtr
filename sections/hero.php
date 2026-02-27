<section class="hero" id="home" aria-labelledby="hero-heading">

    <!-- Background image + overlay -->
    <div class="hero__bg" aria-hidden="true">
        <img src="/assets/images/hero/turkey-hero.jpg"
             alt=""
             class="hero__image"
             loading="eager"
             fetchpriority="high">
        <div class="hero__overlay"></div>
    </div>

    <!-- Content -->
    <div class="hero__content container">
        <div class="hero__text" data-reveal>
            <span class="hero__eyebrow"><?= t('hero.eyebrow') ?></span>
            <h1 class="hero__title" id="hero-heading"><?= t('hero.headline') ?></h1>
            <p class="hero__subtitle"><?= t('hero.subheadline') ?></p>
            <div class="hero__ctas">
                <a href="#services" class="btn btn--primary btn--large">
                    <?= t('hero.cta_primary') ?>
                </a>
                <a href="#contact" class="btn btn--ghost btn--large">
                    <?= t('hero.cta_secondary') ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Scroll hint -->
    <div class="hero__scroll-hint" aria-hidden="true">
        <span class="hero__scroll-text"><?= t('hero.scroll_hint') ?></span>
        <div class="hero__scroll-arrow"></div>
    </div>

</section>
