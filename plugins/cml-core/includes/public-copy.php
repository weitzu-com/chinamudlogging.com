<?php
/**
 * Public copy guard for product pages: buyers and crawlers never see supplier identity or internal
 * review notes, pending placeholders read as quotation-stage confirmations, and product pages whose
 * specification table holds no concrete value are kept out of the index until they are completed.
 * Stored content and metadata are left unchanged.
 */
defined('ABSPATH') || exit;

const CML_PUBLIC_COPY_REVISION = '2026-11-18';

function cml_public_banned_pattern(): string {
    return '/(?<![a-z])epec(?![a-z])|胜油测录|胜利油田|not\s+(?:been\s+)?independently\s+verified|source[\s-]+catalog(?:ue)?s?\b|source[\s-]+records?\b|source\s+quotations?\b|conflicting\s+explosion[\s-]+protection\s+markings?|supplier\s+catalog(?:ue)?|supplier\s+listings?|catalog(?:ue)?\s+category\s+note|source\s+language|\bthe\s+source\s+(?:includes|describes|identifies|names|lists|mentions|contains|table|specifies|combines|measures)\b|original\s+catalog(?:ue)?\s+reference|_cml_source_url|_cml_content_review_provenance|供应商目录|来源资料|documentación\s+de\s+origen|исходн\w*\s+(?:материал|документ|запис)\w*|documents\s+sources|Quellunterlagen|الواردة\s+في\s+المصادر|\bthat\s+listing\b|catalog(?:ue)?\s+record|not\s+invented\s+here/iu';
}
function cml_public_is_banned(string $text): bool {
    return preg_match(cml_public_banned_pattern(), $text) === 1;
}
/** Pending placeholders (all published languages) => buyer-facing replacement in the same language. */
function cml_public_pending(): array {
    return [
        'To be confirmed' => 'Confirmed at quotation', '待确认' => '报价时确认',
        'Por confirmar' => 'Se confirma en la cotización', 'Требует подтверждения' => 'Подтверждается в коммерческом предложении',
        'يلزم التأكيد' => 'يتم التأكيد في عرض السعر', 'À confirmer' => 'Confirmé dans le devis', 'Zu bestätigen' => 'Wird im Angebot bestätigt',
    ];
}
function cml_public_pending_text(?string $lang = null): string {
    $lang ??= function_exists('cml_language') ? cml_language() : 'en';
    $by_lang = array_combine(['en', 'zh', 'es', 'ru', 'ar', 'fr', 'de'], array_values(cml_public_pending()));
    return $by_lang[$lang] ?? $by_lang['en'];
}
/** Legacy internal headings, column titles and notes => public wording. strtr() replaces longest matches first. */
function cml_public_phrases(): array {
    return [
        'Source-record parameters' => 'Specifications', 'Source record parameters' => 'Specifications', '来源资料参数' => '技术参数',
        'Parámetros de la documentación de origen' => 'Especificaciones', 'Параметры из исходных материалов' => 'Технические характеристики',
        'المعلمات الواردة في المصادر' => 'المواصفات الفنية', 'Paramètres des documents sources' => 'Spécifications', 'Parameter aus den Quellunterlagen' => 'Technische Daten',
        'Recorded value / confirmation needed' => 'Value', '资料记录值／待确认事项' => '参数值', 'Valor documentado / por confirmar' => 'Valor',
        'Значение по источнику / требуется подтверждение' => 'Значение', 'القيمة المسجلة / ما يلزم تأكيده' => 'القيمة',
        'Valeur documentée / point à confirmer' => 'Valeur', 'Dokumentierter Wert / zu bestätigen' => 'Wert',
        'These values are recorded in the available source material. Confirm the exact supplied version and its documents before selection or use.' => 'Specifications, certification and documents are confirmed for the ordered configuration and supplied with the equipment.',
        '以下为现有资料记录值。选型或使用前，请核对具体供货版本及其对应文件。' => '技术参数、认证及文件按订购配置确认，并随设备提供。',
        'Los valores proceden de la documentación disponible. Confirme la versión suministrada y sus documentos antes de seleccionar o utilizar el equipo.' => 'Las especificaciones, la certificación y la documentación se confirman para la configuración solicitada y se entregan con el equipo.',
        'Значения приведены по имеющимся материалам. До выбора или применения подтвердите поставляемую версию и соответствующие документы.' => 'Характеристики, сертификаты и документация подтверждаются для заказанной конфигурации и поставляются вместе с оборудованием.',
        'القيم مأخوذة من المواد المتاحة. يجب تأكيد الإصدار المورّد ووثائقه قبل الاختيار أو الاستخدام.' => 'تُؤكَّد المواصفات والشهادات والوثائق وفق التكوين المطلوب وتُسلَّم مع المعدات.',
        'Les valeurs proviennent des documents disponibles. Confirmez la version fournie et les documents correspondants avant la sélection ou l’utilisation.' => 'Spécifications, certifications et documents sont confirmés pour la configuration commandée et fournis avec le matériel.',
        'Die Werte stammen aus den verfügbaren Unterlagen. Bestätigen Sie vor Auswahl oder Einsatz die gelieferte Ausführung und die zugehörigen Dokumente.' => 'Spezifikationen, Zertifizierungen und Unterlagen werden für die bestellte Konfiguration bestätigt und mit der Ausrüstung geliefert.',
        'Source documents' => 'Documents', '来源文件' => '技术文件', 'Documentación de origen' => 'Documentación', 'Исходные документы' => 'Документация',
        'وثائق المصدر' => 'الوثائق', 'Documents sources' => 'Documents', 'Quellunterlagen' => 'Unterlagen',
    ];
}
/** Drops every sentence of plain text that contains a banned term. */
function cml_public_clean_text(string $text): string {
    if (!cml_public_is_banned($text)) return $text;
    $parts = preg_split('/((?<=[.!?؟])\s+|(?<=[。！？；])\s*)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (!is_array($parts)) return '';
    $out = '';
    for ($i = 0, $n = count($parts); $i < $n; $i += 2) {
        if (!cml_public_is_banned($parts[$i])) $out .= $parts[$i] . ($parts[$i + 1] ?? '');
    }
    return trim($out);
}
function cml_public_plain(string $html): string {
    return trim(html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}
function cml_public_needs_filter(string $html): bool {
    if (cml_public_is_banned($html)) return true;
    foreach (array_merge(array_keys(cml_public_pending()), array_keys(cml_public_phrases())) as $needle) if (str_contains($html, $needle)) return true;
    return false;
}
/** Filters a fragment or a full HTML document. Returns the input unchanged on any regex failure. */
function cml_public_filter_html(string $html): string {
    if ($html === '' || !cml_public_needs_filter($html)) return $html;
    $original = $html;
    $html = strtr($html, cml_public_phrases());
    $pending = cml_public_pending();
    // Links to supplier listings are removed together with their text.
    $html = preg_replace('#<a\b[^>]*\bhref=(["\'])[^"\']*epec\.com[^"\']*\1[^>]*>.*?</a>#isu', '', $html) ?? $original;
    // Leaf text elements: only inline markup inside, so sibling structure is preserved.
    $blocks = 'p|li|td|th|dd|dt|small|span|figcaption|h[1-6]|caption|summary|div|title';
    $html = preg_replace_callback('#<(' . $blocks . ')(\s[^>]*)?>((?:(?!</?(?:' . $blocks . '|ul|ol|dl|table|tr|tbody|thead|section|article|nav|main|header|footer|form|script|style)\b).)*?)</\1>#isu', function (array $m) use ($pending): string {
        $tag = strtolower($m[1]);
        $text = cml_public_plain($m[3]);
        $open = '<' . $m[1] . ($m[2] ?? '') . '>';
        if (isset($pending[$text])) return $open . esc_html($pending[$text]) . '</' . $m[1] . '>';
        if (!cml_public_is_banned($text)) return $m[0];
        $clean = cml_public_clean_text($text);
        if ($clean !== '') return $open . esc_html($clean) . '</' . $m[1] . '>';
        if ($tag === 'td') return $open . esc_html(cml_public_pending_text()) . '</' . $m[1] . '>';
        if ($tag === 'th') return '<th data-cml-drop-row></th>';
        return '';
    }, $html) ?? $original;
    // Attributes read by browsers, crawlers and social previews.
    $html = preg_replace_callback('#(\s(?:content|alt|title|aria-label)=)(["\'])(.*?)\2#su', function (array $m): string {
        $text = html_entity_decode($m[3], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return cml_public_is_banned($text) ? $m[1] . $m[2] . esc_attr(cml_public_clean_text($text)) . $m[2] : $m[0];
    }, $html) ?? $original;
    // Structured data (Yoast JSON-LD).
    $html = preg_replace_callback('#(<script\b[^>]*type=(["\'])application/ld\+json\2[^>]*>)(.*?)(</script>)#isu', function (array $m): string {
        if (!cml_public_is_banned($m[3])) return $m[0];
        $data = json_decode($m[3], true);
        if (!is_array($data)) return $m[0];
        array_walk_recursive($data, function (&$value): void {
            if (is_string($value) && cml_public_is_banned($value)) $value = preg_match('#^https?://#i', $value) ? '' : cml_public_clean_text($value);
        });
        return $m[1] . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . $m[4];
    }, $html) ?? $original;
    // Rows that only describe the supplier listing (labels as imported).
    $html = preg_replace('#<tr\b[^>]*>\s*<t[hd]\b[^>]*>\s*(?:Source\s+URL|Source\s+ID|Material\s+code|Category\s+note|Catalog(?:ue)?\s+specification|Catalog(?:ue)?\s+record)\s*</t[hd]>.*?</tr>#isu', '', $html) ?? $original;
    // Tidy containers emptied above.
    $html = preg_replace('#(<h2\b[^>]*>[^<]*</h2>)\s*(?=<h2\b)#iu', '', $html) ?? $original;
    $html = preg_replace('#<tr\b[^>]*>(?:(?!</tr>).)*?data-cml-drop-row(?:(?!</tr>).)*?</tr>#isu', '', $html) ?? $original;
    $html = preg_replace('#<li\b[^>]*>\s*</li>#iu', '', $html) ?? $original;
    $html = preg_replace('#<(ul|ol)\b[^>]*>\s*</\1>#iu', '', $html) ?? $original;
    $html = preg_replace('#<(h[2-4])\b[^>]*>[^<]*</\1>\s*(?=</section>)#iu', '', $html) ?? $original;
    return $html;
}
function cml_public_copy_request(): bool {
    if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) return false;
    if (is_singular('cml_product') || is_tax('cml_family')) return true;
    return is_page() && has_block('cml/catalogue', get_queried_object_id());
}
add_action('template_redirect', function () {
    if (!cml_public_copy_request()) return;
    ob_start(function (string $html): string {
        try { return cml_public_filter_html($html); } catch (Throwable $e) { return $html; }
    });
}, 1);
// Fragments outside the buffered templates: cards, feeds and REST content.rendered/excerpt.rendered.
add_filter('the_content', function ($content) {
    return is_string($content) && get_post_type() === 'cml_product' ? cml_public_filter_html($content) : $content;
}, 999);
add_filter('get_the_excerpt', function ($excerpt, $post = null) {
    if (!is_string($excerpt) || get_post_type($post) !== 'cml_product') return $excerpt;
    return cml_public_clean_text(strtr($excerpt, cml_public_phrases()));
}, 999, 2);
add_filter('rest_prepare_cml_product', function ($response, $post) {
    if (!$response instanceof WP_REST_Response || current_user_can('edit_post', $post->ID)) return $response;
    $data = $response->get_data();
    if (isset($data['meta']['_cml_specifications']) && is_array($data['meta']['_cml_specifications'])) {
        $data['meta']['_cml_specifications'] = array_values(array_filter($data['meta']['_cml_specifications'], fn($row) => is_array($row) && !cml_public_is_banned(implode(' ', array_map('strval', $row)))));
        $response->set_data($data);
    }
    return $response;
}, 20, 2);

/* Thin pages: a specification table without one concrete value is not indexed. */
function cml_public_is_placeholder(string $value): bool {
    $value = trim($value);
    return $value === '' || in_array(mb_strtolower($value), array_map('mb_strtolower', array_merge(array_keys(cml_public_pending()), array_values(cml_public_pending()), ['-', '–', '—', 'n/a'])), true) || cml_public_is_banned($value);
}
function cml_public_is_thin(int $id): bool {
    if (get_post_type($id) !== 'cml_product') return false;
    // Pages that already earn search impressions stay indexed (slugs maintained from Search Console data).
    $keep = get_option('cml_keep_index_slugs', []);
    if (is_array($keep) && in_array(get_post_field('post_name', $id), $keep, true)) return false;
    // Reviewed theme records replace the post content with their own table.
    $record = function_exists('cml_detail_record') ? cml_detail_record($id) : null;
    if ($record) {
        if (empty($record['rows'])) return false;
        foreach ($record['rows'] as $row) if (empty($row['status']) && !cml_public_is_placeholder((string)($row['value'] ?? ''))) return false;
        return true;
    }
    $content = (string)get_post_field('post_content', $id, 'raw');
    if (stripos($content, '<table') === false || !preg_match_all('#<tr\b[^>]*>(.*?)</tr>#isu', $content, $rows)) return false;
    $values = 0;
    foreach ($rows[1] as $row) {
        if (!preg_match_all('#<td\b[^>]*>(.*?)</td>#isu', $row, $cells)) continue;
        $values++;
        if (!cml_public_is_placeholder(cml_public_plain(end($cells[1])))) return false;
    }
    return $values > 0;
}
function cml_public_thin_version(): string {
    $json = function_exists('get_theme_file_path') ? get_theme_file_path('assets/product-details.json') : '';
    return CML_PUBLIC_COPY_REVISION . '-' . ($json && is_file($json) ? filemtime($json) : 0) . '-' . md5(wp_json_encode(get_option('cml_keep_index_slugs', [])));
}
/** Published thin product IDs, cached so sitemap requests do not parse every product. */
function cml_public_thin_ids(): array {
    $cached = get_transient('cml_public_thin_ids');
    if (is_array($cached) && ($cached['version'] ?? '') === cml_public_thin_version()) return $cached['ids'];
    $ids = [];
    $page = 1;
    do {
        $batch = get_posts(['post_type' => 'cml_product', 'post_status' => 'publish', 'fields' => 'ids', 'lang' => '', 'posts_per_page' => 200, 'paged' => $page++, 'orderby' => 'ID', 'order' => 'ASC', 'suppress_filters' => false]);
        foreach ($batch as $id) if (cml_public_is_thin((int)$id)) $ids[] = (int)$id;
    } while (count($batch) === 200);
    set_transient('cml_public_thin_ids', ['version' => cml_public_thin_version(), 'ids' => $ids], 12 * HOUR_IN_SECONDS);
    return $ids;
}
function cml_public_thin_flush(): void { delete_transient('cml_public_thin_ids'); }
add_action('save_post_cml_product', 'cml_public_thin_flush');
add_action('deleted_post', 'cml_public_thin_flush');
add_action('trashed_post', 'cml_public_thin_flush');
add_action('updated_post_meta', function ($meta_id, $id, $key) {
    if (in_array($key, ['_cml_specifications', '_cml_sku', '_cml_source_id'], true) && get_post_type($id) === 'cml_product') cml_public_thin_flush();
}, 10, 3);
function cml_public_noindex_current(): bool {
    return is_singular('cml_product') && cml_public_is_thin(get_queried_object_id());
}
add_filter('wpseo_robots', fn($robots) => cml_public_noindex_current() ? 'noindex, follow' : $robots, 99);
add_filter('wpseo_exclude_from_sitemap_by_post_ids', fn($ids) => array_values(array_unique(array_merge(is_array($ids) ? $ids : [], cml_public_thin_ids()))), 20);
// Without Yoast, core wp_robots prints the single robots tag instead.
add_filter('wp_robots', function (array $robots): array {
    if (defined('WPSEO_VERSION') || !cml_public_noindex_current()) return $robots;
    unset($robots['index'], $robots['max-image-preview']);
    return ['noindex' => true, 'follow' => true] + $robots;
});
