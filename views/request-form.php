<form id="n-270-160" class="layer n-270-160 native-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><?php psv3_form_fields('request'); ?>
<?php if (!empty($args['plugin_id'])) : ?>
<input type="hidden" name="plugin_id" value="<?php echo esc_attr($args['plugin_id']); ?>">
<?php endif; ?>
<div id="n-270-162" class="layer n-270-162 field service-floating-field">
    <input id="service-name" type="text" name="name" placeholder=" " autocomplete="name">
    <label for="service-name">Имя</label>
</div>
<div id="n-270-165" class="layer n-270-165 field service-floating-field">
    <input id="service-contact" type="text" name="contact" placeholder=" " required>
    <label for="service-contact">Email или Telegram</label>
</div>
<div id="n-270-168" class="layer n-270-168 field service-floating-field">
    <input id="service-website" type="url" name="website" placeholder=" " autocomplete="url">
    <label for="service-website">Сайт магазина</label>
</div>
<div id="n-270-171" class="layer n-270-171 field service-floating-field service-floating-message">
    <textarea id="service-message" name="message" placeholder=" " required></textarea>
    <label for="service-message">Что нужно сделать</label>
</div>
<span id="n-270-173" class="layer n-270-173 text" >Укажите желаемый срок, если он уже известен.</span>
<button id="n-270-174" class="layer n-270-174" type="submit"><span id="n-270-175" class="layer n-270-175 text" >Отправить заявку →</span>
</button>
<a id="n-270-176" class="layer n-270-176 text" href="<?php echo esc_url(psv3_url('privacy')); ?>">Политика конфиденциальности ↗</a>
<label id="n-272-86" class="layer n-272-86 attachment" ><input type="file" name="attachment" accept=".doc,.docx,.pdf,.txt" aria-label="Прикрепить файл"><div id="n-272-87" class="layer n-272-87" ><div id="n-272-88" class="layer n-272-88 image-layer" ><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/272_88.png')); ?>" alt="" style="object-fit:fill"></div>
</div>
<span id="n-272-89" class="layer n-272-89 text" >Прикрепить файл</span>
<span id="n-272-90" class="layer n-272-90 text" >DOC, DOCX, PDF, TXT</span>
</label>
</form>
