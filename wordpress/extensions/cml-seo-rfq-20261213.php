<?php
/**
 * Plugin Name: ChinaMudLogging Product and Application Enquiries
 * Description: Link published equipment and application references to the existing local enquiry form.
 */
defined('ABSPATH') || exit;

function cml_seo_rfq_page_id(string $lang, string $kind): int {
    $id = (int) (get_option('cml_pages', [])[$lang][$kind] ?? 0);
    return $id && get_post_status($id) === 'publish' ? $id : 0;
}

function cml_seo_rfq_link(string $lang, int $source, string $subject, string $label, bool $button = false): string {
    $contact = cml_seo_rfq_page_id($lang, 'contact');
    if (!$contact || $subject === '') return '';
    $url = add_query_arg(['product' => rawurlencode($subject), 'cml_from' => $source], get_permalink($contact));
    return '<a data-cml-seo-rfq' . ($button ? ' class="cml-button"' : '') . ' href="'
        . esc_url($url . '#cml-quote-form') . '">' . esc_html($label) . '</a>';
}

function cml_seo_rfq_product_html(string $html): string {
    if (!is_singular('cml_product') || !function_exists('cml_catsync_managed') || !cml_catsync_managed()
        || str_contains($html, 'data-cml-seo-rfq')) return $html;
    $id = get_queried_object_id();
    $lang = get_post_meta($id, '_cml_catalogue_sync_lang', true);
    if (!in_array($lang, ['en', 'zh'], true)) return $html;
    $title = html_entity_decode((string) get_post_field('post_title', $id, 'raw'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $link = cml_seo_rfq_link($lang, $id, $title, $lang === 'zh' ? '填写设备询价单' : 'Request a quotation', true);
    $actions = '<div class="cml-actions">';
    return $link && substr_count($html, $actions) === 1 ? str_replace($actions, $actions . $link, $html) : $html;
}
add_filter('render_block_cml/product', 'cml_seo_rfq_product_html', 210);

function cml_seo_rfq_application_html(string $html): string {
    if (!is_page() || !function_exists('cml_language') || str_contains($html, 'data-cml-seo-rfq')) return $html;
    $lang = cml_language();
    $id = get_queried_object_id();
    if (!in_array($lang, ['en','zh'], true) || !$id || $id !== cml_seo_rfq_page_id($lang, 'applications')) return $html;
    $strings = cml_strings($lang);
    $zh = $lang === 'zh';
    $routes = [
        'app1' => ['drilling-monitoring', $zh ? '钻井监测设备' : 'Drilling monitoring equipment', 'sw-v-mud-logging-unit'],
        'app2' => ['formation-evaluation', $zh ? '地层评价设备' : 'Formation evaluation equipment', 'qfa-1d-quantitative-fluorescence-detector'],
        'app3' => ['mud-logging-sensors', $zh ? '录井传感器选型' : 'Mud logging sensor selection', 'cnps-8d08-mud-conductivity-sensor'],
    ];
    $contact = cml_seo_rfq_page_id($lang, 'contact');
    if (!$contact) return $html;
    $original = '<a href="' . esc_url(get_permalink($contact)) . '">' . esc_html($strings['quote']) . ' →</a>';

    // Retain the editor's headings, descriptions and any links outside the original quote actions.
    return preg_replace_callback('~<article\b[^>]*>.*?</article>~si', static function ($match) use ($routes, $strings, $lang, $id, $original) {
        $card = $match[0];
        if (!str_contains($card, $original)) return $card;
        foreach ($routes as $key => [$family, $label, $slug]) {
            if (!str_contains($card, '<h2>' . esc_html($strings[$key]) . '</h2>')) continue;
            // The current Polylang term filter otherwise excludes the English source on Chinese pages.
            $terms = get_terms(['taxonomy' => 'cml_family', 'slug' => $family, 'lang' => 'en', 'hide_empty' => false, 'fields' => 'ids', 'number' => 1]);
            $term_id = is_array($terms) && $terms ? (int) $terms[0] : 0;
            $post = get_page_by_path($slug, OBJECT, 'cml_product');
            $model = $post ? (int) $post->ID : 0;
            if ($lang !== 'en') {
                $term_id = $term_id && function_exists('pll_get_term') ? (int) pll_get_term($term_id, $lang) : 0;
                $model = $model && function_exists('pll_get_post') ? (int) pll_get_post($model, $lang) : 0;
            }
            $list = [];
            $url = $term_id ? get_term_link($term_id, 'cml_family') : '';
            if (is_string($url) && $url !== '') $list[] = '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
            if ($model && get_post_type($model) === 'cml_product' && get_post_status($model) === 'publish') {
                $list[] = '<a href="' . esc_url(get_permalink($model)) . '">' . esc_html(html_entity_decode(
                    (string) get_post_field('post_title', $model, 'raw'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) . '</a>';
            }
            $list[] = cml_seo_rfq_link($lang, $id, $strings[$key], $strings['quote']);
            return str_replace($original, '<ul><li>' . implode('</li><li>', $list) . '</li></ul>', $card);
        }
        return $card;
    }, $html);
}
add_filter('render_block_cml/applications', 'cml_seo_rfq_application_html', 20);

function cml_seo_rfq_contact_lang(): string {
    if (!is_page() || !function_exists('cml_language')) return '';
    $lang = cml_language();
    return in_array($lang, ['en', 'zh'], true) && get_queried_object_id() === cml_seo_rfq_page_id($lang, 'contact') ? $lang : '';
}

add_filter('render_block_cml/inquiry', static function (string $html): string {
    if (cml_seo_rfq_contact_lang() === '') return $html;
    $tags = new WP_HTML_Tag_Processor($html);
    while ($tags->next_tag('FORM')) {
        if ($tags->get_attribute('data-cml-inquiry') !== null) {
            $tags->set_attribute('id', 'cml-quote-form');
            break;
        }
    }
    return $tags->get_updated_html();
}, 220);

add_action('wp_enqueue_scripts', static function () {
    if (cml_seo_rfq_contact_lang() === '' || !wp_script_is('cml-inquiry', 'enqueued')) return;
    // Read the query in the browser so a shared cached contact page can serve every model.
    wp_add_inline_script('cml-inquiry', <<<'JS'
(() => {
  const origin = new URL(location.href).searchParams.get('cml_from');
  const form = document.getElementById('cml-quote-form');
  if (!form || !/^[1-9]\d*$/.test(origin || '')) return;
  form.addEventListener('formdata', event => event.formData.set('cml_from', origin));
  if (location.hash !== '#cml-quote-form') return;
  const details = form.closest('details');
  if (details) details.open = true;
  form.scrollIntoView({ block: 'start' });
})();
JS
    );
}, 220);

function cml_seo_rfq_record_source($response, $handler, WP_REST_Request $request) {
    if ($response !== null || $request->get_route() !== '/cml/v1/inquiries' || $request->get_method() !== 'POST') return $response;
    $data = $request->get_json_params();
    $from = $data['cml_from'] ?? '';
    $lang = $data['language'] ?? '';
    if (!is_string($from) || !preg_match('/^[1-9][0-9]{0,9}$/D', $from) || !in_array($lang, ['en','zh'], true)) return $response;
    $contact = cml_seo_rfq_page_id($lang, 'contact');
    if (!$contact || ($data['source'] ?? '') !== wp_parse_url(get_permalink($contact), PHP_URL_PATH)) return $response;
    $id = (int) $from;
    if (get_post_status($id) !== 'publish') return $response;
    $application = $id === cml_seo_rfq_page_id($lang, 'applications');
    $product = get_post_type($id) === 'cml_product' && function_exists('cml_catsync_managed')
        && cml_catsync_managed($id) && get_post_meta($id, '_cml_catalogue_sync_lang', true) === $lang;
    if ($application || $product) $request->set_param('source', wp_parse_url(get_permalink($id), PHP_URL_PATH));
    return $response;
}
add_filter('rest_request_before_callbacks', 'cml_seo_rfq_record_source', 10, 3);
