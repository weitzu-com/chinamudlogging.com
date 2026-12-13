"""Collect read-only Google evidence. Requires the existing gsc-mcp environment."""
from concurrent.futures import ThreadPoolExecutor
from datetime import timedelta
from threading import local

from googleapiclient.discovery import build
from gsc_mcp.auth import build_authorized_http, get_credentials

PROPERTY = 'sc-domain:chinamudlogging.com'


def collect(rows, day, save):
    credentials = get_credentials()
    clients = local()

    def api():
        if not hasattr(clients, 'api'):
            clients.api = build('searchconsole', 'v1', http=build_authorized_http(credentials),
                                cache_discovery=False)
        return clients.api

    def inspect(row):
        try:
            result = api().urlInspection().index().inspect(body={
                'siteUrl': PROPERTY, 'inspectionUrl': row['url'], 'languageCode': 'en-US'
            }).execute(num_retries=2)
            return row['url'], result['inspectionResult']['indexStatusResult']
        except Exception as error:
            # A failed API call has no index verdict.
            return row['url'], {'error': type(error).__name__, 'http': getattr(getattr(error, 'resp', None), 'status', None)}

    with ThreadPoolExecutor(max_workers=4) as pool:
        inspections = dict(pool.map(inspect, rows))
    save('google-inspection.json', inspections)
    search = {}
    for label, days_back in [('current', 3), ('previous', 31)]:
        end = day - timedelta(days=days_back)
        start = end - timedelta(days=27)
        block = {'start': str(start), 'end': str(end)}
        for dimensions in [[], ['date'], ['page'], ['query'], ['query', 'page']]:
            key = '-'.join(dimensions) or 'property'
            query = {'startDate': str(start), 'endDate': str(end), 'type': 'web',
                     'dataState': 'final', 'dimensions': dimensions, 'rowLimit': 25000}
            block[key] = api().searchanalytics().query(siteUrl=PROPERTY, body=query).execute(num_retries=2).get('rows', [])
        search[label] = block
    save('google-search.json', search)
    return inspections, search
