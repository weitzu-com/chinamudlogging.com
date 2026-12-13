"""Read existing funnel and delivery health aggregates using the first-party WP proxy."""
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime, timezone
import json
from pathlib import Path
import subprocess
from urllib.parse import urlencode

BASE = 'https://www.chinamudlogging.com/api/funnel/'
COUNTS = ('visits', 'page_views', 'intent_sessions', 'intents', 'received_inquiries',
          'received_sessions', 'qualified_inquiries', 'qualified_sessions', 'pending_review')
SEGMENT_COUNTS = ('visits', 'intent_sessions', 'intents', 'received_inquiries', 'qualified_inquiries', 'pending_review')
FIRST_TOUCH_SOURCES = ('google', 'sk2_datasheet', 'sk2_sop')


def source_totals(segments):
    totals = {}
    for source in FIRST_TOUCH_SOURCES:
        rows = [r for r in segments if r['source'] == source]
        counts = {field: sum(r[field] for r in rows) for field in SEGMENT_COUNTS}
        counts['reviewed_inquiries'] = counts['received_inquiries'] - counts['pending_review']
        totals[source] = counts
    return totals


def collect(windows):
    key = json.loads((Path.home() / '.config/chinamudlogging-funnel/admin.json').read_text())['adminKey']
    if any(c in key for c in '\r\n'):
        raise ValueError('Invalid header value')

    def get(path):
        result = subprocess.run(['curl', '--silent', '--show-error', '--max-time', '30',
                                 '--header', '@-', '--write-out', '\n%{http_code}', BASE + path],
                                input=('Authorization: Bearer ' + key + '\nAccept: application/json\n').encode(),
                                capture_output=True)
        body, _, status = result.stdout.rpartition(b'\n')
        code = int(status) if status.isdigit() else 0
        if result.returncode or code != 200:
            return {'http': code, 'curl_exit': result.returncode}
        try:
            data = json.loads(body)
        except ValueError:
            return {'http': code, 'error': 'invalid JSON'}
        if path == 'admin/zoho/status':
            if 'stale' not in data or 'configured' not in data:
                return {'http': code, 'error': 'unexpected health response'}
            return {'http': code, **{k: data.get(k) for k in ('configured', 'stale', 'last_attempt', 'last_success',
                                                              'scanned', 'matched', 'inserted')},
                    'has_error': bool(data.get('last_error'))}
        if 'segments' not in data or 'visits' not in data or data.get('cohort', {}).get('isTest') is not False:
            return {'http': code, 'error': 'unexpected report response'}
        source_counts = source_totals(data['segments'])
        rows = [r for r in data['segments'] if r['source'] == 'google']
        return {'http': code, 'cohort': data['cohort'], 'all': {k: data.get(k) for k in COUNTS},
                'sources': data.get('sources'), 'google': source_counts['google'], 'first_touch': source_counts,
                'google_segment_count': len(rows),
                'google_landing_pages': [{k: row.get(k) for k in ('landing_path', *SEGMENT_COUNTS)} for row in rows]}

    paths = {name: 'admin/report?' + urlencode({'from': data['start'], 'to': data['end']})
             for name, data in windows.items()}
    paths['zoho'] = 'admin/zoho/status'
    with ThreadPoolExecutor(max_workers=3) as pool:
        results = dict(zip(paths, pool.map(get, paths.values())))
    return {**results, 'checked_utc': datetime.now(timezone.utc).isoformat()}
