<?php
$platforms = psv3_plugin_platforms();
$platform = isset($_GET['platform']) && is_string($_GET['platform']) ? sanitize_key(wp_unslash($_GET['platform'])) : '';
$platform = isset($platforms[$platform]) ? $platform : '';
$catalog_url = psv3_plugin_catalog_url($platform);
$plugins = psv3_catalog_plugins();
if ($platform !== '') {
    $plugins = array_filter($plugins, static fn ($plugin) => in_array($platform, $plugin['platforms'], true));
}
$categories = [];
foreach ($plugins as $plugin) {
    foreach ($plugin['categories'] as $label) {
        $categories[$label] = $label;
    }
}
$requested = isset($_GET['filter']) && is_string($_GET['filter']) ? sanitize_text_field(wp_unslash($_GET['filter'])) : '';
$selected = $categories[$requested] ?? '';
$visible = $selected === '' ? $plugins : array_filter($plugins, static fn ($plugin) => in_array($selected, $plugin['categories'], true));
$comparable = array_filter($plugins, static fn ($plugin) => $plugin['summary'] !== '');
$show_comparison = count(array_intersect_key($comparable, $visible)) > 1;
?>
<article class="scene n-268-86 plugin-catalog">
<header id="n-268-88" class="layer n-268-88 section site-header" ><a id="n-268-89" class="layer n-268-89 text site-brand" href="<?php echo esc_url(psv3_url('home')); ?>"><?php get_template_part('views/site-logo'); ?></a>
<button id="n-268-90" class="layer n-268-90 text" data-open="mega" aria-haspopup="dialog" aria-controls="overlay-mega" aria-expanded="false" type="button">Плагины</button>
<a id="n-268-91" class="layer n-268-91 text" href="<?php echo esc_url(psv3_url('services')); ?>">Услуги</a>
<a id="n-268-92" class="layer n-268-92 text" href="<?php echo esc_url(psv3_url('home')); ?>#n-240-134">Мини-кейсы</a>
<a id="n-268-93" class="layer n-268-93 text" href="<?php echo esc_url(psv3_url('purchase-terms')); ?>">Документация</a>
<button id="n-268-94" class="layer n-268-94" data-open="profile-menu" type="button"><span id="n-268-95" class="layer n-268-95 text" >Вход в ЛК</span>
</button>
<a id="n-275-265" class="layer n-275-265 text" href="<?php echo esc_url(psv3_url('blog')); ?>">Блог</a>
<a id="n-277-173" class="layer n-277-173 text" href="<?php echo esc_url(psv3_url('contacts')); ?>">Контакты</a>
<?php get_template_part('views/mobile-nav-toggle'); ?>
</header>
<div class="plugin-catalog-content">
    <nav class="plugin-breadcrumbs" aria-label="Хлебные крошки">
        <a href="<?php echo esc_url(psv3_url('home')); ?>">Главная</a>
        <span aria-current="page">Плагины</span>
    </nav>
    <header class="plugin-catalog-intro">
        <h1>Каталог плагинов</h1>
        <p>Решения для WooCommerce и 1С-Битрикс. Выберите, что нужно доработать в вашем магазине.</p>
        <?php if ($plugins) : ?>
            <div class="plugin-catalog-actions">
                <a class="plugin-catalog-action-primary" href="#catalog-plugins">Смотреть решения ↓</a>
                <?php if (count($comparable) > 1) : ?>
                    <a class="plugin-catalog-action-secondary" href="#catalog-comparison" <?php if (!$show_comparison) : ?>hidden<?php endif; ?>>Сравнить ↓</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </header>
    <section id="catalog-plugins" aria-labelledby="catalog-title">
        <h2 id="catalog-title"><?php echo esc_html($platforms[$platform] ?? 'Все решения'); ?></h2>
        <?php if ($platform !== '') : ?>
            <p><a href="<?php echo esc_url(psv3_plugin_catalog_url()); ?>">Все платформы ↗</a></p>
        <?php endif; ?>
        <?php if ($categories) : ?>
            <nav class="plugin-catalog-filters" data-catalog-filters aria-label="Категории плагинов">
                <a data-catalog-filter="" href="<?php echo esc_url($catalog_url . '#catalog-plugins'); ?>" <?php if ($selected === '') : ?>aria-current="true"<?php endif; ?>>Все</a>
                <?php foreach ($categories as $category) : ?>
                    <a data-catalog-filter="<?php echo esc_attr($category); ?>" href="<?php echo esc_url(add_query_arg('filter', rawurlencode($category), $catalog_url) . '#catalog-plugins'); ?>" <?php if ($selected === $category) : ?>aria-current="true"<?php endif; ?>><?php echo esc_html($category); ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <?php if ($plugins) : ?>
            <p class="plugin-catalog-count" role="status">Найдено: <span data-catalog-count><?php echo esc_html((string) count($visible)); ?></span></p>
            <div class="plugin-catalog-grid">
                <?php foreach ($plugins as $key => $plugin) : ?>
                    <article class="plugin-catalog-card" data-catalog-categories="<?php echo esc_attr(wp_json_encode($plugin['categories'])); ?>" <?php if (!isset($visible[$key])) : ?>hidden<?php endif; ?>>
                        <?php echo get_the_post_thumbnail($plugin['id'], 'medium_large', ['loading' => 'lazy']); ?>
                        <div class="plugin-catalog-card-body">
                            <?php if ($plugin['categories']) : ?>
                                <p class="plugin-catalog-category"><?php echo esc_html(implode(' · ', $plugin['categories'])); ?></p>
                            <?php endif; ?>
                            <h3><a href="<?php echo esc_url($plugin['url']); ?>"><?php echo esc_html($plugin['title']); ?></a></h3>
                            <?php if ($plugin['summary'] !== '') : ?>
                                <p class="plugin-catalog-summary"><?php echo esc_html($plugin['summary']); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>В каталоге пока нет опубликованных плагинов.</p>
        <?php endif; ?>
    </section>
    <?php if (count($comparable) > 1) : ?>
        <section id="catalog-comparison" class="plugin-catalog-comparison" <?php if (!$show_comparison) : ?>hidden<?php endif; ?> aria-labelledby="catalog-comparison-title">
            <h2 id="catalog-comparison-title">Какой плагин выбрать</h2>
            <table>
                <thead><tr><th scope="col">Плагин</th><th scope="col">Что делает</th></tr></thead>
                <tbody>
                    <?php foreach ($comparable as $key => $plugin) : ?>
                        <tr data-catalog-categories="<?php echo esc_attr(wp_json_encode($plugin['categories'])); ?>" <?php if (!isset($visible[$key])) : ?>hidden<?php endif; ?>>
                            <th scope="row"><a href="<?php echo esc_url($plugin['url']); ?>"><?php echo esc_html($plugin['title']); ?></a></th>
                            <td><?php echo esc_html($plugin['summary']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endif; ?>
    <section class="plugin-catalog-request">
        <h2>Не нашли подходящий плагин?</h2>
        <p>Расскажите, что нужно магазину. Подберём решение или обсудим разработку.</p>
        <a href="<?php echo esc_url(psv3_url('services') . '#n-270-156'); ?>">Описать задачу ↗</a>
    </section>
</div>
<footer id="n-268-196" class="layer n-268-196 section site-footer" ><div id="n-268-197" class="layer n-268-197" ><div id="n-268-198" class="layer n-268-198" ><a id="n-268-199" class="layer n-268-199 text" href="<?php echo esc_url(psv3_url('home')); ?>">plugins.store</a>
<span id="n-268-200" class="layer n-268-200 text" >Плагины и разработка
для интернет-магазинов</span>
</div>
<div id="n-268-201" class="layer n-268-201" ><a id="n-268-202" class="layer n-268-202 text" href="<?php echo esc_url(psv3_url('plugins')); ?>">Плагины</a>
</div>
<div id="n-268-206" class="layer n-268-206" ><a id="n-268-207" class="layer n-268-207 text" href="<?php echo esc_url(psv3_url('services')); ?>">Услуги</a>
<span id="n-268-208" class="layer n-268-208 text" >Разработка плагинов</span>
<span id="n-268-209" class="layer n-268-209 text" >Доработка магазинов</span>
<span id="n-268-210" class="layer n-268-210 text" >Техническая поддержка</span>
</div>
<div id="n-268-211" class="layer n-268-211" ><span id="n-268-212" class="layer n-268-212 text" >Помощь</span>
<a id="n-268-213" class="layer n-268-213 text" href="<?php echo esc_url(psv3_url('purchase-terms')); ?>">Документация</a>
<a id="n-268-214" class="layer n-268-214 text" href="<?php echo esc_url(psv3_url('account')); ?>">Личный кабинет</a>
<a id="n-268-215" class="layer n-268-215 text" href="<?php echo esc_url(psv3_telegram()); ?>">Telegram</a>
</div>
</div>
<div id="n-268-216" class="layer n-268-216 ornament" ></div>
<div id="n-268-217" class="layer n-268-217" ><span id="n-268-218" class="layer n-268-218 text" >© Plugins-store</span>
<div id="n-268-219" class="layer n-268-219" ><a id="n-268-220" class="layer n-268-220 text" href="<?php echo esc_url(psv3_url('privacy')); ?>">Политика конфиденциальности</a>
<a id="n-268-221" class="layer n-268-221 text" href="<?php echo esc_url(psv3_url('offer')); ?>">Публичная оферта</a>
<a id="n-268-222" class="layer n-268-222 text" href="<?php echo esc_url(psv3_url('purchase-terms')); ?>">Гарантии и возврат</a>
</div>
</div>
</footer>
</article>
