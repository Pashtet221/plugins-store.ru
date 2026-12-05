<div class="scene-host post-scene-host">
    <div class="scene post-scene plugin-scene">
        <?php get_template_part('views/plugin-header'); ?>
        <article <?php post_class('post-layout plugin-layout'); ?>>
            <nav class="plugin-breadcrumbs" aria-label="Хлебные крошки">
                <a href="<?php echo esc_url(psv3_url('home')); ?>">Главная</a>
                <a href="<?php echo esc_url(psv3_url('services')); ?>">Услуги</a>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>
            <?php $protected = post_password_required(); ?>
            <header class="plugin-hero<?php if (!$protected && has_post_thumbnail()) : ?> plugin-hero-with-cover<?php endif; ?>">
                <div class="plugin-intro">
                    <h1><?php the_title(); ?></h1>
                    <?php if (!$protected && has_excerpt()) : ?>
                        <div class="plugin-summary"><?php the_excerpt(); ?></div>
                    <?php endif; ?>
                    <?php if (!$protected) : ?>
                        <div class="plugin-actions">
                            <a class="plugin-action-primary" href="<?php echo esc_url(psv3_url('services') . '#n-270-156'); ?>">Обсудить задачу ↗</a>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!$protected && has_post_thumbnail()) : ?>
                    <div class="plugin-cover"><?php the_post_thumbnail('large'); ?></div>
                <?php endif; ?>
            </header>
            <section class="plugin-details post-body" aria-label="Описание услуги">
                <?php the_content(); ?>
                <?php wp_link_pages(['before' => '<nav class="post-pagination" aria-label="Страницы описания">', 'after' => '</nav>']); ?>
            </section>
        </article>
        <?php get_template_part('views/plugin-footer'); ?>
    </div>
</div>
