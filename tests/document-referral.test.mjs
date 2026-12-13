import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import test from 'node:test';
import {runInNewContext} from 'node:vm';

const client = readFileSync(new URL('../wordpress/plugin/cml-core/funnel.js', import.meta.url), 'utf8');
const product = 'https://www.chinamudlogging.com/product/shale-density-meter-for-mud-logging-unit/';

test('the WordPress client sends only the document source for a new matching product visit', () => {
  for (const [url, source] of [
    [product + '#sk2-datasheet', 'sk2_datasheet'],
    [product + '#sk2-sop', 'sk2_sop'],
    [product + '#other', 'direct'],
    ['https://www.chinamudlogging.com/#sk2-sop', 'direct'],
  ]) {
    const location = new URL(url);
    const requests = [];
    runInNewContext(client, {
      window: {location}, location, navigator: {}, URLSearchParams, AbortSignal,
      document: {referrer: '', querySelector: () => null, addEventListener() {}},
      localStorage: {getItem: () => null}, sessionStorage: {getItem: () => null},
      fetch: async (endpoint, options) => {
        requests.push([endpoint, JSON.parse(options.body)]);
        return {ok: false};
      },
    });
    assert.deepEqual(requests, [['https://chinamudlogging-funnel.kenny-bd6.workers.dev/api/funnel/session', {
      path: location.pathname, source,
    }]]);
  }
});
