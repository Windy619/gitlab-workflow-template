import filecmp
import os
import unittest

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))


class RepositoryTemplatesTest(unittest.TestCase):
    def test_applied_copies_match_their_source(self):
        for folder in ("issue_templates", "merge_request_templates"):
            source = os.path.join(ROOT, folder)
            applied = os.path.join(ROOT, ".gitlab", folder)
            with self.subTest(folder=folder):
                self.assertEqual(sorted(os.listdir(source)), sorted(os.listdir(applied)))
                for name in os.listdir(source):
                    self.assertTrue(
                        filecmp.cmp(os.path.join(source, name), os.path.join(applied, name), shallow=False),
                        f".gitlab/{folder}/{name} diffère de {folder}/{name}",
                    )


if __name__ == "__main__":
    unittest.main()
