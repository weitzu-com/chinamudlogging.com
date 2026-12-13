"""Measure public HTML and sitemap evidence without submitting forms."""
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
import subprocess
from urllib.parse import urldefrag, urljoin, urlsplit
from xml.etree import ElementTree

HOST = 'https://www.chinamudlogging.com'
ENTRY_PATHS = ('/applications/', '/services/', '/product/',
               '/zh/applications-zh/', '/zh/services-zh/', '/zh/product-zh/')
NS = {'s': 'http://www.sitemaps.org/schemas/sitemap/0.9'}


def fetch(url):
    result = subprocess.run(['curl', '--silent', '--show-error', '--location', '--compressed',
                             '--proto', '=https', '--proto-redir', '=https', '--max-redirs', '3',
                             '--max-time', '25', '--retry', '1', '--write-out',
                             '\n%{http_code} %{url_effective}', url], capture_output=True)
    body, _, metadata = result.stdout.rpartition(b'\n')
    status, _, final = metadata.decode(errors='replace').partition(' ')
    if result.returncode:
        return 0, url, ''
    return int(status), final, body.decode('utf-8', errors='replace')


class Page(HTMLParser):
    def __init__(self, base):
        super().__init__()
        self.base = base
        self.canonical = []
        self.alternates = {}
        self.links = set()
        self.robots = []

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        href = attrs.get('href')
        if tag == 'meta' and attrs.get('name', '').lower() in ('robots', 'googlebot'):
            self.robots.append(attrs.get('content', ''))
        if not href:
            return
        dest = urldefrag(urljoin(self.base, href))[0]
        if tag == 'link':
            rel = attrs.get('rel', '').lower().split()
            if 'canonical' in rel:
                self.canonical.append(dest)
            if 'alternate' in rel and 'hreflang' in attrs:
                self.alternates[attrs['hreflang'].lower()] = dest
        if tag == 'a' and urlsplit(dest).netloc == urlsplit(HOST).netloc:
            self.links.add(dest)


def get_page(url):
    status, final, body = fetch(url)
    page = Page(final)
    if status == 200:
        page.feed(body)
    return url, {'status': status, 'final_url': final, 'canonical': page.canonical,
                 'alternates': page.alternates, 'robots': page.robots, 'links': sorted(page.links)}


def xml_locations(url, element):
    status, _, body = fetch(url)
    if status != 200:
        return [], str(status)
    try:
        xml = ElementTree.fromstring(body)
        if xml.tag != '{' + NS['s'] + '}' + ('sitemapindex' if element == 'sitemap' else 'urlset'):
            return [], 'invalid root'
        return [node.text.strip() for node in xml.findall(f's:{element}/s:loc', NS)], ''
    except ElementTree.ParseError:
        return [], 'invalid XML'


def collect(rows, save):
    urls = [row['url'] for row in rows] + [HOST + p for p in ENTRY_PATHS]
    with ThreadPoolExecutor(max_workers=4) as pool:
        pages = dict(pool.map(get_page, urls))
    save('live-pages.json', pages)
    index = HOST + '/sitemap_index.xml'
    children, error = xml_locations(index, 'sitemap')
    failures = {index: error} if error else {}
    inventory = {}
    for url in children:
        if not url.startswith(HOST + '/'):
            failures[url] = 'unexpected sitemap host'
            continue
        entries, error = xml_locations(url, 'url')
        if error:
            failures[url] = error
        else:
            inventory[url] = entries
    sitemap = {'index': index, 'children': inventory, 'errors': failures}
    save('live-sitemaps.json', sitemap)
    return pages, sitemap
