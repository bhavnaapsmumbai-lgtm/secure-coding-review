# Secure Coding Review: DVWA

Task 3 of the cybersecurity internship: audit an application for security vulnerabilities, recommend fixes and document the findings.

## Scope
- **Target:** Damn Vulnerable Web Application (DVWA), PHP, in `target-dvwa/`. It is an intentionally vulnerable project used for training.
- **Languages reviewed:** PHP, JavaScript, GitHub Actions YAML

## Methodology
1. **Static analysis:** Semgrep OSS (`semgrep --config auto`) scanned 238 files and produced 85 findings (`reports/semgrep-output.json`).
2. **Grouping:** findings were grouped by rule to remove repeats across DVWA's low/medium/high/impossible levels.
3. **Manual review:** each shortlisted finding was checked against the surrounding code to confirm it, reclassify it or reject it as a false positive.
4. **Remediation:** each confirmed issue has a secure code fix and a best-practice recommendation.

## Results
| # | Finding | CWE | Severity |
|---|---|---|---|
| 01 | [SQL injection](findings/01-sql-injection.md) | 89 | Critical |
| 02 | [OS command injection](findings/02-os-command-injection.md) | 78 | Critical |
| 03 | [Path traversal leading to eval](findings/03-path-traversal-eval.md) | 22 / 95 | High |
| 04 | [Weak password hashing](findings/04-weak-password-hashing.md) | 328 | High |
| 05 | [Reflected XSS](findings/05-reflected-xss.md) | 79 | Medium |
| 06 | [Permissive CORS](findings/06-permissive-cors.md) | 346 | Medium |
| 07 | [CI shell injection](findings/07-ci-shell-injection.md) | 78 | Medium |
| 08 | [DB error disclosure](findings/08-error-disclosure.md) | 209 | Low |
| 09 | [phpinfo exposure](findings/09-phpinfo-exposure.md) | 200 | Low |
| 10 | [Unpinned GitHub Action](findings/10-unpinned-github-action.md) | 1357 | Low |

Findings 04, 05 and 08 were identified by manual review. [False positives](findings/00-false-positives.md) are documented separately.

## Repository layout
- `findings/`: one write-up per vulnerability, with fix
- `reports/`: raw Semgrep output, summaries and code snippets
- `target-dvwa/`: the audited source code

## Key recommendations
- Use prepared statements for all database queries.
- Validate input against allow-lists and encode all output.
- Never pass user input to shell commands or `eval()`.
- Hash passwords with bcrypt or Argon2.
- Restrict CORS origins and pin CI actions to commit SHAs.

## Fix Verification (Re-scan)
To confirm the remediations work, vulnerable code for findings 01-03 was saved in `fixes/before/`, the fixed version in `fixes/after/`, and both were scanned with the same Semgrep configuration.

| Semgrep rule | Before | After |
|---|---|---|
| tainted-sql-string | Detected | Resolved |
| tainted-exec | Detected | Resolved |
| eval-use | Detected | Resolved |
| tainted-filename | Detected | Resolved |
| exec-use | Detected | Remains (informational) |

**Result: 5 findings reduced to 1.** All four findings about untrusted input reaching a dangerous function were resolved. The remaining `exec-use` rule flags any call to `exec()`, even when the input is validated and escaped with `escapeshellarg()`. It is an advisory to prefer a library function over a shell call, not an exploitable flaw.

Raw output: `reports/rescan-before.txt` and `reports/rescan-after.txt`

![Re-scan results](screenshots/rescan-before-after.png)
