"""Record and compare the fixed December 2026 publication cohorts."""
import argparse
from collections import Counter
from concurrent.futures import ThreadPoolExecutor
import csv
from datetime import datetime, timezone
import json
import os
from pathlib import Path
from urllib.parse import unquote, urlsplit
from zoneinfo import ZoneInfo

import public_site
import search_console
import funnel_aggregates

HERE = Path(__file__).resolve().parent
SNAPSHOTS = Path.home() / '.cache/chinamudlogging-wordpress/seo-90d-20261213/snapshots'
SHANGHAI = ZoneInfo('Asia/Shanghai')
WINDOW_QUERIES = ('mud logging sensors', 'mud logging unit', 'mud logging unit price', 'wireline caliper tool')
WINDOW_PAGES = ('/product-category/mud-logging-sensors/', '/product-category/mud-logging-units/')
PDF_FILES = tuple(f'sk-2n01g-shale-density-meter-{kind}{locale}.pdf'
                  for kind in ('technical-datasheet', 'operating-sop') for locale in ('', '-zh'))


def density_files(page_metrics):
    groups = {name: {'clicks': 0, 'impressions': 0, 'url_rows': []} for name in PDF_FILES}
    for row in page_metrics:
        parsed = urlsplit(row['keys'][0])
        if parsed.hostname not in ('www.chinamudlogging.com', 'chinamudlogging.com'):
            continue
        name = Path(unquote(parsed.path)).name.lower()
        if name in groups:
            group = groups[name]
            group['clicks'] += row['clicks']
            group['impressions'] += row['impressions']
            group['url_rows'].append(row)
    return groups


def write_csv(path, rows):
    with path.open('w', newline='') as file:
        writer = csv.DictWriter(file, fieldnames=list(rows[0]), lineterminator='\n')
        writer.writeheader()
        writer.writerows(rows)


def load(path):
    return json.loads(path.read_text())


def save_json(path, value):
    path.write_text(json.dumps(value, ensure_ascii=False, indent=2) + '\n')


def prior_observations(out):
    observations = {}
    for file in sorted(out.parent.glob('*/cohort-ledger.csv')):
        if file.parent.name >= out.name:
            continue
        with file.open(newline='') as f:
            for row in csv.DictReader(f):
                first = observations.setdefault(row['url'], {})
                for key in ('first_observed_known_utc', 'first_observed_indexed_utc'):
                    if row.get(key):
                        first.setdefault(key, row[key])
    return observations


def language_links(page, language):
    # Accept region-specific hreflang such as zh-CN.
    return {url for tag, url in page['alternates'].items() if tag.split('-')[0] == language}


def write_brief(out, summary):
    lines = ['# 录井网站 SEO 复盘', '', f"采样起点（UTC） {summary['started_utc']}", '',
             '| 发布组 | 页数 | HTTP 200 | 自规范 | 双向译页 | 有同语入链 | 在地图中 | 已收录（英 / 中） |',
             '|---|---:|---:|---:|---:|---:|---:|---:|']
    for name, info in summary['cohorts'].items():
        indexed = info['indexed_by_language']
        lines.append(f"| {name} | {info['pages']} | {info['http_200']} | {info['self_canonical']} | "
                     f"{info['reciprocal_translation']} | {info['with_sampled_inlink']} | "
                     f"{info['in_sitemap']} | {indexed['en']} / {indexed['zh']} |")
    lines.extend(['', '## Google 索引状态', ''])
    for name, info in summary['cohorts'].items():
        statuses = '，'.join(f'{key}（{value}）' for key, value in info['google_coverage'].items())
        lines.append(f'- {name} — {statuses}')
    lines.extend(['', '## 自然搜索', '', '| 完整 28 天窗口（PT） | 点击 | 展示 | CTR | 平均排名 |',
                  '|---|---:|---:|---:|---:|'])
    for block in summary['search_windows'].values():
        for row in block['property']:
            lines.append(f"| {block['start_pt']} 至 {block['end_pt']} | {row['clicks']} | {row['impressions']} | "
                         f"{row['ctr']:.2%} | {row['position']:.1f} |")
    lines.extend(['', '## 本期采购查询', '', '| 查询 | 点击 | 展示 | 平均排名 |', '|---|---:|---:|---:|'])
    for row in summary['search_windows']['current']['queries']:
        lines.append(f"| {row['keys'][0]} | {row['clicks']} | {row['impressions']} | {row['position']:.1f} |")
    files = summary['search_windows']['current']['density_files']
    lines.extend(['', '## SK-2N01G 资料的 GSC 落地页行', '', '| 文件名 | 报告中的 URL 数 | 点击 | 展示 |',
                  '|---|---:|---:|---:|'])
    for name, group in files.items():
        lines.append(f"| {name} | {len(group['url_rows'])} | {group['clicks']} | {group['impressions']} |")
    funnel_file = out / 'funnel-aggregates.json'
    if (out / 'funnel-aggregate-recheck.json').is_file():
        funnel_file = out / 'funnel-aggregate-recheck.json'
    if funnel_file.is_file():
        funnel = load(funnel_file)
        lines.extend(['', '## Google 引荐询盘（非测试、UTC）', '',
                      '| 时段 | 会话 | 有意向会话 | 已关联收件 | 待人工审核 | 已判有效 |',
                      '|---|---:|---:|---:|---:|---:|'])
        for name, label in [('current', '本期'), ('previous', '前期')]:
            totals = funnel[name].get('google')
            if totals:
                lines.append(f"| {label} | {totals['visits']} | {totals['intent_sessions']} | "
                             f"{totals['received_inquiries']} | {totals['pending_review']} | {totals['qualified_inquiries']} |")
            else:
                lines.append(f'| {label} | 取证失败 | — | — | — | — |')
        lines.append('')
        lines.append('漏斗采用带来源归因的匿名会话，以 UTC 分组。GSC 点击使用太平洋时间。')
        lines.extend(['', '## 从 PDF 回到网站的首次会话（UTC）', '',
                      '| 窗口 | PDF 来源 | 会话 | 意向数 | 意向会话 | 已关联收件 | 待审 | 已审 | 已判有效 |',
                      '|---|---|---:|---:|---:|---:|---:|---:|---:|'])
        for name, label in [('current', '本期'), ('previous', '前期')]:
            for source in ('sk2_datasheet', 'sk2_sop'):
                totals = funnel[name].get('first_touch', {}).get(source)
                if totals:
                    lines.append(f"| {label} | {source} | {totals['visits']} | {totals['intents']} | {totals['intent_sessions']} | "
                                 f"{totals['received_inquiries']} | {totals['pending_review']} | {totals['reviewed_inquiries']} | {totals['qualified_inquiries']} |")
                else:
                    lines.append(f'| {label} | {source} | 未取证 | — | — | — | — | — | — |')
    lines.extend(['', '实际 Google 选定网址、抓取时间、站内入链和检查错误见同目录 cohort-ledger.csv。',
                  '设备咨询、实际收件及有效询盘沿用私有销售核验，Search Console 仅度量自然搜索表现。'])
    (out / '复盘摘要.md').write_text('\n'.join(lines) + '\n')


def render(out, cohorts):
    started = load(out / 'started.json')['started_utc']
    pages = load(out / 'live-pages.json')
    sitemaps = load(out / 'live-sitemaps.json')
    inspections = load(out / 'google-inspection.json')
    search = load(out / 'google-search.json')
    maps_by_url = {url: sitemap for sitemap, urls in sitemaps['children'].items() for url in urls}
    pairs = {(r['cohort'], r['translation_group'], r['language']): r['url'] for r in cohorts}
    previous_observations = prior_observations(out)
    performance = {r['keys'][0]: r for r in search['current']['page']}
    ledger = []
    for row in cohorts:
        url, language = row['url'], row['language']
        other = 'zh' if language == 'en' else 'en'
        alternate = pairs[row['cohort'], row['translation_group'], other]
        page, peer, result = pages[url], pages[alternate], inspections[url]
        sources = sorted(s for s, data in pages.items() if s != url and url in data['links']
                         and s.startswith(public_site.HOST + '/zh/') == (language == 'zh'))
        google_coverage = result.get('coverageState', '')
        known = bool(google_coverage and google_coverage != 'URL is unknown to Google')
        indexed = result.get('verdict') == 'PASS'
        old = previous_observations.get(url, {})
        metrics = performance.get(url, {})
        fresh_window = row['published'] > search['current']['end']
        ledger.append({**row, 'sample_started_utc': started, 'http': page['status'], 'final_url': page['final_url'],
                       'canonical': ' | '.join(page['canonical']), 'self_canonical': page['canonical'] == [url],
                       'robots_meta': ' | '.join(page['robots']), 'translation_url': alternate,
                       'self_hreflang': url in language_links(page, language),
                       'matching_reciprocal_hreflang': (alternate in language_links(page, other)
                                                       and url in language_links(peer, language)),
                       'sitemap': maps_by_url.get(url, ''),
                       'sitemap_state': 'present' if url in maps_by_url else 'unknown' if sitemaps['errors'] else 'absent',
                       'sampled_same_language_inlinks': ' | '.join(sources), 'inlink_source_count': len(sources),
                       'google_verdict': result.get('verdict', ''), 'google_coverage': google_coverage,
                       'google_last_crawl': result.get('lastCrawlTime', ''), 'google_canonical': result.get('googleCanonical', ''),
                       'google_fetch_state': result.get('pageFetchState', ''), 'inspection_error': result.get('error', ''),
                       'first_observed_known_utc': old.get('first_observed_known_utc', started if known else ''),
                       'first_observed_indexed_utc': old.get('first_observed_indexed_utc', started if indexed else ''),
                       'web_clicks_28d': metrics.get('clicks', ''), 'web_impressions_28d': metrics.get('impressions', ''),
                       'search_row_state': 'returned' if metrics else 'pre-publication' if fresh_window else 'no reported row'})
    write_csv(out / 'cohort-ledger.csv', ledger)
    summary = {'started_utc': started, 'scope': len(ledger), 'sitemap_entries': sum(map(len, sitemaps['children'].values())),
               'sitemap_errors': sitemaps['errors'], 'cohorts': {}, 'search_windows': {}}
    for name in ('technology', 'product'):
        rows = [r for r in ledger if r['cohort'] == name]
        summary['cohorts'][name] = {
            'pages': len(rows), 'http_200': sum(r['http'] == 200 for r in rows),
            'self_canonical': sum(r['self_canonical'] for r in rows),
            'self_hreflang': sum(r['self_hreflang'] for r in rows),
            'reciprocal_translation': sum(r['matching_reciprocal_hreflang'] for r in rows),
            'in_sitemap': sum(r['sitemap_state'] == 'present' for r in rows),
            'with_sampled_inlink': sum(bool(r['inlink_source_count']) for r in rows),
            'indexed_by_language': {lang: sum(r['language'] == lang and r['google_verdict'] == 'PASS' for r in rows) for lang in ('en', 'zh')},
            'google_coverage': dict(Counter(r['google_coverage'] or 'unavailable' for r in rows))}
    for window, data in search.items():
        summary['search_windows'][window] = {
            'start_pt': data['start'], 'end_pt': data['end'], 'daily_rows': len(data['date']),
            'property': data['property'], 'queries': [x for x in data['query'] if x['keys'][0] in WINDOW_QUERIES],
            'caliper_landing_pages': [x for x in data['query-page'] if x['keys'][0] == 'wireline caliper tool'],
            'category_pages': [x for x in data['page'] if x['keys'][0] in {public_site.HOST + p for p in WINDOW_PAGES}],
            'density_files': density_files(data['page']),
            'density_pdf_rows': [x for x in data['page'] if 'sk-2n01g' in x['keys'][0] and x['keys'][0].endswith('.pdf')]}
    save_json(out / 'summary.json', summary)
    write_brief(out, summary)
    print(out / 'cohort-ledger.csv')
    return ledger


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--render', metavar='SNAPSHOT_NAME', help='Rebuild tables from a complete private snapshot')
    parser.add_argument('--funnel', action='store_true', help='Include anonymous funnel and mail sync aggregates')
    args = parser.parse_args()
    if args.render and args.funnel:
        parser.error('--render only uses already-collected evidence; omit --funnel or start a new snapshot.')
    with (HERE / 'cohorts.csv').open(newline='') as f:
        cohorts = list(csv.DictReader(f))
    if len(cohorts) != 50 or len({r['url'] for r in cohorts}) != 50:
        parser.error('Expected the fixed list of 50 distinct released URLs.')
    os.umask(0o077)
    if args.render:
        if Path(args.render).name != args.render or not (SNAPSHOTS / args.render / 'started.json').is_file():
            parser.error('Supply an existing snapshot directory name.')
        out = SNAPSHOTS / args.render
    else:
        now = datetime.now(timezone.utc)
        out = SNAPSHOTS / now.strftime('%Y%m%dT%H%M%S%fZ')
        out.mkdir(parents=True)
        def save(name, value):
            save_json(out / name, value)
        save('started.json', {'started_utc': now.isoformat()})
        with ThreadPoolExecutor(max_workers=2) as pool:
            live = pool.submit(public_site.collect, cohorts, save)
            google = pool.submit(search_console.collect, cohorts, now.astimezone(SHANGHAI).date(), save)
            live.result()
            google.result()
        if args.funnel:
            save('funnel-aggregates.json', funnel_aggregates.collect(load(out / 'google-search.json')))
    rows = render(out, cohorts)
    if any(r['inspection_error'] or r['http'] != 200 or r['sitemap_state'] == 'unknown' for r in rows):
        raise SystemExit('Partial sampling; see the private ledger for failed requests.')
    if args.funnel:
        aggregates = load(out / 'funnel-aggregates.json')
        if any(aggregates[name].get('error') or aggregates[name].get('http') != 200
               for name in ('current', 'previous', 'zoho')):
            raise SystemExit('Partial funnel evidence; see funnel-aggregates.json for endpoint status.')


if __name__ == '__main__':
    main()
