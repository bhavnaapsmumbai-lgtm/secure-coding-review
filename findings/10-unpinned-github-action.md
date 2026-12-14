# 10 - Unpinned GitHub Action (CWE-1357)
- **Severity:** Low
- **Location:** `.github/workflows/codeql-analysis.yml:37`
- **Detected by:** Semgrep rule `github-actions-mutable-action-tag`

## Vulnerable code
```yaml
uses: actions/checkout@v6.0.2
```

## Why it is a problem
A version tag can be moved to different code. If the action's repository is compromised, the new code runs in your pipeline with your secrets (a supply-chain attack).

## Secure fix
```yaml
uses: actions/checkout@<full-40-character-commit-SHA> # v6.0.2
```

## Best practice
Pin third-party actions to a full commit SHA and use Dependabot to update them.
