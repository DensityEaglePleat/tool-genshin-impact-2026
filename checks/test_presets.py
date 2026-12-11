import sys
import unittest
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "src"))
from tool_genshin_impact_2026.presets import PRESETS, names


class PresetTests(unittest.TestCase):
    def test_names(self):
        self.assertEqual(names(), ['Map Scanner', 'Daily Commission', 'Artifact Builder'])

    def test_notes_are_text(self):
        for note in PRESETS.values():
            self.assertIsInstance(note, str)
            self.assertTrue(note.strip())


if __name__ == "__main__":
    unittest.main()
# szc2-f03c
