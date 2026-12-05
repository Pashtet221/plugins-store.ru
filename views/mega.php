<?php
$platforms = psv3_plugin_platforms();
$plugins = psv3_catalog_plugins();
$service_url = psv3_url('services') . '#n-270-156';
?>
<div class="plugin-mega" data-plugin-mega>
    <div class="plugin-mega-platforms" role="tablist" tabindex="-1" autofocus aria-orientation="vertical" aria-label="Платформы плагинов">
        <?php foreach ($platforms + ['all' => 'Все плагины'] as $platform => $label) : ?>
            <button type="button" class="plugin-mega-choice" role="tab" id="mega-tab-<?php echo esc_attr($platform); ?>" data-mega-choice="<?php echo esc_attr($platform); ?>" aria-controls="mega-<?php echo esc_attr($platform); ?>" tabindex="<?php echo $platform === 'woocommerce' ? '0' : '-1'; ?>" aria-selected="<?php echo $platform === 'woocommerce' ? 'true' : 'false'; ?>">
                <?php echo esc_html($label); ?>
            </button>
        <?php endforeach; ?>
    </div>
    <div class="plugin-mega-results">
        <?php foreach ($platforms + ['all' => 'Все плагины'] as $platform => $label) : ?>
            <?php
            $results = $platform === 'all' ? $plugins : array_filter($plugins, static fn ($plugin) => in_array($platform, $plugin['platforms'], true));
            $title = $platform === 'all' ? $label : 'Плагины для ' . $label;
            ?>
            <section id="mega-<?php echo esc_attr($platform); ?>" class="plugin-mega-panel" role="tabpanel" data-mega-panel="<?php echo esc_attr($platform); ?>" aria-labelledby="mega-tab-<?php echo esc_attr($platform); ?>" <?php if ($platform !== 'woocommerce') : ?>hidden<?php endif; ?>>
                <h2><?php echo esc_html($title); ?></h2>
                <?php if ($results) : ?>
                    <ul>
                        <?php foreach (array_slice($results, 0, 3) as $plugin) : ?>
                            <li>
                                <a data-nav-anchor href="<?php echo esc_url($plugin['url']); ?>"><?php echo esc_html($plugin['title']); ?></a>
                                <?php if ($plugin['summary'] !== '') : ?>
                                    <p><?php echo esc_html(wp_trim_words($plugin['summary'], 12)); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="plugin-mega-more" data-nav-anchor href="<?php echo esc_url(psv3_plugin_catalog_url($platform === 'all' ? '' : $platform)); ?>"><?php echo esc_html($platform === 'all' ? 'Весь каталог' : 'Все плагины для ' . $label); ?> ↗</a>
                <?php else : ?>
                    <p>Готовых плагинов пока нет.</p>
                    <a class="plugin-mega-more" data-nav-anchor href="<?php echo esc_url($service_url); ?>">Обсудить разработку ↗</a>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
    <aside class="plugin-mega-promo">
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/media/c8df34b95dac56174534ad4d816bdce0ae03d43c.jpeg')); ?>" alt="" loading="lazy">
        <h2>Плагин под ваш магазин</h2>
        <p>Разработаем модуль или подключим интеграцию по API под ваши задачи.</p>
        <a data-nav-anchor href="<?php echo esc_url($service_url); ?>">Обсудить задачу ↗</a>
    </aside>
</div>
