<?php
/**
 * Compact inline inquiry for product pages. It posts through inquiry.js to the
 * same cml/v1 form-token and inquiries endpoints, with the same honeypot,
 * language and consent fields as the contact-page form.
 */
defined('ABSPATH') || exit;

// Optional WhatsApp contact. Leave empty until the business number is confirmed;
// set it in wp-config.php, e.g. define('CML_WHATSAPP_NUMBER', '+86 ...').
if (!defined('CML_WHATSAPP_NUMBER')) define('CML_WHATSAPP_NUMBER', '');

/** wa.me link for the configured number, or '' when unset or not a plausible E.164 number. */
function cml_whatsapp_url(string $text = ''): string {
    $digits = preg_replace('/\D+/', '', (string)CML_WHATSAPP_NUMBER);
    if (!preg_match('/^[1-9]\d{7,14}$/', $digits)) return '';
    return 'https://wa.me/' . $digits . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function cml_whatsapp_link(string $product = ''): string {
    $url = cml_whatsapp_url($product !== '' ? cml_t('quick_product') . ' ' . $product : '');
    if ($url === '') return '';
    return '<a class="cml-button secondary cml-whatsapp" href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html(cml_t('whatsapp')) . '</a>';
}

/** Product-page inquiry form; the product is fixed server-side from the current post. */
function cml_product_inquiry(int $id): string {
    $product = mb_substr(html_entity_decode(get_the_title($id), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 0, 300);
    $heading = 'cml-quick-inquiry-' . $id;
    return '<section class="cml-inquiry-layout cml-quick-inquiry" aria-labelledby="' . esc_attr($heading) . '">'
        . '<h2 id="' . esc_attr($heading) . '">' . esc_html(cml_t('quick_title')) . '</h2>'
        . '<form data-cml-inquiry data-token="' . esc_url(rest_url('cml/v1/form-token')) . '" data-endpoint="' . esc_url(rest_url('cml/v1/inquiries')) . '" data-sending="' . esc_attr(cml_t('sending')) . '" data-saved="' . esc_attr(cml_t('saved')) . '" data-error="' . esc_attr(cml_t('form_error')) . '">'
        . '<p class="cml-note">' . esc_html(cml_t('quick_intro')) . '</p>'
        . '<p class="cml-quick-product">' . esc_html(cml_t('quick_product')) . ' <bdi>' . esc_html($product) . '</bdi></p>'
        . '<input type="hidden" name="product" value="' . esc_attr($product) . '" data-cml-fixed>'
        . '<label>' . esc_html(cml_t('name')) . ' *<input name="name" type="text" autocomplete="name" maxlength="160" required></label>'
        . '<label>' . esc_html(cml_t('email')) . ' *<input name="email" type="email" autocomplete="email" maxlength="254" required></label>'
        . '<label>' . esc_html(cml_t('quick_message')) . ' *<textarea name="message" rows="4" maxlength="2500" required></textarea></label>'
        . '<div class="cml-trap" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>'
        . '<input type="hidden" name="language" value="' . esc_attr(cml_language()) . '">'
        . '<label class="cml-consent"><input type="checkbox" name="consent" required> ' . esc_html(cml_t('consent')) . ' * <a href="' . esc_url(cml_page_url('privacy')) . '">' . esc_html(cml_t('privacy')) . '</a></label>'
        . '<button class="cml-button" type="submit">' . esc_html(cml_t('submit')) . '</button>'
        . '<p role="status" aria-live="polite"></p><noscript>' . esc_html(cml_t('form_error')) . '</noscript></form></section>';
}
