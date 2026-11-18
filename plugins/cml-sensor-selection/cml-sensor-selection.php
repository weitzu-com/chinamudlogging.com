<?php
/**
 * Plugin Name: ChinaMudLogging Sensor Selection
 * Description: Selection, compatibility and documentation guidance for priority English sensors.
 * Version: 1.8.0
 * Requires PHP: 8.2
 */
defined('ABSPATH') || exit;
const CML_SENSOR_IDENTITY_REVISION = '2026-11-05T04:49:53+00:00';
const CML_UV_SELECTION_REVISION = '2026-11-05T05:46:00+00:00';
function cml_sensor_identity_records(): array {
    return [
        'cl-md23-mud-density-sensor' => [
            'heading' => 'CL-MD23: identify the differential-pressure density configuration',
            'description' => 'CL-MD23 mud density sensor: review the pressure-diaphragm measurement arrangement, installed current loop and order-matched documents before replacement.',
            'intro' => 'Use this page when the nameplate or proposed order identifies CL-MD23. CL-MD23 uses two vertically separated pressure diaphragms to measure drilling-fluid density; it is not a shale sample density instrument.',
            'checks' => ['Identify the complete sensor and transmitter version, diaphragm arrangement and installation drawing before comparing replacements.', 'Match the receiving current loop and any required barrier/interface to the exact offered configuration. A generic density name does not establish electrical or mechanical equivalence.', 'Certificate, marking and supplied-unit documents are confirmed for the ordered configuration and supplied with the equipment.'],
            'links' => ['mud-density-sensor' => 'Unidentified mud density sensor: define the requirement first', 'wireless-mud-density-sensor-for-mud-logging-unit' => 'Wireless density record: check the transmitter and receiver boundary'],
        ],
        'cl-dd11-mud-conductivity-sensor' => [
            'heading' => 'CL-DD11: identify the inductive probe and transmitter',
            'description' => 'CL-DD11 mud conductivity sensor: identify the inductive probe, transmitter, temperature-compensation basis and receiving input. Request matched wiring documents.',
            'intro' => 'Use this model-labelled record when the installation or offer calls for CL-DD11. CL-DD11 is an inductive immersion probe with transmitter and temperature compensation.',
            'checks' => ['Provide the probe and transmitter nameplates, existing connection details and required conductivity units.', 'Confirm the compensation reference, acquisition scaling and receiving interface for the exact proposed version.', 'For an unknown-model replacement, start from the general conductivity sensor page below; wiring and approval documents are issued for the exact model ordered.'],
            'links' => ['mud-conductivity-sensor-for-mud-logging-unit' => 'Mud conductivity sensor: general requirement and specification', 'wireless-conductivity-sensor-for-mud-logging-unit' => 'Wireless mud conductivity sensor: confirm the output type'],
        ],
        'oil-fluoroscope-uv-lamp-box' => [
            'heading' => 'Identify the UV lamp box model before requesting a replacement',
            'description' => 'No model code is confirmed for this UV lamp box entry. Identify an existing unit and compare the named YG1501 and CNPS-OL1501 records before requesting a quotation.',
            'intro' => 'Use this page to identify the UV lamp box needed for your sample-observation workflow. Compare the named models below against your existing unit or new requirement; the exact model and configuration are confirmed in the quotation.',
            'checks' => ['For an existing box, provide the nameplate, lamp/module designation, supply and connection details, sample-space dimensions and the documents you have.', 'For a new requirement, describe the sample-observation workflow, sample holders and required operating documentation. A product photograph does not establish optical, electrical or enclosure compatibility.', 'The models below are different products. The quotation names one exact configuration with its operating documents.', 'Visual fluorescence observation is separate from a validated quantitative oil-content method. Specify any analytical requirement and its evidence separately.'],
            'links' => ['oil-fluoroscope-uv-box' => 'YG1501 UV box', 'mud-logging-oil-fluoroscope-uv-lamp-box' => 'CNPS-OL1501 fluorescence UV lamp box'],
        ],
    ];
}
function cml_sensor_identity(array $context): string {
    $record = cml_sensor_identity_records()[$context['slug']] ?? [];
    if (($context['scope'] ?? '') !== 'product' || !$record) return '';
    $html = '<section class="cml-sensor-guide" id="cml-record-identity" aria-labelledby="cml-record-heading"><p class="eyebrow">Model identification &amp; quotation scope</p><h2 id="cml-record-heading">' . esc_html($record['heading']) . '</h2><p>' . esc_html($record['intro']) . '</p><ul>';
    foreach ($record['checks'] as $check) $html .= '<li>' . esc_html($check) . '</li>';
    $html .= '</ul><nav aria-label="Compare catalogue roles">';
    foreach ($record['links'] as $slug => $label) $html .= cml_sensor_link($slug, $label);
    return $html . '</nav>' . ($context['slug'] === 'oil-fluoroscope-uv-lamp-box' ? cml_uv_selection_comparison() : '') . '</section>';
}
function cml_uv_selection_comparison(): string {
    return '<h3>Which UV lamp box record fits your purchase?</h3><p>This is a model-identification and buying guide for an unknown UV box, rather than a third confirmed model. Use the nameplate and intended sample-observation task to choose the next record.</p><div class="cml-sensor-table" role="region" aria-label="UV lamp box procurement comparison" tabindex="0"><table><caption>Catalogue identity and evidence to request</caption><thead><tr><th scope="col">Starting point</th><th scope="col">What the catalogue establishes</th><th scope="col">Next procurement step</th></tr></thead><tbody><tr><th scope="row">Model unknown — this guide</th><td>Use this guide to identify the model before quotation.</td><td>Send the nameplate, lamp/module label, supply and connection details, sample-holder dimensions and your observation task. Keep unknown details marked as unknown.</td></tr><tr><th scope="row">' . cml_sensor_link('oil-fluoroscope-uv-box', 'Nameplate or offer says YG1501') . '</th><td>The YG1501 record contains a model-labelled specification table and visual-fluorescence application text.</td><td>Ask for the current YG1501 datasheet, dimensional drawing, operating instructions and quoted configuration; compare them with the installed unit.</td></tr><tr><th scope="row">' . cml_sensor_link('mud-logging-oil-fluoroscope-uv-lamp-box', 'Nameplate or offer says CNPS-OL1501') . '</th><td>The CNPS-OL1501 record contains a model-labelled technical specification and legacy visual-interpretation and sample-treatment text.</td><td>Ask for the current CNPS-OL1501 configuration and operating documents. Confirm the intended sample workflow before an order.</td></tr></tbody></table></div><h3>New installation or replacement?</h3><ul><li><strong>Replacement:</strong> match the complete model, lamp/module, enclosure and sample space against the current unit. Similar catalogue values do not establish interchangeability between YG1501 and CNPS-OL1501.</li><li><strong>New installation:</strong> describe cuttings/core observation, sample holders, work area and required documentation, then ask the quotation to name one exact configuration. The generic entry does not select a lamp or power supply for you.</li><li><strong>Analytical requirement:</strong> if you need a quantitative oil-content result, provide the required method and acceptance criteria separately. These visual-fluorescence records do not establish validated quantitative performance.</li></ul><p>Model-matched operating and UV-protection instructions are supplied with the equipment.</p>';
}
function cml_sensor_identity_revision(string $slug): string {
    return $slug === 'oil-fluoroscope-uv-lamp-box' ? CML_UV_SELECTION_REVISION : CML_SENSOR_IDENTITY_REVISION;
}
function cml_sensor_identity_modified($original, string $revision = CML_SENSOR_IDENTITY_REVISION): string {
    return is_string($original) && strtotime($original) >= strtotime($revision) ? $original : $revision;
}
add_filter('wpseo_schema_webpage', function ($data) {
    $c = cml_sensor_context();
    if (($c['scope'] ?? '') === 'product' && isset(cml_sensor_identity_records()[$c['slug']])) $data['dateModified'] = cml_sensor_identity_modified($data['dateModified'] ?? '', cml_sensor_identity_revision($c['slug']));
    return $data;
}, 35);
add_filter('wpseo_sitemap_entry', function ($entry, $type, $post) {
    if (is_array($entry) && !empty($entry['loc']) && $type === 'post' && $post instanceof WP_Post && $post->post_type === 'cml_product' && $post->post_status === 'publish' && (!function_exists('pll_get_post_language') || pll_get_post_language($post->ID, 'slug') === 'en') && isset(cml_sensor_identity_records()[$post->post_name])) $entry['mod'] = cml_sensor_identity_modified($entry['mod'] ?? '', cml_sensor_identity_revision($post->post_name));
    return $entry;
}, 40, 3);
add_filter('wpseo_sitemap_index_links', function ($links) {
    foreach ($links as &$link) if (wp_parse_url($link['loc'] ?? '', PHP_URL_PATH) === '/cml_product-sitemap.xml') $link['lastmod'] = cml_sensor_identity_modified($link['lastmod'] ?? '', CML_UV_SELECTION_REVISION);
    unset($link);
    return $links;
}, 40);
function cml_sensor_records(): array {
    return [
        'mud-temperature-sensor' => ['temperature', 'Mud Temperature Sensor: Selection & Interface Review', 'Mud temperature sensor', 'Drilling-fluid temperature measurement. Range, sensing element and output are confirmed for the proposed version.'],
        'drilling-fluid-temperature-sensor' => ['temperature', 'Drilling Fluid Temperature Sensor: Probe & Interface Selection', 'Drilling fluid temperature sensor', 'The record describes an immersion probe and protective cage. Measurement range, output, insertion length and connection are configuration items to confirm, not fixed specifications established by this page.'],
        'flow-out-sensor-paddle-for-mud-logging-unit' => ['flow', 'Paddle Flow-Out Sensor for Mud Logging: Relative Flow', 'Paddle flow-out sensor for mud logging', 'This paddle sensor indicates 0 ~ 100% relative flow-out change; it is not an absolute L/min or volume meter. Electrical values are confirmed for the ordered version.'],
        'mud-flow-out-sensor-paddle-type' => ['flow', 'Mud Flow-Out Sensor, Paddle Type: Replacement & Interface Review', 'Paddle-type mud flow-out sensor', 'Paddle-type flow-out indication. Flow range, transfer curve and electrical interface are confirmed for the model ordered.'],
        'pump-stroke-sensor-for-mud-logging' => ['pump', 'Pump Stroke Sensor for Mud Logging: Selection & Compatibility', 'Pump stroke sensor for mud logging', 'Proximity sensor for pump stroke counting. The model-matched wiring diagram and electrical limits are supplied for the exact version ordered.'],
        'mud-logging-pump-stroke-sensor' => ['pump', 'Mud Logging Pump Stroke Sensor: Electrical & Mounting Review', 'Mud logging pump stroke sensor', 'A two-wire proximity sensor; electrical limits are listed below. Tell us your receiving input circuit so we can confirm compatibility with your acquisition system.'],
        'mud-density-sensor' => ['density', 'Mud Density Sensor: Selection & Interface Compatibility', 'Mud density sensor', 'Model, measurement method, installation and acquisition input are confirmed for the offered configuration before replacement.'],
        'wireless-mud-density-sensor-for-mud-logging-unit' => ['density', 'Wireless Mud Density Sensor: Transmitter & Receiver Selection', 'Wireless mud density sensor', 'Local electrical values are listed below. Receiver output and compatibility with your acquisition input are confirmed for the complete wireless system.'],
        'cl-md23-mud-density-sensor' => ['density', 'CL-MD23 Mud Density Sensor: Differential-Pressure Selection', 'CL-MD23 mud density sensor', 'Electrical values are listed below. Specifications, certification and documents are confirmed for the ordered configuration and supplied with the equipment.'],
        'mud-conductivity-sensor-for-mud-logging-unit' => ['conductivity', 'Mud Conductivity Sensor: Selection & Acquisition Interface', 'Mud conductivity sensor', 'The values below apply to this model. Probe, compensation arrangement, output and receiving input are confirmed for the offered version.'],
        'wireless-conductivity-sensor-for-mud-logging-unit' => ['conductivity', 'Wireless Mud Conductivity Sensor: Interface Review', 'Wireless mud conductivity sensor', 'Voltage and current output versions are available; the output type is confirmed together with the sensor, transmitter and receiver configuration.'],
        'cl-dd11-mud-conductivity-sensor' => ['conductivity', 'CL-DD11 Mud Conductivity Sensor: Inductive Probe Selection', 'CL-DD11 mud conductivity sensor', 'Inductive measurement with temperature compensation. Probe, reference conditions, wiring and acquisition scaling are confirmed with model-matched documents.'],
        'pit-level-sensor-used-for-mud-logging' => ['level_ultrasonic', 'Ultrasonic Pit Level Sensor: Selection & Interface Review', 'Ultrasonic pit level sensor', 'Ultrasonic fluid-level measurement. Installation geometry, usable measuring span and output are confirmed for the exact version; tank volume needs tank geometry in addition to the level signal.'],
        'cnps-ml11-fluid-level-sensor' => ['level_ultrasonic', 'CNPS-ML11 Fluid Level Sensor: Installation & Compatibility', 'CNPS-ML11 fluid level sensor', 'Parameters and the calibration menu are listed below. They apply to this transmitter only; we confirm their use for your installation.'],
        'sitrans-probe-lu240-ultrasonic-pit-level-transmitter' => ['level_ultrasonic', 'SITRANS Probe LU240: Pit Level Selection & Technical Manual', 'SITRANS Probe LU240 pit level transmitter', 'Range and interface options depend on the ordered LU240 configuration. The linked Siemens family manual is a reference to check against the actual order code and firmware, not proof of the supplied configuration or approval.'],
        'rada-32-ddlja5-80ghz-radar-level-transmitter' => ['level_radar', 'RADA-32-DDLJA5 Radar Level Transmitter: Configuration Review', 'RADA-32-DDLJA5 radar level transmitter', 'Family options are listed below. The complete order code, process connection, materials and protocol are confirmed for the offered unit.'],
        'cnps-dnj-electric-torque-sensor' => ['torque', 'CNPS-DNJ Electric Torque Sensor: Current & Interface Review', 'CNPS-DNJ electric torque sensor', 'CNPS-DNJ and HU-404 versions are described below with different supply, output and bandwidth. The exact version is confirmed in the quotation.'],
        'cnps-dw-a11-depth-encoder' => ['depth', 'CNPS-DW-A11 Depth Encoder: Pulse Interface & Depth Scaling', 'CNPS-DW-A11 depth encoder', 'Two pulse channels follow drawworks shaft motion. Power and response limits are confirmed in the model-matched datasheet and drawing.'],
        'cnps-mhp-pressure-sensor-15000psi' => ['pressure', 'CNPS-MHP Pressure Sensor: Range & Interface Review', 'CNPS-MHP pressure sensor', 'Several pressure ranges are listed for this family. State the required range; the ordered range and complete pressure connection are confirmed in the quotation.'],
        'electric-torque-sensor' => ['torque', 'Electric Torque Sensor: Current Signal & Calibration Review', 'Electric torque sensor', 'Electrical current sensing for torque monitoring. Torque conversion, wiring diagram and configuration are confirmed for the model ordered.'],
        'mud-logging-sensor-named-casing-pressure-sensor' => ['pressure', 'Casing Pressure Sensor: Range, Connection & Interface Selection', 'Casing pressure sensor', 'Pressure transmitter for casing pressure. Transmitter model, connection and ordered range are confirmed in the quotation.'],
        'mud-logging-sensor-named-standpipe-pressure-sensor' => ['pressure', 'Standpipe Pressure Sensor: Selection & Interface Compatibility', 'Standpipe pressure sensor', 'Pressure transmitter for standpipe pressure. Model, pressure connection and interface are confirmed in the quotation.'],
        'mud-logging-sensor-of-electric-torque-sensor' => ['torque', 'Mud Logging Electric Torque Sensor: Current-to-Torque Review', 'Mud logging electric torque sensor', 'Hall-effect current sensing for rotary-table monitoring. The current range is converted to torque by the motor/drive relationship, which is confirmed with the calibration basis.'],
        'wireless-casing-pressure-sensor-for-mud-logging-unit' => ['pressure', 'Wireless Casing Pressure Sensor: Selection & Receiver Interface', 'Wireless casing pressure sensor', 'The listed local supply and voltage output do not establish the wireless receiver interface. Confirm this exact pressure range and complete connection assembly; do not substitute a standpipe record solely because it looks similar.'],
        'wireless-electric-torque-sensor-for-mud-logging-unit' => ['torque', 'Wireless Electric Torque Sensor: Current & Receiver Selection', 'Wireless electric torque sensor', 'Current sensing with local voltage output. The transmitter/receiver pair and motor-specific current-to-torque relationship are confirmed for your rig.'],
        'wireless-standpipe-pressure-sensor-for-mud-logging-unit' => ['pressure', 'Wireless Standpipe Pressure Sensor: Range & System Selection', 'Wireless standpipe pressure sensor', 'Local electrical values and pressure range are listed below. Transmitter, pressure connection and receiver output are confirmed for your logging system.'],
        'mud-logging-sensor-named-hookload-sensor' => ['hook', 'Hookload Sensor: Pressure-to-Load & Interface Review', 'Hookload sensor', 'Pressure transmitter for hookload indication. Hookload capacity depends on the hydraulic conversion and rig arrangement, which are confirmed with the calibration basis.'],
        'wireless-hook-load-sensor-for-mud-logging-unit' => ['hook', 'Wireless Hook Load Sensor: Scaling & Receiver Compatibility', 'Wireless hook load sensor', 'Measures hydraulic pressure for hookload indication. Accuracy, temperature limits and the sensor/receiver configuration are confirmed in the quotation.'],
        'wireless-hydrogen-sulfide-h2s-sensor-for-mud-logging-unit' => ['gas', 'Wireless H2S Sensor: Selection & Monitoring Interface', 'Wireless H2S sensor', 'Concentration range, response and temperature conditions are confirmed for the ordered model. Sensor response time is not the end-to-end wireless alarm time; alarm-system scope is agreed separately.'],
        'wireless-master-station' => ['wireless_master', 'Wireless Master Station: Node, Protocol & Interface Selection', 'Wireless master station', 'Node capacity, board signalling and antenna interface are confirmed in the model-matched manual supplied with the ordered configuration.'],
        'wireless-sensors-for-mud-logging-unit' => ['wireless_system', 'Wireless Mud Logging Sensors: System & WITS Compatibility', 'Wireless mud logging sensor system', 'Endurance, communication distance and installation time depend on site conditions. WITS integration is confirmed for your logging software.'],
        'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => ['power', 'Wireless Sensor Battery & Charger: Compatibility Selection', 'Wireless sensor battery and charger', 'Confirm the exact pack and designated charger. Charging values and procedure are supplied in the manufacturer documents for the pack ordered.'],
        'mud-logging-ex-proof-degasser' => ['degasser', 'Mud Logging Degasser: Gas Extraction & Configuration Review', 'Mud logging degasser', 'CL-DT motor variants and gas collection for logging. Electrical values and markings are specific to CL-DT; assembly certification is confirmed for the ordered configuration.'],
        'yc-03d-electric-mud-degasser' => ['degasser', 'YC-03D Electric Mud Degasser: Selection & Gas-Line Interface', 'YC-03D electric mud degasser', 'Gas extraction, drying and cleaning before downstream analysis. Configuration and documentation are confirmed for your degassing duty.'],
        'mud-logging-oil-fluoroscope-uv-lamp-box' => ['fluoroscope', 'Mud Logging Oil Fluoroscope: UV Box & Sample Selection', 'Mud logging oil fluoroscope UV lamp box', 'CNPS-OL1501 for visual fluorescence observation of samples. It is not a quantitative oil-content analyser. Model-matched operating and safety documents are supplied with the equipment.'],
        'oil-fluoroscope-uv-box' => ['fluoroscope', 'Oil Fluoroscope UV Box: YG1501 Selection & Documentation', 'Oil fluoroscope UV box', 'YG1501 UV box. It is not interchangeable with other UV boxes by default; optical, electrical, enclosure and sample-use configuration are confirmed together.'],
        'oil-fluoroscope-uv-lamp-box' => ['fluoroscope', 'Oil Fluoroscope UV Lamp Box: Identify Model & Compare Records', 'Oil fluoroscope UV lamp box', 'Identify the model first. Optical/electrical details and operating documents are confirmed for the exact model in the quotation.'],
        'mud-logging-explosion-proof-monitor' => ['display', 'Mud Logging Explosion-Proof Monitor: Configuration Review', 'Mud logging explosion-proof monitor', 'Power, screen-size and hazardous-area options are listed below. Display/enclosure configuration, interfaces, nameplate and certification are confirmed for the ordered unit.'],
        'industrial-computer-with-als-2-2-system' => ['computer', 'Industrial Computer with ALS 2.2: Configuration & Interfaces', 'Industrial computer with ALS 2.2 system', 'Rackmount chassis for ALS 2.2. Installed CPU, memory, storage, acquisition boards, operating system, drivers and ALS licence are itemised in the quotation.'],
        'drilling-monitoring' => ['monitoring_project', 'Drilling Monitoring Systems: Configuration & RFQ Scope', 'Drilling monitoring project', 'This overview does not identify a complete supplied system or channel list. Define the project, existing installation and included hardware/software before comparing offers; individual catalogue components do not establish a configured monitoring system.'],
        'formation-evaluation' => ['evaluation_project', 'Formation Evaluation Equipment: Workflow & Project Scope', 'Formation evaluation project', 'This overview does not establish a complete analytical workflow or quantitative interpretation capability. Define the required surface mud logging, gas/sample handling and evaluation functions, then confirm the included equipment and method evidence.'],
    ];
}
function cml_system_hub_records(): array {
    return [
        'drilling-monitoring' => ['monitoring_catalogue', 'Drilling Monitoring Equipment Catalogue & Integration', 'Drilling monitoring equipment catalogue', 'Browse the existing computers, displays and project overview below. This is a component-selection catalogue, not a declared complete system package. Use the project page to define included channels, software, interfaces and acceptance.'],
        'mud-logging-sensors' => ['sensor_catalogue', 'Mud Logging Sensors: Selection & Interface Compatibility', 'Mud logging sensor selection catalogue', 'Start with the measured variable and installed acquisition input. Compare range and units, power, signal, mounting and model-matched documentation before choosing a replacement; similar names or connector shapes do not establish interchangeability.'],
        'formation-evaluation' => ['evaluation_catalogue', 'Formation Evaluation Catalogue: Degassers & UV Boxes', 'Formation evaluation equipment catalogue', 'Browse the existing surface gas-extraction and sample-observation records below. Their presence in this family does not establish a complete analyser, quantitative interpretation method or downhole logging package.'],
    ];
}
function cml_sensor_context(): array {
    if (is_admin() || !function_exists('cml_language') || cml_language() !== 'en') return [];
    $object = get_queried_object();
    $scope = 'product';
    if (is_singular('cml_product')) {
        $slug = $object->post_name ?? '';
        $record = cml_sensor_records()[$slug] ?? [];
    } elseif (is_tax('cml_family') && !is_paged()) {
        foreach (['q', 'family'] as $key) if (isset($_GET[$key]) && (!is_scalar($_GET[$key]) || (string)$_GET[$key] !== '')) return [];
        if (isset($_GET['catalog_page']) && (!is_scalar($_GET['catalog_page']) || !in_array((string)$_GET['catalog_page'], ['', '1'], true))) return [];
        $slug = $object->slug ?? '';
        $record = cml_system_hub_records()[$slug] ?? [];
        $scope = 'hub';
    } else return [];
    return $record ? ['slug' => $slug, 'scope' => $scope, 'type' => $record[0], 'title' => $record[1], 'label' => $record[2], 'sourceNote' => $record[3]] : [];
}
function cml_sensor_url(string $slug): string { return home_url('/product/' . $slug . '/'); }
function cml_sensor_link(string $slug, string $label): string { return '<a href="' . esc_url(cml_sensor_url($slug)) . '">' . esc_html($label) . '</a>'; }
function cml_sensor_rfq(array $context, bool $documents = false): string {
    $request = $context['label'] . ($documents ? ' - request current datasheet, wiring and model-matched documentation' : ' - selection and interface compatibility review');
    if ($context['slug'] === 'oil-fluoroscope-uv-lamp-box') $request = 'UV lamp box - model unknown; ' . ($documents ? 'request model identification and current operating documents before quotation' : 'identify existing unit or define new sample-observation requirement; YG1501 / CNPS-OL1501 not yet selected');
    return '<a class="cml-button" href="' . esc_url(add_query_arg('product', $request, cml_page_url('contact', 'en'))) . '">' . ($documents ? 'Request technical documents' : (in_array($context['type'], ['wireless_master', 'wireless_system', 'power', 'degasser', 'fluoroscope', 'display', 'computer', 'monitoring_project', 'evaluation_project', 'monitoring_catalogue', 'evaluation_catalogue'], true) ? 'Check this configuration for my system' : 'Check this sensor for my system')) . ' →</a>';
}
foreach (['wpseo_title', 'pre_get_document_title'] as $hook) add_filter($hook, function ($title) { $c = cml_sensor_context(); return $c ? $c['title'] . ' | ChinaMudLogging.com' : $title; }, 95);
add_filter('wpseo_metadesc', function ($description) {
    $c = cml_sensor_context();
    $identity = $c ? (cml_sensor_identity_records()[$c['slug']] ?? []) : [];
    return $identity['description'] ?? ($c ? $c['label'] . ': review selection, installation and acquisition interfaces. Request a model-matched datasheet, wiring details and quotation.' : $description);
}, 95);
add_action('wp_enqueue_scripts', function () {
    if (!cml_sensor_context()) return;
    wp_register_style('cml-sensor-selection', false, [], '1.8.0'); wp_enqueue_style('cml-sensor-selection');
    wp_add_inline_style('cml-sensor-selection', '.cml-sensor-guide{margin-block:2rem;padding:clamp(1rem,3vw,2rem);background:#f4f8f8;border:1px solid #ccd6dc;border-radius:12px}.cml-sensor-guide h2{font-size:clamp(1.5rem,3vw,2.1rem)}.cml-sensor-guide nav{display:flex;gap:.7rem 1.2rem;flex-wrap:wrap}.cml-sensor-guide nav a{display:inline-flex;align-items:center;min-height:44px}.cml-sensor-table{overflow-x:auto;max-width:100%}.cml-sensor-table table{width:100%;min-width:520px;border-collapse:collapse}.cml-sensor-table td,.cml-sensor-table th{padding:.8rem;text-align:left;vertical-align:top;border:1px solid #ccd6dc}.cml-sensor-guide li{margin-block:.5rem}.cml-sensor-guide a{overflow-wrap:anywhere}.cml-sensor-source{scroll-margin-top:2rem}');
}, 30);
function cml_sensor_quick(array $c): string {
    $routes = '';
    if ($c['type'] === 'sensor_catalogue') {
        $routes = '<nav aria-label="Choose a sensor measurement">';
        foreach (['drilling-fluid-temperature-sensor' => 'Mud temperature', 'flow-out-sensor-paddle-for-mud-logging-unit' => 'Flow-out trend', 'pump-stroke-sensor-for-mud-logging' => 'Pump strokes', 'cl-md23-mud-density-sensor' => 'Mud density', 'cl-dd11-mud-conductivity-sensor' => 'Conductivity', 'sitrans-probe-lu240-ultrasonic-pit-level-transmitter' => 'Ultrasonic pit level', 'rada-32-ddlja5-80ghz-radar-level-transmitter' => 'Radar pit level', 'cnps-mhp-pressure-sensor-15000psi' => 'Pressure'] as $slug => $label) $routes .= cml_sensor_link($slug, $label);
        $routes .= '</nav>';
    }
    return '<section class="cml-sensor-guide" aria-labelledby="cml-sensor-heading"><p class="eyebrow">Selection &amp; system integration</p><h2 id="cml-sensor-heading">Before choosing this ' . esc_html(['temperature' => 'temperature sensor', 'flow' => 'flow-out sensor', 'pump' => 'pump stroke sensor', 'density' => 'mud density sensor', 'conductivity' => 'mud conductivity sensor', 'level_ultrasonic' => 'ultrasonic level sensor', 'level_radar' => 'radar level transmitter', 'pressure' => 'pressure sensor', 'torque' => 'electric torque sensor', 'depth' => 'depth encoder', 'hook' => 'hookload sensor', 'gas' => 'H2S sensor', 'wireless_master' => 'wireless master station', 'wireless_system' => 'wireless sensor system', 'power' => 'battery and charger', 'degasser' => 'mud logging degasser', 'fluoroscope' => 'oil fluoroscope', 'display' => 'display and enclosure', 'computer' => 'industrial computer configuration', 'monitoring_project' => 'drilling monitoring project', 'evaluation_project' => 'formation evaluation project', 'sensor_catalogue' => 'sensor configuration', 'monitoring_catalogue' => 'drilling monitoring component', 'evaluation_catalogue' => 'formation evaluation component'][$c['type']]) . '</h2><p>' . esc_html($c['sourceNote']) . '</p><nav aria-label="Sensor selection shortcuts"><a href="#cml-sensor-compatibility">Check compatibility</a><a href="#cml-sensor-documents">Technical documentation</a><a href="#cml-sensor-source">' . (($c['scope'] ?? 'product') === 'hub' ? 'Browse equipment' : 'Product specifications') . '</a></nav>' . $routes . '<div class="cml-actions">' . cml_sensor_rfq($c) . '</div></section>';
}
function cml_sensor_content(array $c): string {
    $rows = [
        'temperature' => [
            ['Measurement requirement', 'Requested temperature range and units, normal process conditions and required response. The page does not establish a sensing element or accuracy for an unspecified model.'],
            ['Probe and installation', 'Insertion length, mounting/process connection, wetted materials and clearance. Match the actual measurement point and existing fitting.'],
            ['Electrical interface', 'Exact sensing element or transmitter, supply requirements, output type, wire count, connector and pinout. A temperature sensor is not automatically compatible with every analogue input.'],
            ['Acquisition configuration', 'Input circuit, scaling, engineering units and any required calibration record. Identify what is included in the sensor versus the receiving system.'],
        ],
        'flow' => [
            ['Measurement objective', 'Relative flow-out trend or an absolute flow/volume requirement? State the intended units and validation basis. A relative paddle indication does not establish a calibrated absolute flow rate.'],
            ['Mechanical installation', 'Flow-line geometry, available mounting space, paddle dimensions, permitted travel and the installation drawing for the offered model.'],
            ['Electrical interface', 'Supply, output, input loading, cable/connector and wiring diagram. Use the values for the exact listed and offered version, not a similar-looking sensor.'],
            ['Acquisition and validation', 'Input scaling, reference/zero conditions and the required comparison or calibration procedure for the installation. Do not infer L/min from a percentage alone.'],
        ],
        'pump' => [
            ['Counting requirement', 'Mud-pump stroke counting or a different rotational/counting application? Identify the pump and target arrangement, the expected count and required indication.'],
            ['Mounting and target', 'Bracket/thread dimensions, target material/geometry, working clearance and installation conditions. Confirm limits from the offered model documentation.'],
            ['Electrical interface', 'Supply, wire count, switching/output behaviour, load requirements, connector and receiving input thresholds. Do not infer a pinout or switching circuit from a photograph.'],
            ['Acquisition configuration', 'Input frequency capability, count settings, pulses per stroke/cycle and required verification. If calculated pump rate or volume is needed, specify its calculation and calibration basis separately.'],
        ],
        'density' => [
            ['Measurement requirement', 'Specify fluid density, required units, operating conditions and acquisition scaling. Mud fluid density and shale sample density are different measurement requirements.'],
            ['Measurement and installation', 'Confirm the offered sensing method, mounting arrangement, wetted materials, immersion conditions and any differential-pressure diaphragm spacing. Request the model-specific installation drawing.'],
            ['Electrical interface', 'Confirm sensor/transmitter supply, output, wire count, connector and receiving input. A matching density range does not establish electrical interchangeability.'],
            ['Verification basis', 'Agree reference samples or comparison method, calibration conditions and acceptance criteria. Confirm how installation and process changes affect the reading.'],
        ],
        'conductivity' => [
            ['Measurement requirement', 'Specify conductivity units, required span, fluid conditions and receiving-system scaling. Conductivity and resistivity are distinct quantities; confirm any conversion basis and units.'],
            ['Probe and compensation', 'Confirm sensing method, immersion and mounting, coating/cleaning requirements, temperature measurement and compensation reference conditions.'],
            ['Electrical interface', 'Identify the exact sensor, transmitter, output, supply, wiring, connector and acquisition input. Confirm the output type before selecting a replacement.'],
            ['Verification basis', 'Request model-matched calibration/reference procedures, compensation configuration and order-specific acceptance criteria. Do not infer compatibility from probe appearance.'],
        ],
        'level_ultrasonic' => [
            ['Distance, level or volume', 'Define the required indication. Distance-to-level conversion needs a defined reference and span; tank volume also needs tank geometry or a validated strapping table.'],
            ['Acoustic installation', 'Review mounting height, blind zone, nozzle, beam path and obstructions using the exact model instructions. Provide foam, vapour, agitation and surface conditions for assessment.'],
            ['Electrical and data interface', 'Confirm order code, supply, output/protocol, loop/load requirements, connector and acquisition input. Protocol availability depends on the offered configuration.'],
            ['Commissioning and acceptance', 'Agree reference level, usable span, echo assessment and verification procedure. Use model-specific settings; another transmitter’s menu is not an applicable commissioning instruction.'],
        ],
        'level_radar' => [
            ['Distance, level or volume', 'Define the reference, usable span and desired indication. Tank volume needs geometry or a validated strapping table in addition to a level measurement.'],
            ['Radar installation', 'Confirm antenna/process connection, nozzle, obstructions and mounting geometry. Provide foam, vapour, agitation and surface conditions for model-specific assessment; do not assume immunity.'],
            ['Ordered interface', 'Confirm the complete order code, supply, output/protocol, loop/load and receiving input. Family protocol and material options do not establish the configuration of the named unit.'],
            ['Commissioning and acceptance', 'Request the matching manual and echo/verification procedure, operating limits and acceptance criteria. Confirm process materials and environmental suitability for the actual order.'],
        ],
        'pressure' => [
            ['Measurement and process', 'State standpipe or casing measurement point, pressure units/reference, normal and transient conditions, medium and required span. State the required range for quotation.'],
            ['Pressure connection and rating', 'Request the exact port/thread, seal, adapter and wetted-material drawing. Confirm measuring range, overload/burst limits and the ratings of the entire connected assembly separately; a measuring range is not an assembly pressure rating.'],
            ['Electrical and receiving input', 'Confirm supply, wire count, output, connector/pinout, loop/load requirements and acquisition scaling for the offered model. Similar names or connectors do not establish interchangeability.'],
            ['Documentation and acceptance', 'Agree pressure reference/calibration evidence, installation instructions and order-specific acceptance criteria. The matching service procedure is supplied with the equipment.'],
        ],
        'torque' => [
            ['What is measured', 'These electric torque sensors use motor current sensing. Specify whether you need a current trend, a system-derived torque indication or direct mechanical torque measurement.'],
            ['Drive and torque relationship', 'Identify motor, AC/DC drive, operating conditions, gearing and the acquisition system’s conversion/calibration basis. A current range alone does not establish a torque range or accuracy in mechanical units.'],
            ['Sensor and electrical interface', 'Confirm the exact current transducer, conductor/aperture arrangement, supply, output, polarity, connector, isolation requirements and receiving input. Resolve mixed model/variant descriptions before purchase.'],
            ['Verification and installation', 'Request model-matched wiring, installation and calibration documents. Confirm the offered transducer and complete motor/drive measurement chain against agreed reference conditions; catalogue wording is not a live-work procedure.'],
        ],
        'depth' => [
            ['Pulse and direction interface', 'Confirm channel A/B behaviour, logic levels, output circuit, pinout, supply, cable and receiving counter thresholds/frequency limits. Do not infer a particular line driver or count mode from a two-channel label.'],
            ['Mechanical compatibility', 'Request shaft/coupling, mounting/thread and dimensional drawings for the actual drawworks. Confirm rotation direction and phase sequence for the selected installation end.'],
            ['Scaling to displacement', 'Confirm pulses per revolution, decoding/count mode, mechanical transmission, drum geometry/rope arrangement and reference checks. None of these conversion factors is established by the product name alone.'],
            ['Depth calculation and acceptance', 'Separate shaft rotation, hook movement and calculated drilling depth. Agree reference/reset, rig state and software settings, then verify direction and displacement against known references. A pulse count alone does not establish absolute well depth.'],
        ],
        'hook' => [
            ['Measured signal and load requirement', 'Specify hydraulic pressure indication or required hookload units/span. Identify the dead-line anchor/converter, rope arrangement, reference and acquisition scaling; pressure range alone does not establish a load capacity.'],
            ['Hydraulic and mechanical fit', 'Request port, seal, coupling, adapter and wetted-material drawings. Confirm complete assembly ratings and converter compatibility.'],
            ['Electrical and receiving input', 'Confirm sensor supply, output, wire count, pinout, load and acquisition input. A local voltage output does not establish the wireless receiver output.'],
            ['Conversion and acceptance', 'Request the pressure-to-hookload relationship and rig-specific calibration procedure. Agree zero/reference conditions and comparison evidence; pressure-sensor accuracy is not complete hookload-system accuracy.'],
        ],
        'gas' => [
            ['Detection requirement', 'Specify the intended monitoring function, concentration units/span and conditions. Confirm sensing method, cross-sensitivities and environmental limits for the exact model.'],
            ['Sensor, transmitter and receiver', 'Confirm detector/transmitter model, local power/output, receiver interface, units/scaling, update timing, timestamp/data-age indication and behaviour on sensor or communication failure.'],
            ['Alarm and system boundary', 'For required alarm/protective functions, obtain the documented complete system design, approved configuration, outputs and verification criteria for competent site review. Do not infer alarm capability, safety integrity or end-to-end latency from a sensor table.'],
            ['Calibration and lifecycle', 'Request manufacturer calibration and functional-check instructions, compatible reference gas/accessories, cross-sensitivity information, replacement and maintenance records. Catalogue life expectancy is not a guaranteed service or calibration interval.'],
        ],
        'wireless_master' => [
            ['Paired nodes and firmware', 'Identify supported node models, addressing, firmware and radio protocol. Confirm node/channel capacity in the configuration-matched manual.'],
            ['Radio and antenna configuration', 'Confirm offered channel settings, antenna connector/cable arrangement and destination-specific radio documentation. A shared nominal frequency does not establish protocol interoperability or local authorization.'],
            ['Host electrical and data interface', 'Confirm board-level signalling versus the external serial interface, voltage levels, pinout, isolation, baud/framing and message definitions. Board RX/TX labels do not automatically specify the complete host interface.'],
            ['Data quality and acceptance', 'Agree node inventory, update rate, latency/data age, packet loss, reconnect, stale-data indication and power-recovery behaviour. Validate representative nodes with the intended logging software.'],
        ],
        'wireless_system' => [
            ['Measurement and node inventory', 'List measurements, node models, locations, units, ranges and update timing. Distinguish sensor specifications from complete end-to-end system performance.'],
            ['Receiver and host integration', 'Identify master station, firmware and host interface. Specify WITS variant, records/channel mapping, units, scaling, timestamps, data-quality flags and software configuration.'],
            ['Site communication and power', 'Provide site layout, obstructions, interference, antenna arrangements and duty cycle. Request site-specific coverage, latency and battery validation; catalogue distance or runtime is not a site guarantee.'],
            ['Commissioning and acceptance', 'Agree configuration documents, loss-of-link and low-power behaviour, reference checks and acceptance evidence. A nominal frequency or WITS label alone does not prove a system match.'],
        ],
        'power' => [
            ['Exact pack and node', 'Identify pack model, chemistry, ratings, dimensions, connector/polarity and supported transmitter versions. Matching nominal voltage alone does not establish interchangeability.'],
            ['Designated charger', 'Request manufacturer-approved charger/pack pairing, input requirements, charge profile and protection information. Do not derive a universal charging procedure from mixed catalogue values.'],
            ['Use and environment', 'Confirm charging, discharging and storage limits separately, together with approved installation/service location. Protection circuitry or a generic EX statement is not proof of an approved complete assembly.'],
            ['Documentation and acceptance', 'Request matched datasheets, connector drawing, handling/service instructions and chemistry-specific transport documents where applicable. This checklist is not a DIY charging or modification instruction.'],
        ],
        'degasser' => [
            ['Application and duty', 'Specify sample-gas extraction for mud logging or a different tubing/process degassing duty. Provide fluid conditions, installation point and the required outcome. The product name alone does not establish process capacity or extraction efficiency.'],
            ['Mechanical and gas-line interface', 'Confirm collection-chamber mounting, immersion/height adjustment, mud exclusion, gas outlet connection, drying/cleaning arrangement and downstream analyser requirements. Request the matching drawing and gas-path verification procedure.'],
            ['Power and control', 'Confirm the exact motor variant, supply voltage, phase/frequency, starter/protection, connector and control arrangement. Do not mix electrical or speed values from different degasser records.'],
            ['Documentation and acceptance', 'Request assembly/motor identification, wiring, installation and service manuals, gas-path checks and agreed acceptance evidence. A motor marking alone does not establish complete-assembly approval or downstream analysis performance.'],
        ],
        'fluoroscope' => [
            ['Observation or quantitative result', 'Specify visual cuttings/core fluorescence observation or a required quantitative analysis result. Colour/intensity descriptions are not a quantitative oil-concentration or oil-quality analysis.'],
            ['Optical and sample configuration', 'Confirm exact model, UV source/spectral specification, viewing arrangement, sample space, shielding and any required reference/observation procedure. Review mineral fluorescence, contamination and sample preparation as interpretation conditions.'],
            ['Power and installation', 'Confirm supply, frequency, connector, dimensions, enclosure and lamp/replacement requirements for the offered version. Similar names or catalogue values do not establish interchangeability.'],
            ['Operating documents and acceptance', 'Request manufacturer operating, UV protection, sample/material compatibility and maintenance instructions, plus order-specific inspection criteria. Legacy solvent/sample-treatment text is not a current operating procedure; no new treatment steps are prescribed here.'],
        ],
        'display' => [
            ['Display function and included scope', 'Specify display-only, touch/operator interface or complete computing-system requirements. Confirm screen size, resolution, brightness and included hardware/software; these options are not established by the catalogue name alone.'],
            ['Host and power interface', 'Identify video/data/touch interfaces, connector/pinout, host compatibility, exact AC or DC supply version and power requirements. Do not infer HDMI, VGA, network or touch capability from enclosure photographs.'],
            ['Enclosure and site configuration', 'Confirm mounting dimensions, materials, viewing arrangement, ambient conditions and cable-entry/gland assembly. Identify the required gas/dust installation conditions for order-specific technical review.'],
            ['Markings and documentation', 'Request the complete order code, nameplate, applicable certificate with schedule/conditions and matching enclosure/display/gland documents. Certification is issued for the exact ordered Zone/Division, gas/dust and size option.'],
        ],
        'computer' => [
            ['Chassis versus installed computer', 'Request the order-specific bill of materials: CPU, memory, storage, power supply, backplane/motherboard and installed cards. Chassis capacity does not establish delivered acquisition channels or computing performance.'],
            ['ALS software and lifecycle', 'Confirm the ALS version/build, licence and installation deliverables, supported operating system, drivers, recovery/backup arrangements and support responsibilities. The title alone does not prove a licensed ready-to-use installation.'],
            ['Acquisition and host interfaces', 'Identify each installed interface/card, electrical levels, protocol, connector/pinout and sensor/receiver requirements. A D-Sub opening does not establish a working serial port or compatibility with existing equipment.'],
            ['Integration and acceptance', 'Agree channel mapping, units/scaling, timestamps, data quality, representative input/replay tests and recovery checks. Request mechanical, power, environmental and configuration-matched documentation before accepting the offer.'],
        ],
        'monitoring_project' => [
            ['Project boundary', 'State new system, upgrade or replacement, rig application, existing equipment and required measurements. Ask the offer to identify included sensors, receivers, acquisition, computer/display, software and exclusions.'],
            ['Channel and interface schedule', 'List channels, units/ranges, supply, input/output circuit, protocol, connectors and mounting. Confirm the exact receiving hardware and software rather than assuming every component can be connected directly.'],
            ['Data and software integration', 'Agree software versions/licences, channel mapping, time reference, scaling, recording/export and missing/stale-data behaviour. If WITS integration is required, specify variant, records and host configuration.'],
            ['Commissioning and acceptance', 'Define reference/functional tests, documentation, configuration backup/recovery and responsibilities. If alarms, training or site services are required, specify their scope and acceptance evidence separately.'],
        ],
        'evaluation_project' => [
            ['Workflow and required result', 'Define surface mud logging, gas extraction/conditioning, sample observation or a separately specified analytical result. A family name does not establish downhole logging or quantitative reservoir-interpretation capability.'],
            ['Equipment and sample path', 'Identify collection/extraction equipment, gas-line conditioning, any downstream analyser, sample preparation and observation equipment. Confirm what is included and what must be supplied by others.'],
            ['Interfaces and records', 'Specify gas-line/mechanical connections, utilities, analyser/data interfaces, sample/reference identification and required output records. Extraction or visual fluorescence alone does not establish an analytical result.'],
            ['Method and acceptance evidence', 'Request matched manuals, reference/inspection procedures, method evidence where needed and operator/site responsibilities. Agree the workflow acceptance criteria before comparing complete-package offers.'],
        ],
        'sensor_catalogue' => [
            ['Measurement and units', 'Identify temperature, flow-out trend, pump strokes, fluid density, conductivity, pit level or pressure. Mud fluid density is different from shale sample density; a paddle trend is not a calibrated absolute mud flow meter.'],
            ['Acquisition interface', 'Match exact supply, output circuit or protocol, wire count, connector/pinout and receiving input. Resolve sensor versus transmitter or receiver specifications; a shared connector is not evidence of compatibility.'],
            ['Mechanical and process fit', 'Provide the existing nameplate and mounting/process connection, insertion or measurement path, wetted materials and operating environment. Confirm radar/ultrasonic geometry, hydraulic conversion and any required interface components separately.'],
            ['Replacement and acceptance', 'Ask for the offered model and version, current datasheet, installation/wiring drawings, calibration or reference procedure and applicable approval evidence. Mark unknown details; compare the same measurement and documented configuration before comparing prices.'],
        ],
        'monitoring_catalogue' => [
            ['Computer and acquisition host', 'Use the industrial-computer record to request installed hardware, ALS software/licence, drivers and acquisition interfaces. Treat chassis features separately from the delivered configuration.'],
            ['Display and enclosure', 'Use the monitor record to confirm video/data/power versions, mounting and order-specific enclosure documentation. Confirm whether host, application software or touch functions are included.'],
            ['Sensors and wireless links', 'Compare required measurements with the wired/wireless catalogues. Match supply, signal/protocol, receiver and input circuit; the current listing is not a complete channel schedule.'],
            ['A complete drilling monitoring project', 'Use the project overview to request an itemized scope, integration responsibilities, channel/data mapping and acceptance plan. The catalogue is the browsing route; the project RFQ defines the package.'],
        ],
        'evaluation_catalogue' => [
            ['Gas extraction and conditioning', 'Compare degasser records for the sampling duty, motor/utilities, mounting and gas path. Gas extraction is separate from any downstream analyser and its performance.'],
            ['Sample fluorescence observation', 'Compare UV-box records for the exact optical/electrical configuration, sample space, operating documentation and reference method. Do not treat visual colour as quantitative oil content.'],
            ['Additional analytical requirements', 'If an analyser, sample-preparation accessory or quantitative interpretation is required, list it explicitly and request a suitable configuration and method evidence. Presence in this family does not establish inclusion.'],
            ['A complete evaluation workflow', 'Use the project overview to define equipment, sample/gas interfaces, records, responsibilities and acceptance criteria. Preserve the difference between an individual instrument and an integrated workflow.'],
        ],
    ][$c['type']];
    if (str_starts_with($c['slug'], 'wireless-')) $rows[] = ['Wireless system boundary', 'Confirm paired transmitter and receiver, receiver output, power requirements, radio/region compatibility and acquisition wiring. A local sensor voltage is not automatically the receiver output.'];
    $documents = [
        'temperature' => ['Model-specific datasheet: sensing element, range, output and environmental limits.', 'Probe/mechanical drawing: insertion length, connection, materials and installation dimensions.', 'Wiring/connector drawing and the intended acquisition input requirements.'],
        'flow' => ['Model-specific datasheet stating relative/absolute measurement definition and electrical output.', 'Paddle and mounting drawing, installation requirements and transfer/validation information.', 'Wiring/connector drawing and receiving input/loading requirements.'],
        'pump' => ['Model-specific proximity-switch datasheet with electrical behaviour, loading and response limits.', 'Target and mounting drawing, connection dimensions and operating clearance.', 'Wiring/connector drawing and the counting/input configuration required by the existing system.'],
        'density' => ['Model-matched datasheet identifying the measurement method, units, span and electrical interface.', 'Installation drawing including mounting, immersion and any diaphragm arrangement.', 'Wiring, acquisition scaling and reference/calibration requirements.'],
        'conductivity' => ['Model-matched probe/transmitter datasheet with units, span and output.', 'Wiring/receiver drawing resolving the exact offered interface.', 'Temperature-compensation details, reference conditions and calibration/maintenance requirements.'],
        'level_ultrasonic' => ['Exact order code and applicable manual/firmware revision.', 'Mounting, blind-zone and measurement-path drawing; model-specific wiring and loop requirements.', 'Reference/span configuration and any tank geometry or volume-conversion documentation.'],
        'level_radar' => ['Complete order code and matching radar manual with offered protocol and materials.', 'Antenna/process connection, installation and wiring drawings.', 'Echo/reference verification and any tank geometry or volume-conversion documentation.'],
        'pressure' => ['Order-specific datasheet resolving range/reference, output and operating limits.', 'Pressure port, sealing and adapter drawings with component/assembly ratings and wetted materials.', 'Wiring/loop diagram, installation instructions and pressure calibration/inspection evidence.'],
        'torque' => ['Exact current-transducer model and datasheet resolving supply, output, bandwidth and isolation requirements.', 'Wiring, conductor/aperture and installation drawings for the offered configuration.', 'Motor/drive current-to-torque conversion, system scaling and reference/calibration acceptance basis.'],
        'depth' => ['Model-specific datasheet clarifying ambiguous unit entries, pulses per revolution and output circuit.', 'Mounting/coupling dimensions and matched A/B wiring/connector diagram.', 'Acquisition decoding, direction, reference/reset and displacement/depth scaling documentation.'],
        'hook' => ['Pressure-transmitter and hydraulic-converter datasheets with complete assembly drawings.', 'Wiring, receiver interface and acquisition scaling.', 'Rig-specific pressure-to-hookload conversion, calibration and acceptance evidence.'],
        'gas' => ['Exact detector/transmitter manual with range, response test conditions and cross-sensitivities.', 'Matched wiring/radio/receiver protocol documents, data-age and fault-state definitions.', 'Calibration/functional-check instructions, accessories, lifecycle records and any required complete alarm-system verification.'],
        'wireless_master' => ['Matched manual resolving capacity, supply and antenna-interface entries.', 'Supported node/firmware/protocol matrix and destination-specific radio/antenna documents.', 'Host wiring, electrical signalling, message mapping and loss-of-link acceptance procedure.'],
        'wireless_system' => ['Itemized node/master/host software configuration and supported-version matrix.', 'System drawing, WITS record mapping, wiring and commissioning instructions.', 'Site coverage, data-age, battery duty-cycle and fault/recovery verification requirements.'],
        'power' => ['Matched battery and designated charger datasheets with chemistry, protection and applicable limits.', 'Pack dimensions, connector/polarity and supported-node list.', 'Manufacturer charging, handling, service and applicable transport documents for the exact pack.'],
        'degasser' => ['Exact model/motor datasheet, assembly and gas-path drawings.', 'Matched supply/control wiring, installation and maintenance instructions.', 'Extraction/gas-line verification and agreed acceptance criteria; applicable assembly approval documents if required.'],
        'fluoroscope' => ['Model-specific optical/electrical datasheet, enclosure and sample-space dimensions.', 'Manufacturer operating, UV protection, material compatibility and lamp-service instructions.', 'Inspection/reference procedure and any separately validated analytical-method evidence required for the order.'],
        'display' => ['Exact order code, display/enclosure datasheets and mounting/cable-entry drawings.', 'Video/data/touch and power-version wiring with host compatibility requirements.', 'Nameplate, applicable certificate schedules/conditions and configuration-matched inspection documents.'],
        'computer' => ['Order-specific hardware bill of materials and installed-interface/backplane drawings.', 'ALS build/licence, operating-system and driver compatibility, installation/recovery documentation.', 'Channel mapping, integration/functional-test plan, environmental limits and configuration-matched inspection records.'],
        'monitoring_project' => ['Itemized equipment/software scope and channel/interface schedule with exclusions.', 'Wiring, protocol/data mapping, software/licence and configuration/recovery documents.', 'Functional/reference tests, site-service responsibilities and agreed acceptance evidence.'],
        'evaluation_project' => ['Equipment and sample/gas workflow diagram identifying any analyser and exclusions.', 'Matched mechanical/utility/data interfaces, operating manuals and required reference/method evidence.', 'Record format, commissioning responsibilities and workflow acceptance criteria.'],
        'sensor_catalogue' => ['Model-matched range/units, sensing method, supply and electrical or protocol datasheet.', 'Mechanical installation, wiring/connector and acquisition scaling drawings for the proposed configuration.', 'Reference/calibration procedure and any applicable approval schedule for the exact ordered model.'],
        'monitoring_catalogue' => ['Selected model datasheets, installed-interface drawings and component compatibility matrix.', 'Itemized system/upgrade scope with software/licence, channel mapping and exclusions.', 'Integration test plan, recovery documents and any applicable order-specific approval evidence.'],
        'evaluation_catalogue' => ['Selected degasser/UV-box datasheets and matched operating/connection drawings.', 'Equipment/workflow scope separating extraction, observation and any analytical function.', 'Reference/method evidence and agreed workflow or component acceptance criteria.'],
    ][$c['type']];
    $related = [
        'temperature' => ['mud-temperature-sensor' => 'Mud temperature sensor', 'drilling-fluid-temperature-sensor' => 'Drilling fluid temperature probe record'],
        'flow' => ['flow-out-sensor-paddle-for-mud-logging-unit' => 'Paddle flow-out sensor specification', 'mud-flow-out-sensor-paddle-type' => 'Paddle-type flow-out sensor'],
        'pump' => ['pump-stroke-sensor-for-mud-logging' => 'Pump stroke application record', 'mud-logging-pump-stroke-sensor' => 'Pump stroke electrical specification record'],
        'density' => ['mud-density-sensor' => 'Mud density sensor', 'wireless-mud-density-sensor-for-mud-logging-unit' => 'Wireless mud density sensor', 'cl-md23-mud-density-sensor' => 'CL-MD23 mud density sensor'],
        'conductivity' => ['mud-conductivity-sensor-for-mud-logging-unit' => 'Mud conductivity sensor', 'wireless-conductivity-sensor-for-mud-logging-unit' => 'Wireless mud conductivity sensor', 'cl-dd11-mud-conductivity-sensor' => 'CL-DD11 mud conductivity sensor'],
        'level_ultrasonic' => ['pit-level-sensor-used-for-mud-logging' => 'Ultrasonic pit level sensor', 'cnps-ml11-fluid-level-sensor' => 'CNPS-ML11 fluid level sensor', 'sitrans-probe-lu240-ultrasonic-pit-level-transmitter' => 'SITRANS Probe LU240 pit level transmitter', 'rada-32-ddlja5-80ghz-radar-level-transmitter' => 'RADA-32-DDLJA5 radar level transmitter'],
        'level_radar' => ['pit-level-sensor-used-for-mud-logging' => 'Ultrasonic pit level sensor', 'cnps-ml11-fluid-level-sensor' => 'CNPS-ML11 fluid level sensor', 'sitrans-probe-lu240-ultrasonic-pit-level-transmitter' => 'SITRANS Probe LU240 pit level transmitter', 'rada-32-ddlja5-80ghz-radar-level-transmitter' => 'RADA-32-DDLJA5 radar level transmitter'],
        'pressure' => ['cnps-mhp-pressure-sensor-15000psi' => 'CNPS-MHP pressure sensor', 'mud-logging-sensor-named-casing-pressure-sensor' => 'Casing pressure sensor', 'mud-logging-sensor-named-standpipe-pressure-sensor' => 'Standpipe pressure sensor', 'wireless-casing-pressure-sensor-for-mud-logging-unit' => 'Wireless casing pressure sensor', 'wireless-standpipe-pressure-sensor-for-mud-logging-unit' => 'Wireless standpipe pressure sensor'],
        'torque' => ['cnps-dnj-electric-torque-sensor' => 'CNPS-DNJ electric torque sensor', 'electric-torque-sensor' => 'Electric torque sensor', 'mud-logging-sensor-of-electric-torque-sensor' => 'Mud logging electric torque sensor', 'wireless-electric-torque-sensor-for-mud-logging-unit' => 'Wireless electric torque sensor'],
        'depth' => ['cnps-dw-a11-depth-encoder' => 'CNPS-DW-A11 depth encoder', 'pump-stroke-sensor-for-mud-logging' => 'Pump stroke counting application (a different measurement)'],
        'hook' => ['mud-logging-sensor-named-hookload-sensor' => 'Hookload sensor', 'wireless-hook-load-sensor-for-mud-logging-unit' => 'Wireless hook load sensor', 'wireless-master-station' => 'Wireless master station', 'wireless-sensors-for-mud-logging-unit' => 'Wireless mud logging sensor system', 'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => 'Wireless sensor battery and charger'],
        'gas' => ['wireless-hydrogen-sulfide-h2s-sensor-for-mud-logging-unit' => 'Wireless H2S sensor', 'wireless-master-station' => 'Wireless master station', 'wireless-sensors-for-mud-logging-unit' => 'Wireless mud logging sensor system', 'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => 'Wireless sensor battery and charger'],
        'wireless_master' => ['wireless-master-station' => 'Wireless master station', 'wireless-sensors-for-mud-logging-unit' => 'Wireless mud logging sensor system', 'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => 'Wireless sensor battery and charger', 'mud-logging-sensor-named-hookload-sensor' => 'Hookload sensor', 'wireless-hook-load-sensor-for-mud-logging-unit' => 'Wireless hook load sensor', 'wireless-hydrogen-sulfide-h2s-sensor-for-mud-logging-unit' => 'Wireless H2S sensor'],
        'wireless_system' => ['wireless-master-station' => 'Wireless master station', 'wireless-sensors-for-mud-logging-unit' => 'Wireless mud logging sensor system', 'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => 'Wireless sensor battery and charger', 'mud-logging-sensor-named-hookload-sensor' => 'Hookload sensor', 'wireless-hook-load-sensor-for-mud-logging-unit' => 'Wireless hook load sensor', 'wireless-hydrogen-sulfide-h2s-sensor-for-mud-logging-unit' => 'Wireless H2S sensor'],
        'power' => ['wireless-master-station' => 'Wireless master station', 'wireless-sensors-for-mud-logging-unit' => 'Wireless mud logging sensor system', 'battery-and-charger-used-for-the-transmission-box-of-wireless-sensors' => 'Wireless sensor battery and charger', 'mud-logging-sensor-named-hookload-sensor' => 'Hookload sensor', 'wireless-hook-load-sensor-for-mud-logging-unit' => 'Wireless hook load sensor', 'wireless-hydrogen-sulfide-h2s-sensor-for-mud-logging-unit' => 'Wireless H2S sensor'],
        'degasser' => ['mud-logging-ex-proof-degasser' => 'Mud logging degasser', 'yc-03d-electric-mud-degasser' => 'YC-03D electric mud degasser'],
        'fluoroscope' => ['mud-logging-oil-fluoroscope-uv-lamp-box' => 'Mud logging oil fluoroscope UV lamp box', 'oil-fluoroscope-uv-box' => 'Oil fluoroscope UV box', 'oil-fluoroscope-uv-lamp-box' => 'Oil fluoroscope UV lamp box'],
        'display' => ['mud-logging-explosion-proof-monitor' => 'Mud logging explosion-proof monitor', 'drilling-monitoring' => 'Drilling monitoring system scope (confirm what is included)'],
        'computer' => ['industrial-computer-with-als-2-2-system' => 'Industrial computer and ALS configuration', 'mud-logging-explosion-proof-monitor' => 'Display and enclosure configuration', 'drilling-monitoring' => 'Drilling monitoring project scope'],
        'monitoring_project' => ['industrial-computer-with-als-2-2-system' => 'Industrial computer and ALS configuration', 'mud-logging-explosion-proof-monitor' => 'Display and enclosure configuration', 'drilling-monitoring' => 'Drilling monitoring project scope'],
        'sensor_catalogue' => ['drilling-fluid-temperature-sensor' => 'Mud temperature selection', 'cl-md23-mud-density-sensor' => 'CL-MD23 fluid density', 'cl-dd11-mud-conductivity-sensor' => 'CL-DD11 conductivity', 'sitrans-probe-lu240-ultrasonic-pit-level-transmitter' => 'LU240 ultrasonic pit level', 'rada-32-ddlja5-80ghz-radar-level-transmitter' => 'RADA radar pit level', 'flow-out-sensor-paddle-for-mud-logging-unit' => 'Paddle flow-out trend', 'pump-stroke-sensor-for-mud-logging' => 'Pump stroke input'],
        'monitoring_catalogue' => ['industrial-computer-with-als-2-2-system' => 'Industrial computer and ALS configuration', 'mud-logging-explosion-proof-monitor' => 'Display and enclosure configuration', 'drilling-monitoring' => 'Drilling monitoring project scope'],
        'evaluation_project' => ['yc-03d-electric-mud-degasser' => 'YC-03D gas extraction record', 'mud-logging-ex-proof-degasser' => 'CL-DT degasser record', 'mud-logging-oil-fluoroscope-uv-lamp-box' => 'CNPS-OL1501 fluorescence record', 'oil-fluoroscope-uv-box' => 'YG1501 UV-box record', 'formation-evaluation' => 'Formation evaluation project scope'],
        'evaluation_catalogue' => ['yc-03d-electric-mud-degasser' => 'YC-03D gas extraction record', 'mud-logging-ex-proof-degasser' => 'CL-DT degasser record', 'mud-logging-oil-fluoroscope-uv-lamp-box' => 'CNPS-OL1501 fluorescence record', 'oil-fluoroscope-uv-box' => 'YG1501 UV-box record', 'formation-evaluation' => 'Formation evaluation project scope'],
    ][$c['type']];
    ob_start(); ?>
    <section class="cml-sensor-guide" id="cml-sensor-compatibility" aria-labelledby="cml-sensor-check-heading">
      <h2 id="cml-sensor-check-heading">Selection and interface compatibility checklist</h2>
      <p>Compare the offered model with the actual installation and acquisition input. A matching product name or connector shape does not establish electrical or mechanical interchangeability.</p>
      <p class="cml-note">On a small screen, scroll the comparison sideways to read all columns.</p>
      <div class="cml-sensor-table" role="region" aria-label="Scrollable sensor compatibility checklist" tabindex="0"><table><thead><tr><th scope="col">Decision</th><th scope="col">Confirm before quotation</th></tr></thead><tbody><?php foreach ($rows as [$label, $value]) echo '<tr><th scope="row">' . esc_html($label) . '</th><td>' . esc_html($value) . '</td></tr>'; ?></tbody></table></div>
      <?php if ($c['type'] === 'flow'): ?>
      <h3>Is this the same as a mud flow meter?</h3><p>Specify whether you need a relative flow indication, an absolute flow rate or accumulated volume. The paddle sensor indicates relative change in percent, not a calibrated absolute flow rate. Ask for a model and installation-specific measurement definition before comparing offers.</p>
      <?php elseif ($c['type'] === 'pump'): ?>
      <h3>What does a pump stroke sensor establish?</h3><p>These sensors use proximity sensing for pump/counting applications. Agree the target arrangement and receiving input before selecting a replacement. A stroke count alone does not establish measured fluid flow or delivered volume.</p>
      <?php elseif ($c['type'] === 'density'): ?>
      <h3>Is mud density the same as shale density?</h3><p>No. Fluid density selection and shale sample density measurement have different objects and methods. State what is being measured before comparing instruments or calibration evidence.</p>
      <?php elseif ($c['type'] === 'conductivity'): ?>
      <h3>Can I replace a conductivity probe without checking the transmitter?</h3><p>Confirm the probe, transmitter, compensation and receiving input together. For the wireless version, confirm the output type; a configuration-matched wiring drawing is supplied with the order.</p>
      <?php elseif (str_starts_with($c['type'], 'level_')): ?>
      <h3>Does a pit level sensor measure tank volume?</h3><p>The measurement path and reference determine distance or level. Volume requires a separate, verified relationship to tank geometry. Ultrasonic and radar records should be compared by installation and ordered interface, not treated as interchangeable.</p>
      <?php elseif ($c['type'] === 'pressure'): ?>
      <h3>Can a standpipe pressure sensor replace a casing pressure sensor?</h3><p>Compare the actual measurement point, ordered range, process connection, sealing, medium and acquisition interface. These sensors have different ranges and configurations; the application label alone does not prove equivalence. State the required range for the MHP sensor.</p>
      <?php elseif ($c['type'] === 'torque'): ?>
      <h3>Does an electric torque sensor directly measure mechanical torque?</h3><p>These sensors use electrical current sensing in a torque-monitoring system. Current-to-torque indication requires a motor/drive-specific relationship and verification. A current measurement specification is not a shaft-torque accuracy.</p>
      <?php elseif ($c['type'] === 'depth'): ?>
      <h3>Does a depth encoder directly establish drilling depth?</h3><p>The encoder follows shaft rotation with two pulse channels. The logging system must interpret direction and scale movement using the actual rig arrangement and reference state. Request the resolution, counter settings and depth-calculation procedure; do not assume an absolute depth or precision from pulse output alone.</p>
      <?php elseif ($c['type'] === 'hook'): ?>
      <h3>Is pressure range the same as hookload capacity?</h3><p>No. The hydraulic converter, rig arrangement and acquisition conversion determine hookload indication. Request the complete pressure-to-load calibration basis before comparing offers in load units.</p>
      <?php elseif ($c['type'] === 'gas'): ?>
      <h3>Is a wireless H2S sensor a complete gas alarm system?</h3><p>A concentration-sensing node does not by itself establish the alarm, communication-failure response or personnel-protection arrangement. Request model-matched documentation and system verification; do not use catalogue response or life figures as complete-system guarantees.</p>
      <p>General background: <a href="https://www.osha.gov/hydrogen-sulfide/evaluating-controlling-exposure">OSHA — Hydrogen Sulfide: Evaluating and Controlling Exposure</a>. This is not a product manual, model approval or confirmation of compliance for the offered equipment or your site.</p>
      <?php elseif ($c['type'] === 'wireless_master' || $c['type'] === 'wireless_system'): ?>
      <h3>Does the same radio frequency or a WITS label prove compatibility?</h3><p>No. Confirm paired devices, firmware, radio protocol, electrical interface and host data mapping. Verify data age, link-loss and recovery with the intended software. Regional documentation must match the offered configuration and destination.</p>
      <?php elseif ($c['type'] === 'power'): ?>
      <h3>Can a battery or charger be replaced by matching voltage alone?</h3><p>No. Confirm pack chemistry, protection, connector/polarity, node fit and designated charger pairing. Obtain manufacturer instructions rather than combining catalogue charging statements into a new procedure.</p>
      <?php elseif ($c['type'] === 'degasser'): ?>
      <h3>Can this meet a tubing degasser RFQ?</h3><p>These degassers collect and treat gas in a mud logging sampling chain. If your tubing or process degassing RFQ has a different duty, provide fluid conditions, required throughput, pressure/vacuum requirements and acceptance criteria for engineering review. Separation performance for that duty is confirmed by engineering review. Gas extraction equipment is not a gas analyser.</p>
      <?php elseif ($c['type'] === 'fluoroscope'): ?>
      <h3>Does fluorescence colour directly establish oil content?</h3><p>The records describe visual observation and also mention mineral fluorescence and contamination. A colour description alone does not establish quantitative oil content or oil quality. If a quantitative result is required, request a separately validated method and appropriate instrument evidence.</p>
      <?php elseif ($c['type'] === 'display'): ?>
      <h3>Is the monitor an entire logging or gas-monitoring system?</h3><p>This record concerns a display/enclosure configuration. Confirm whether a host computer, application software, touch functions and cabling are included. Certification is confirmed for the exact supplied assembly and supplied with the equipment.</p>
      <?php elseif ($c['type'] === 'computer'): ?>
      <h3>Does a computer chassis with an ALS title prove a complete logging workstation?</h3><p>No. Confirm the installed hardware, licensed software, operating system, drivers and acquisition configuration as one documented order. A case opening, connector shape or expansion capacity does not establish an installed compatible interface.</p>
      <?php elseif ($c['type'] === 'monitoring_project'): ?>
      <h3>What is included in a drilling monitoring system?</h3><p>Ask for an itemized configuration and channel list. Confirm sensors, receivers, acquisition, computer/display, licensed software, data mapping and acceptance responsibilities separately. This overview is a project starting point, not proof that every function is included.</p>
      <?php elseif ($c['type'] === 'evaluation_project'): ?>
      <h3>Does this overview establish a complete formation evaluation package?</h3><p>No. Define the required surface sampling, observation and analytical functions, identify the equipment and methods, and agree acceptance evidence. Do not infer downhole or quantitative interpretation capability from the catalogue name.</p>
      <?php elseif ($c['type'] === 'sensor_catalogue'): ?>
      <h3>Can a catalogue name or matching range confirm a replacement?</h3><p>No. Compare measurement definition, units, installed input, supply/output and mechanical arrangement together. A mud flow meter requirement must distinguish an absolute flow measurement from a paddle trend. For a radio link, use the <a href="<?php echo esc_url(home_url('/product-category/wireless-sensors/')); ?>">wireless sensor catalogue</a> and confirm the paired receiver and host interface separately.</p>
      <?php elseif ($c['type'] === 'monitoring_catalogue'): ?>
      <h3>How should I use this drilling monitoring catalogue?</h3><p>Browse the original component cards, compare the linked configuration checks and use the project page for an integrated-system RFQ. The selected computer or display is a component until the complete hardware, software and channel scope is agreed.</p>
      <?php elseif ($c['type'] === 'evaluation_catalogue'): ?>
      <h3>How should I choose formation evaluation components?</h3><p>Start with the required sample or gas workflow, then compare the actual degasser and UV-box records below. Specify any additional analyser or method evidence separately; the category title is not a claim of complete analytical capability.</p>
      <?php else: ?>
      <h3>Which temperature sensor details are still needed?</h3><p>Electrical and mechanical configuration is confirmed for the specific model. Provide the existing nameplate or required measurement point, then confirm the sensing element/transmitter, range, output, probe geometry and acquisition input together.</p>
      <?php endif; ?>
      <h3 id="cml-sensor-documents">Technical documentation to obtain for the offered model</h3>
      <?php if ($c['slug'] === 'sitrans-probe-lu240-ultrasonic-pit-level-transmitter'): ?>
      <p data-cml-doc-status="official-family"><a href="https://cache.industry.siemens.com/dl/files/517/109973517/att_1294115/v45/A5E42673511en_LU240_HA_mA_OI_en-US.pdf">Siemens SITRANS Probe LU240 with mA/HART — Operating Instructions (PDF)</a>, 06/2024, A5E42673511-AH. Official manufacturer family reference for installation, connection, commissioning and technical data. Check the order code and firmware applicability. This is not a supplied-unit calibration record or approval certificate; request the order-matched documents below.</p>
      <?php else: ?>
      <p data-cml-doc-status="request-only">Specifications, certification and documents are confirmed for the ordered configuration and supplied with the equipment. Request the documents below with your quotation.</p>
      <?php endif; ?>
      <ul><?php foreach ($documents as $document) echo '<li>' . esc_html($document) . '</li>'; ?><li>Calibration/inspection records and acceptance criteria required for your order.</li><li>If a hazardous-area installation is required, the exact model and configuration, applicable approval documents and any barrier/interface requirements for technical review. Certification is confirmed for the ordered configuration.</li></ul>
      <div class="cml-actions"><?php echo cml_sensor_rfq($c, true); ?></div>
      <h3><?php echo in_array($c['type'], ['wireless_master', 'wireless_system', 'power', 'degasser', 'fluoroscope', 'display', 'computer', 'monitoring_project', 'evaluation_project', 'monitoring_catalogue', 'evaluation_catalogue'], true) ? 'Prepare an equipment RFQ' : 'Prepare a sensor RFQ'; ?></h3><p>Include the existing model/nameplate, required measurement and units, supply and receiving interface, connector details, mounting dimensions, quantity, destination and target date. Mark unknown details so they can be reviewed. Our team will confirm the proposed configuration, documentation and commercial terms in the quotation.</p>
      <div class="cml-actions"><?php echo cml_sensor_rfq($c); ?></div>
      <h3>Related products and system scope</h3><ul><?php foreach ($related as $slug => $label) if (($c['scope'] ?? 'product') === 'hub' || $slug !== $c['slug']) echo '<li>' . cml_sensor_link($slug, $label) . (in_array($c['type'], ['hook', 'gas', 'wireless_master', 'wireless_system', 'power', 'degasser', 'fluoroscope', 'display', 'computer', 'monitoring_project', 'evaluation_project', 'monitoring_catalogue', 'evaluation_catalogue'], true) ? ' — confirm its role and compatibility in the complete configuration.</li>' : ' — compare documentation; not a confirmed equivalent.</li>'); ?></ul>
      <?php if (in_array($c['type'], ['degasser', 'fluoroscope', 'display', 'computer', 'monitoring_project', 'evaluation_project', 'monitoring_catalogue', 'evaluation_catalogue'], true)): ?><p>Explore <a href="<?php echo esc_url(home_url('/product-category/formation-evaluation/')); ?>">formation evaluation equipment</a> and <a href="<?php echo esc_url(home_url('/product-category/drilling-monitoring/')); ?>">drilling monitoring equipment</a> to define the surrounding system and procurement scope.</p><?php endif; ?>
      <p>Review the <?php echo '<a href="' . esc_url(home_url('/product-category/mud-logging-sensors/')) . '">mud logging sensor catalogue</a>'; ?>, <?php echo '<a href="' . esc_url(home_url('/product-category/mud-logging-units/')) . '">complete logging unit and upgrade scope</a>'; ?> or <?php echo '<a href="' . esc_url(cml_page_url('products', 'en')) . '">equipment procurement guide</a>'; ?> to check the wider system boundary.</p>
    </section>
    <?php return (string)ob_get_clean();
}
add_filter('render_block_cml/product', function ($html) { $c = cml_sensor_context(); return $c && $c['scope'] === 'product' ? $html . cml_sensor_quick($c) . cml_sensor_identity($c) : $html; });
add_filter('render_block_core/post-content', function ($html) {
    $c = cml_sensor_context();
    return $c && $c['scope'] === 'product' ? '<section id="cml-sensor-source" class="cml-sensor-source" aria-label="Product specifications"><p class="cml-note">Specifications, certification and documents are confirmed for the ordered configuration and supplied with the equipment.</p>' . $html . '</section>' . cml_sensor_content($c) : $html;
});
add_filter('render_block_cml/catalogue', function ($html) {
    $c = cml_sensor_context();
    return $c && $c['scope'] === 'hub' ? cml_sensor_quick($c) . '<section id="cml-sensor-source" class="cml-sensor-source" aria-label="Existing equipment listing">' . $html . '</section>' . cml_sensor_content($c) : $html;
});
