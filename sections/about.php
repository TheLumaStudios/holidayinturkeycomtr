<section class="section about" id="about" aria-labelledby="about-heading">
    <div class="container">
        <div class="about__grid">

            <!-- Text column -->
            <div class="about__content" data-reveal>
                <span class="section__label"><?= t('about.section_label') ?></span>
                <h2 class="section__title" id="about-heading"><?= t('about.section_title') ?></h2>

                <div class="about__block">
                    <h3 class="about__subtitle"><?= t('about.story_title') ?></h3>
                    <p class="about__text"><?= t('about.story_text') ?></p>
                </div>

                <div class="about__block">
                    <h3 class="about__subtitle"><?= t('about.mission_title') ?></h3>
                    <p class="about__text"><?= t('about.mission_text') ?></p>
                </div>

                <div class="about__values">
                    <?php foreach (t_arr('about.values') as $val): ?>
                    <div class="value-chip">
                        <strong><?= htmlspecialchars($val['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars($val['desc'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Image collage column -->
            <div class="about__images" data-reveal data-reveal-delay="200" aria-hidden="true">
                <div class="about__img-wrap about__img-wrap--main">
                    <img src="/assets/images/gallery/istanbul.jpg"
                         alt="<?= t('about.img_main_alt') ?>"
                         class="about__img"
                         loading="lazy"
                         width="600" height="400">
                </div>
                <div class="about__img-wrap about__img-wrap--accent">
                    <img src="/assets/images/gallery/cappadocia.jpg"
                         alt="<?= t('about.img_accent_alt') ?>"
                         class="about__img"
                         loading="lazy"
                         width="400" height="300">
                </div>
            </div>

        </div>
    </div>
</section>
