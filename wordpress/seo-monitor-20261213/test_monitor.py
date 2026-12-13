import unittest

from funnel_aggregates import SEGMENT_COUNTS, source_totals
from monitor import density_files


class ReportGrouping(unittest.TestCase):
    def test_pdf_sources_remain_separate_from_google(self):
        row = dict.fromkeys(SEGMENT_COUNTS, 0)
        rows = [{**row, 'source': 'google', 'visits': 5},
                {**row, 'source': 'sk2_datasheet', 'visits': 2, 'intents': 3, 'received_inquiries': 2, 'pending_review': 1},
                {**row, 'source': 'sk2_sop', 'visits': 1},
                {**row, 'source': 'other', 'visits': 9}]
        grouped = source_totals(rows)
        self.assertEqual(grouped['google']['visits'], 5)
        self.assertEqual(grouped['sk2_datasheet']['reviewed_inquiries'], 1)
        self.assertEqual(grouped['sk2_sop']['visits'], 1)
        self.assertEqual(grouped['sk2_sop']['intents'], 0)

    def test_aliases_and_editions_group_by_exact_pdf_name(self):
        datasheet = 'sk-2n01g-shale-density-meter-technical-datasheet.pdf'
        sop = 'sk-2n01g-shale-density-meter-operating-sop.pdf'
        paths = ['downloads/' + datasheet,
                 'wp-content/uploads/cml/71ff09133eb6fc1e/' + datasheet,
                 'wp-content/uploads/cml/c480d2ab9fe4b946/' + datasheet,
                 'wp-content/uploads/2026/11/' + datasheet,
                 'wp-content/uploads/cml/cb0dd0ce5b5ab6d8/' + sop,
                 'wp-content/uploads/cml/5ae0ed4f9dbb6738/' + sop,
                 'downloads/' + sop.replace('.pdf', '-zh.pdf')]
        rows = [{'keys': ['https://www.chinamudlogging.com/' + p], 'clicks': 1, 'impressions': 3} for p in paths]
        result = density_files(rows)
        self.assertEqual(result[datasheet]['clicks'], 4)
        self.assertEqual(result[sop]['impressions'], 6)
        self.assertEqual(result[sop.replace('.pdf', '-zh.pdf')]['clicks'], 1)


if __name__ == '__main__':
    unittest.main()
