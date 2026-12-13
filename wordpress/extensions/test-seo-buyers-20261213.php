<?php
/** Run only in a disposable WordPress Playground after activating cml-core. */
if (!defined('CML_DEC_BUYER_FIXTURE') || CML_DEC_BUYER_FIXTURE !== true) exit;
require_once '/wordpress/wp-load.php';
require_once __DIR__ . '/cml-seo-buyers-20261213.php';
$checks = 0;
$expect = function ($ok, $description) use (&$checks) {
    if (!$ok) throw new RuntimeException($description);
    ++$checks;
};
$visit = function ($args) {
    $_GET = [];
    $GLOBALS['wp_query'] = new WP_Query($args);
    $GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
};
$create = function ($slug, $type = 'cml_product') {
    return wp_insert_post(['post_type' => $type, 'post_name' => $slug, 'post_title' => $slug, 'post_status' => 'publish']);
};
$contact = $create('contact-us', 'page');
update_option('cml_pages', ['en' => ['contact' => $contact]]);
$rotary = $create('0-300-rotary-table-speed-sensor');
$pump = $create('pump-stroke-sensor-for-mud-logging');
$shale = $create('shale-density-meter-for-mud-logging-unit');
foreach (['mud-logging-units','mud-logging-sensors','mud-logging-units-es'] as $slug) {
    $term = wp_insert_term($slug, 'cml_family', ['slug'=>$slug]);
    wp_set_object_terms($rotary, [(int) $term['term_id']], 'cml_family', true);
}
$visit(['cml_family'=>'mud-logging-units']);
$existing = '<h2>Compare configurations</h2><div class="cml-buyer-scroll">original comparison</div>';
$units = apply_filters('render_block_cml/catalogue', $existing);
$expect(str_contains($units, 'sw-v-mud-logging-unit/') && str_contains($units, 'sw-v-gas-logging-unit/'), 'Separate SW-V records');
$expect(strpos($units, 'data-cml-buyer-dec') < strpos($units, 'original comparison'), 'SW-V comparison near purchase routes');
preg_match_all('~href="([^"]+)"~', $units, $m);
$scopes = [];
foreach ($m[1] as $url) {
    parse_str(wp_parse_url(html_entity_decode($url), PHP_URL_QUERY) ?? '', $query);
    if (isset($query['product'])) $scopes[] = $query['product'];
}
$expect($scopes === ['SW-V integrated mud logging unit - configuration quotation','SW-V gas logging unit - configuration quotation'], 'One-step RFQ decode preserves type');
$expect(apply_filters('render_block_cml/catalogue', $units) === $units, 'No duplicate guidance');
$expect(str_contains(apply_filters('wpseo_metadesc','old'), 'SW-V'), 'Scoped description');
foreach ([['q'=>'pump'], ['family'=>'sensors'], ['catalog_page'=>'2'], ['catalog_page'=>['1']]] as $_GET) {
    $expect(apply_filters('render_block_cml/catalogue', $existing) === $existing, 'Filtered listing preserved');
}
$visit(['cml_family'=>'mud-logging-sensors']);
$sensors = apply_filters('render_block_cml/catalogue', '<section id="cml-sensor-source">catalogue</section>');
$expect(str_contains($sensors, 'CL-MD23') && str_contains($sensors, 'catalogue') && str_contains($sensors,'counter input'), 'Measured-variable guide');
$expect(apply_filters('the_title', '0-300转/分 Rotary Table Speed Sensor', $rotary) === '0–300 rpm Rotary Table Speed Sensor', 'English unit');
$expect(apply_filters('the_title', '0-300转/分', $pump) === '0-300转/分', 'No global title change');
$visit(['cml_family'=>'mud-logging-units-es']);
$expect(apply_filters('render_block_cml/catalogue', $existing) === $existing, 'Non-target archive unchanged');
$visit(['post_type'=>'cml_product','p'=>$pump]);
$rows = '<table>';
foreach (['Supplied model','Measurement or component function','Connections and installation'] as $label)
    $rows .= '<tr><th scope="row">' . $label . '</th><td><span class="cml-detail-pending">Confirmed at quotation</span></td></tr>';
$rows .= '<tr><th scope="row">Future row</th><td>Supplied value</td></tr></table>';
$updated = apply_filters('render_block_core/post-content', $rows);
$expect(str_contains($updated,'counter input') && str_contains($updated,'Supplied value') && !str_contains($updated,'Confirmed at quotation'), 'Improve reviewed placeholder values only');
$future = '<th scope="row">Supplied model</th><td>Actual future model</td>';
$expect(cml_dec_buyer_product_details($future) === $future, 'Future evidence preserved');
$visit(['post_type'=>'cml_product','p'=>$shale]);
$old = 'https://example.org/wp-content/uploads/cml/71ff09133eb6fc1e/sk-2n01g-shale-density-meter-technical-datasheet.pdf';
$source = '<h3>Documents</h3><ul><li><a href="' . $old . '">Product document 1</a></li><li><a href="/other">Product document 2</a></li></ul>';
$docs = apply_filters('render_block_core/post-content', $source);
$expect(str_contains($docs, $old) && str_contains($docs, 'id="sk2-datasheet"') && str_contains($docs, 'technical datasheet (English PDF)') && str_contains($docs,'request') === false && str_contains($docs,'Request an SK-2N01G quotation'), 'Document labels, accessible return target, quote and existing URL fallback');
$expect(str_contains($docs, '<a href="/other">Product document 2</a>'), 'Unknown document preserved');
$uploads = wp_get_upload_dir();
$file = $uploads['basedir'] . '/cml/c480d2ab9fe4b946/' . basename($old);
wp_mkdir_p(dirname($file)); file_put_contents($file, 'isolated fixture');
$expect(str_contains(cml_dec_buyer_product_details($source), $uploads['baseurl'] . '/cml/c480d2ab9fe4b946/'), 'New file enabled only when installed');
$expect(cml_dec_buyer_product_details($docs) === $docs, 'No duplicate document CTA');
$visit(['post_type'=>'cml_product','p'=>$rotary]);
$expect(cml_dec_buyer_product_details($source) === $source, 'Unrelated page untouched');
file_put_contents('/results/pass.json', wp_json_encode(['passed'=>true, 'assertions'=>$checks]));
