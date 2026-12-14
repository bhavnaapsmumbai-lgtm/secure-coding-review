# False Positives Identified During Manual Review

| Semgrep rule | Location | Why it is not a vulnerability |
|---|---|---|
| tainted-filename | `instructions.php:26` | `$selectedDocId` is checked with `array_key_exists()` against a fixed list, so the user cannot choose an arbitrary file. The tool's SSRF label also does not fit a local file read. |
| tainted-sql-string | `vulnerabilities/bac/source/low.php:22` | `$id = intval(...)` forces an integer before the query, so injection is not possible. |
| eval-detected | `vulnerabilities/javascript/source/high.js:1` | Intentionally obfuscated challenge code, and no user input reaches the `eval`. |
| md5-loose-equality | `login.php:48` | The flagged line only compares a row count. The real issues in this file are findings 04 and 08. |

Reviewing each result against the surrounding code reduced 85 raw findings to 10 confirmed issues.
