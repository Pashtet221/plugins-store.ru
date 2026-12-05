<form class="psv3-contact-form" aria-label="Заявка Plugins-store" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="psv3_request">
    <input type="hidden" name="_wpnonce" value="<?php echo esc_attr(wp_create_nonce('psv3_request')); ?>">
    <?php wp_referer_field(); ?>
    <?php if (!empty($args['plugin_id'])) : ?>
        <input type="hidden" name="plugin_id" value="<?php echo esc_attr($args['plugin_id']); ?>">
    <?php endif; ?>
    <nav class="psv3-contact-channels" aria-label="Связаться со мной">
        <?php foreach (psv3_contact_channels() as $label => $url) : ?>
            <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="psv3-contact-fields">
        <label>Имя <input type="text" name="name" autocomplete="name"></label>
        <label>Email или Telegram <input type="text" name="contact" required></label>
        <label class="psv3-contact-wide">Сайт магазина <input type="url" name="website" autocomplete="url" placeholder="https://"></label>
        <label class="psv3-contact-wide">Комментарий <textarea name="message" rows="2"></textarea></label>
        <label class="psv3-contact-wide">Прикрепить файл <small>DOC, DOCX, PDF, TXT до 5 МБ</small>
            <input type="file" name="attachment" accept=".doc,.docx,.pdf,.txt">
        </label>
    </div>
    <div class="psv3-contact-actions">
        <button class="plain-action" type="submit">Отправить заявку →</button>
        <a href="<?php echo esc_url(psv3_url('privacy')); ?>">Политика конфиденциальности ↗</a>
    </div>
</form>
