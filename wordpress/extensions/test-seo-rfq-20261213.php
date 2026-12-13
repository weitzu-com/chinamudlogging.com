<?php
// Run in the published, disposable catalogue fixture, with cml-seo-rfq loaded as an MU plugin.
if (!defined('ABSPATH') || wp_get_environment_type() !== 'local' || !is_dir('/preview-results')) throw new RuntimeException('Isolated preview only.');
$check = static function ($pass, $message) { if (!$pass) throw new RuntimeException($message); };
$context = static function ($lang, $id) {
    global $wp_query, $wp_the_query, $post;
    PLL()->curlang = PLL()->model->get_language($lang);
    $args = get_post_type($id) === 'page' ? ['page_id' => $id] : ['post_type' => 'cml_product', 'p' => $id];
    $wp_query = $wp_the_query = new WP_Query($args + ['lang' => $lang]);
    $post = get_post($id); setup_postdata($post);
};
$urls = static function ($html) {
    $links = [];
    $tags = new WP_HTML_Tag_Processor($html);
    while ($tags->next_tag('A')) {
        if ($tags->get_attribute('data-cml-seo-rfq') !== null) $links[] = $tags->get_attribute('href');
    }
    return $links;
};
$rest = static function ($from, $lang) {
    $contact = cml_seo_rfq_page_id($lang, 'contact');
    $request = new WP_REST_Request('POST', '/cml/v1/inquiries');
    $request->set_header('Content-Type', 'application/json');
    $request->set_body(wp_json_encode(['source' => wp_parse_url(get_permalink($contact), PHP_URL_PATH), 'cml_from' => $from, 'language' => $lang]));
    apply_filters('rest_request_before_callbacks', null, [], $request);
    return $request->get_json_params()['source'];
};
// Supply the older bilingual sensor and family omitted by the incremental-product fixture.
$translations = $terms = [];
foreach (['en','zh'] as $lang) {
    $slug = 'cnps-8d08-mud-conductivity-sensor' . ($lang === 'zh' ? '-zh' : '');
    $translations[$lang] = wp_insert_post(['post_type'=>'cml_product', 'post_status'=>'publish', 'post_name'=>$slug, 'post_title'=>'CNPS-8D08']);
    pll_set_post_language($translations[$lang], $lang);
    $term = wp_insert_term('Sensor ' . $lang, 'cml_family', ['slug'=>'mud-logging-sensors' . ($lang === 'zh' ? '-zh' : '')]);
    $terms[$lang] = $term['term_id'];
    pll_set_term_language($terms[$lang], $lang);
}
pll_save_post_translations($translations);
pll_save_term_translations($terms);
$products = 0;
foreach (['en','zh'] as $lang) {
    foreach (cml_catsync_rows($lang) as $p) {
        $context($lang, $p->ID);
        $html = do_blocks('<!-- wp:cml/product /-->');
        $links = $urls($html);
        $check(count($links) === 1 && str_contains($html, 'mailto:sales@chinamudlogging.com'), 'Equipment actions ' . $p->ID);
        parse_str(wp_parse_url($links[0], PHP_URL_QUERY), $query);
        $title = html_entity_decode($p->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $check($query['product'] === $title && $query['cml_from'] === (string)$p->ID, 'Model query ' . $title);
        $check(wp_parse_url($links[0], PHP_URL_FRAGMENT) === 'cml-quote-form', 'Native enquiry target');
        $check($rest((string)$p->ID, $lang) === wp_parse_url(get_permalink($p), PHP_URL_PATH), 'REST source ' . $title);
        $check(cml_seo_rfq_product_html($html) === $html, 'Product idempotence');
        $products++;
    }
    $app = cml_seo_rfq_page_id($lang, 'applications'); $contact = cml_seo_rfq_page_id($lang, 'contact');
    $context($lang, $app);
    $html = do_blocks('<!-- wp:cml/applications /-->');
    file_put_contents('/preview-results/rfq-application-' . $lang . '.html', $html);
    $links = $urls($html);
    $check(count($links) === 3 && cml_seo_rfq_application_html($html) === $html, 'Three application actions ' . $lang);
    $check(str_contains($html, 'sw-v-mud-logging-unit') && str_contains($html, 'qfa-1d-quantitative-fluorescence-detector') && str_contains($html, 'cnps-8d08-mud-conductivity-sensor') && str_contains($html, 'mud-logging-sensors'), 'Application model links ' . $lang);
    foreach ($links as $index => $url) {
        parse_str(wp_parse_url($url, PHP_URL_QUERY), $q);
        $check($q['product'] === cml_strings($lang)['app'.($index+1)] && (int)$q['cml_from'] === $app, 'Scenario query');
    }
    $contact_path = wp_parse_url(get_permalink($contact), PHP_URL_PATH);
    $check($rest((string)$app, $lang) === wp_parse_url(get_permalink($app), PHP_URL_PATH), 'Application source');
    $check($rest((string)cml_seo_rfq_page_id($lang === 'en' ? 'zh' : 'en', 'applications'), $lang) === $contact_path, 'Cross-language source');
    $check($rest((string)$contact, $lang) === $contact_path && $rest(['1'], $lang) === $contact_path, 'Invalid origin');
    $context($lang, $contact);
    $check(str_contains(do_blocks('<!-- wp:cml/inquiry /-->'), 'id="cml-quote-form"'), 'Contact form target');
}
$check($products === 32, 'Expected all 32 published models');
$link = $urls(cml_seo_rfq_link('en', 1, 'Test + & <42V / 中', 'Quote'))[0];
parse_str(wp_parse_url($link, PHP_URL_QUERY), $parsed);
$check($parsed['product'] === 'Test + & <42V / 中', 'UTF-8 and URL-reserved characters');
// Use the actual REST route and stored record. The fixture's mail adapter never contacts a mailbox.
cml_install_inquiries();
update_option('cml_mail_enabled', false);
$model_id = cml_catsync_find('zh', 'porosity-permeability-tester');
$model_title = get_post_field('post_title', $model_id, 'raw');
$request = new WP_REST_Request('POST', '/cml/v1/inquiries');
$request->set_header('Content-Type', 'application/json');
$request->set_body(wp_json_encode([
    'language' => 'zh', 'source' => wp_parse_url(get_permalink(cml_seo_rfq_page_id('zh', 'contact')), PHP_URL_PATH),
    'cml_from' => (string) $model_id, 'product' => $model_title, 'name' => 'Fixture',
    'email' => 'fixture@example.test', 'message' => 'Local integration test', 'consent' => true,
    'nonce' => wp_create_nonce('cml_inquiry'), 'request_id' => wp_generate_uuid4(),
]));
$response = rest_do_request($request);
$check($response->get_status() === 201, 'Local REST submission: ' . wp_json_encode($response->get_data()));
global $wpdb;
$saved = $wpdb->get_var($wpdb->prepare("SELECT payload FROM {$wpdb->prefix}cml_inquiries WHERE receipt=%s", $response->get_data()['receipt']));
$saved = json_decode($saved, true, 512, JSON_THROW_ON_ERROR);
$check($saved['product'] === $model_title && $saved['source'] === wp_parse_url(get_permalink($model_id), PHP_URL_PATH), 'Native database model and source');
echo "Passed 32 product routes, 6 application routes, native form fragments, source attribution and boundary cases.\n";
