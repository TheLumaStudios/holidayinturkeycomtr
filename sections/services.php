<section class="section services" id="services" aria-labelledby="services-heading">
    <div class="container">

        <div class="section__header" data-reveal>
            <span class="section__label"><?= t('services.section_label') ?></span>
            <h2 class="section__title" id="services-heading"><?= t('services.section_title') ?></h2>
        </div>

        <div class="services__grid">
            <?php foreach (t_arr('services.items') as $i => $item): ?>
            <article class="card card--service" data-reveal data-reveal-delay="<?= $i * 80 ?>">
                <div class="card__icon" aria-hidden="true">
                    <?php
                    $icon_path = __DIR__ . '/../assets/images/icons/' . htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') . '.svg';
                    if (file_exists($icon_path)) {
                        include $icon_path;
                    }
                    ?>
                </div>
                <h3 class="card__title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="card__desc"><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>
