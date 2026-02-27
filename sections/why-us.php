<section class="section why-us" id="why-us" aria-labelledby="why-us-heading">
    <div class="container">

        <div class="section__header" data-reveal>
            <span class="section__label"><?= t('why_us.section_label') ?></span>
            <h2 class="section__title" id="why-us-heading"><?= t('why_us.section_title') ?></h2>
        </div>

        <!-- Stats bar -->
        <div class="stats-bar" data-reveal>
            <?php foreach (t_arr('why_us.stats') as $stat): ?>
            <div class="stat">
                <span class="stat__number"><?= htmlspecialchars($stat['stat'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="stat__label"><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Feature cards -->
        <div class="features-grid">
            <?php foreach (t_arr('why_us.features') as $i => $feat): ?>
            <div class="feature" data-reveal data-reveal-delay="<?= $i * 150 ?>">
                <div class="feature__number" aria-hidden="true"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
                <h3 class="feature__title"><?= htmlspecialchars($feat['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="feature__desc"><?= htmlspecialchars($feat['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
