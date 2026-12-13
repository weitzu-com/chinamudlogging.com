<?php
/**
 * Plugin Name: ChinaMudLogging Buyer Selection and Model Documents
 * Description: Configuration-specific RFQs and reviewed English product documents.
 * Requires PHP: 8.2
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function cml_dec_buyer_family(): string {
    if (is_admin() || !is_tax('cml_family') || !function_exists('cml_language') || cml_language() !== 'en' || is_paged()) return '';
    foreach (['q', 'family'] as $key) {
        if (isset($_GET[$key]) && $_GET[$key] !== '') return '';
    }
    if (isset($_GET['catalog_page']) && !in_array($_GET['catalog_page'], ['', '1'], true)) return '';
    $family = get_queried_object()->slug ?? '';
    return in_array($family, ['mud-logging-units', 'mud-logging-sensors'], true) ? $family : '';
}

function cml_dec_buyer_link(string $slug, string $text): string {
    return '<a href="' . esc_url(home_url('/product/' . $slug . '/')) . '">' . esc_html($text) . '</a>';
}

function cml_dec_buyer_quote(string $scope, string $text): string {
    return '<a href="' . esc_url(add_query_arg('product', rawurlencode($scope), cml_page_url('contact', 'en'))) . '">' . esc_html($text) . '</a>';
}

function cml_dec_buyer_catalogue(string $html): string {
    $family = cml_dec_buyer_family();
    if (!$family || str_contains($html, 'data-cml-buyer-dec')) return $html;
    if ($family === 'mud-logging-units') {
        $section = '<section data-cml-buyer-dec="units"><h3>What determines the price of an SW-V mud logging unit?</h3>' .
            '<p>The quotation depends on which SW-V configuration you need and what the supplier is to deliver.</p><ul><li>' .
            cml_dec_buyer_link('sw-v-mud-logging-unit', 'SW-V integrated mud logging unit') .
            ' — for a logging workspace with surface measurements and data acquisition. Specify the channel list, cabin utilities and data interfaces.</li><li>' .
            cml_dec_buyer_link('sw-v-gas-logging-unit', 'SW-V gas logging unit') .
            ' — for gas logging and hydrocarbon-indication monitoring. Specify the gas sample source, analysis outputs and interface to the existing system.</li></ul>' .
            '<p>For comparable prices, give the quantity, site conditions, destination and requested delivery date. Ask the offer to itemize equipment, spares, commissioning and acceptance documents.</p><p>' .
            cml_dec_buyer_quote('SW-V integrated mud logging unit - configuration quotation', 'Request an integrated-unit quotation') . ' · ' .
            cml_dec_buyer_quote('SW-V gas logging unit - configuration quotation', 'Request a gas-unit quotation') . '</p></section>';
        $before = '<div class="cml-buyer-scroll"';
    } else {
        $section = '<section class="cml-buyer" data-cml-buyer-dec="sensors"><h3>Match the sensor to the installed input</h3><ul><li>' .
            cml_dec_buyer_link('cl-md23-mud-density-sensor', 'CL-MD23 mud density, 4–20 mA output') .
            ' — check the density range, loop supply and input scaling against the model datasheet.</li><li>' .
            cml_dec_buyer_link('flow-out-sensor-paddle-for-mud-logging-unit', 'Paddle sensor for flow-out trend') .
            ' — identify the return-line mounting and the receiving signal channel.</li><li>' .
            cml_dec_buyer_link('pump-stroke-sensor-for-mud-logging', 'Pump-stroke sensor for pulse counting') .
            ' — identify the sensing target, available clearance and counter input.</li></ul><p>If the fitted model is unknown, provide the nameplate, connector markings and acquisition-card reference when you ' .
            cml_dec_buyer_quote('Mud logging sensor replacement - unknown model', 'request replacement identification') . '.</p></section>';
        $before = '<section id="cml-sensor-source"';
    }
    $offset = strpos($html, $before);
    return $offset === false ? $section . $html : substr_replace($html, $section, $offset, 0);
}
add_filter('render_block_cml/catalogue', 'cml_dec_buyer_catalogue', 300);

add_filter('wpseo_metadesc', function ($original) {
    return match (cml_dec_buyer_family()) {
        'mud-logging-units' => 'Compare SW-V integrated and gas logging units. Define measurement channels, utilities, gas analysis and delivery scope for an itemized mud logging unit quotation.',
        'mud-logging-sensors' => 'Choose a mud logging sensor by measurement, output and installed acquisition input. Review density, flow-out and pump-stroke options or identify an unknown replacement.',
        default => $original,
    };
}, 300);

function cml_dec_buyer_title($title, $post_id) {
    if (!is_string($title) || !str_contains($title, '转/分') || is_admin() || !function_exists('cml_language') || cml_language() !== 'en') return $title;
    $product = get_post($post_id);
    if (!$product || $product->post_type !== 'cml_product' || $product->post_name !== '0-300-rotary-table-speed-sensor') return $title;
    return str_replace('0-300转/分', '0–300 rpm', $title);
}
add_filter('the_title', 'cml_dec_buyer_title', 300, 2);

function cml_dec_buyer_product_details(string $html): string {
    if (is_admin() || !is_singular('cml_product') || !function_exists('cml_language') || cml_language() !== 'en' || str_contains($html, 'data-cml-buyer-dec')) return $html;
    $slug = get_queried_object()->post_name ?? '';
    if ($slug === 'pump-stroke-sensor-for-mud-logging') {
        // Only replace the placeholder cells of the original review. Preserve any later model-specific data.
        $requirements = [
            'Supplied model' => 'Provide the manufacturer, part number or a readable nameplate photo to identify the fitted version.',
            'Measurement or component function' => 'Proximity sensing for mud-pump stroke counting. Identify the moving target and counting point.',
            'Connections and installation' => 'Provide the mounting thread or bracket, target clearance, cable markings, supply and counter input. Ask for the matching wiring diagram.',
        ];
        foreach ($requirements as $label => $requirement) {
            $prefix = '<th scope="row">' . $label . '</th><td>';
            $html = str_replace($prefix . '<span class="cml-detail-pending">Confirmed at quotation</span>', $prefix . esc_html($requirement), $html);
        }
        return $html;
    }
    if ($slug !== 'shale-density-meter-for-mud-logging-unit') return $html;
    $docs = [
        '/cml/71ff09133eb6fc1e/sk-2n01g-shale-density-meter-technical-datasheet.pdf' => 'SK-2N01G technical datasheet (English PDF)',
        '/cml/cb0dd0ce5b5ab6d8/sk-2n01g-shale-density-meter-operating-sop.pdf' => 'SK-2N01G operating procedure (English PDF)',
        '/cml/70c9dd1eacd1ef95/sk-2n01g-shale-density-meter-technical-datasheet-zh.pdf' => 'SK-2N01G technical datasheet (Chinese PDF)',
        '/cml/7528102ed47fe6e2/sk-2n01g-shale-density-meter-operating-sop-zh.pdf' => 'SK-2N01G operating procedure (Chinese PDF)',
        '/2026/11/sk-2n01g-shale-density-meter-technical-datasheet.pdf' => 'SK-2N01G technical datasheet (alternate download)',
        '/2026/11/sk-2n01g-shale-density-meter-manual-zh.pdf' => 'Shale density meter introduction (Chinese PDF)',
    ];
    $editions = [
        '/cml/71ff09133eb6fc1e/sk-2n01g-shale-density-meter-technical-datasheet.pdf' => ['c480d2ab9fe4b946', 'sk2-datasheet'],
        '/cml/cb0dd0ce5b5ab6d8/sk-2n01g-shale-density-meter-operating-sop.pdf' => ['5ae0ed4f9dbb6738', 'sk2-sop'],
    ];
    $uploads = wp_get_upload_dir();
    $matched = false;
    $html = preg_replace_callback('~(<a\b[^>]*\shref="([^"]+)"[^>]*>)Product document [0-9]+(</a>)~i', function ($m) use ($docs, $editions, $uploads, &$matched) {
        $path = (string) wp_parse_url($m[2], PHP_URL_PATH);
        foreach ($docs as $suffix => $label) {
            if ($path !== '/wp-content/uploads' . $suffix) continue;
            $matched = true;
            $open = $m[1];
            if (isset($editions[$suffix])) {
                [$hash, $anchor] = $editions[$suffix];
                $file = '/cml/' . $hash . '/' . basename($suffix);
                if (!$uploads['error'] && is_file($uploads['basedir'] . $file)) {
                    $open = str_replace($m[2], esc_url($uploads['baseurl'] . $file), $open);
                }
                $open = substr_replace($open, ' id="' . $anchor . '"', 2, 0);
            }
            return $open . esc_html($label) . $m[3];
        }
        return $m[0];
    }, $html);
    if (!$matched) return $html;
    $intro = '<p data-cml-buyer-dec="documents">Use the datasheet to check sample mass, density range and resolution. The operating procedure covers sample preparation and readings. ' .
        cml_dec_buyer_quote('SK-2N01G shale density meter - quotation and supplied documents', 'Request an SK-2N01G quotation and the documents for your unit') . '.</p>';
    return str_contains($html, '<h3>Documents</h3>') ? str_replace('<h3>Documents</h3>', '<h3>SK-2N01G documents</h3>' . $intro, $html) : $html . $intro;
}
add_filter('render_block_core/post-content', 'cml_dec_buyer_product_details', 9999);
