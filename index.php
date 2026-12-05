<?php
defined('ABSPATH') || exit;
$view = psv3_view();
$is_single_post = is_singular('post');
$is_single_plugin = is_singular('wp-plugins');
$is_single_service = is_singular('psv3_service');
$account_requires_login = $view === 'account' && !is_user_logged_in();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- Yandex.Metrika counter -->
<script>
    (function (window, document, url) {
        window.ym = window.ym || function () {
            (window.ym.a = window.ym.a || []).push(arguments);
        };
        window.ym.l = Date.now();

        for (var index = 0; index < document.scripts.length; index++) {
            if (document.scripts[index].src === url) return;
        }

        var tag = document.createElement('script');
        tag.async = true;
        tag.src = url;
        document.head.appendChild(tag);
    })(window, document, 'https://mc.yandex.ru/metrika/tag.js?id=108973499');

    ym(108973499, 'init', {
        ssr: true,
        webvisor: true,
        clickmap: true,
        ecommerce: 'dataLayer',
        referrer: document.referrer,
        url: location.href,
        accurateTrackBounce: true,
        trackLinks: true
    });
</script>
<noscript>
    <img src="https://mc.yandex.ru/watch/108973499" width="1" height="1" style="position:absolute; left:-9999px;" alt="">
</noscript>
<!-- /Yandex.Metrika counter -->
<main id="content">
<?php psv3_notice(); ?>
<?php if (!$is_single_post && !$is_single_plugin && !$is_single_service && (!$view || $account_requires_login)) : ?>
    <header class="mobile-fallback-header">
        <a href="<?php echo esc_url(psv3_url('home')); ?>"><?php get_template_part('views/site-logo'); ?></a>
        <?php get_template_part('views/mobile-nav-toggle'); ?>
    </header>
<?php endif; ?>
<?php if ($account_requires_login) : ?>
    <div class="editor-content"><h1>Личный кабинет</h1><p>Войдите, чтобы открыть кабинет.</p><button type="button" class="plain-action" data-open="login">Войти</button></div>
<?php elseif ($is_single_plugin) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('views/single-plugin'); ?>
    <?php endwhile; ?>
<?php elseif ($is_single_service) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('views/single-service'); ?>
    <?php endwhile; ?>
<?php elseif ($is_single_post) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('views/single-post'); ?>
    <?php endwhile; ?>
<?php elseif ($view) : ?>
    <div class="scene-host"><?php require get_theme_file_path('/views/' . $view . '.php'); ?></div>
    <?php if ($view !== 'home' && is_page() && trim((string) get_post_field('post_content', get_queried_object_id()))) : ?>
        <section class="editor-content"><?php while (have_posts()) { the_post(); the_content(); } ?></section>
    <?php endif; ?>
<?php else : ?>
    <div class="editor-content">
        <nav class="editor-nav"><a href="<?php echo esc_url(home_url('/')); ?>">Plugins-store</a> · <a href="<?php echo esc_url(psv3_url('plugins')); ?>">Каталог</a> · <a href="<?php echo esc_url(psv3_url('blog')); ?>">Блог</a></nav>
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article><h1><?php if (is_singular()) { the_title(); } else { ?><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><?php } ?></h1>
            <?php if (is_singular()) { the_content(); } else { the_excerpt(); } ?></article>
        <?php endwhile; the_posts_pagination(); else : ?>
            <h1>Страница не найдена</h1>
        <?php endif; ?>
    </div>
<?php endif; ?>
</main>
<?php
$dialog_labels = [
    'mobile-nav' => 'Меню сайта',
    'mega' => 'Каталог плагинов',
    'profile-menu' => 'Меню личного кабинета',
    'login' => 'Вход в аккаунт',
    'reset' => 'Восстановление пароля',
    'ticket' => 'Новое обращение',
];
foreach ($dialog_labels as $overlay => $dialog_label) :
?>
    <dialog id="overlay-<?php echo esc_attr($overlay); ?>" class="ps-dialog ps-dialog-<?php echo esc_attr($overlay); ?>" aria-label="<?php echo esc_attr($dialog_label); ?>">
        <?php if (in_array($overlay, ['mega', 'profile-menu'], true)) : ?>
            <button class="dialog-dismiss" type="button" data-close>Закрыть ×</button>
        <?php endif; ?>
        <?php require get_theme_file_path('/views/' . $overlay . '.php'); ?>
    </dialog>
<?php endforeach; ?>
<?php wp_footer(); ?>
</body>
</html>
