# 07 - Shell Injection in CI Workflow (CWE-78)
- **Severity:** Medium
- **Location:** `.github/workflows/docker-image.yml:29-33`
- **Detected by:** Semgrep rule `run-shell-injection`

## Vulnerable code
```yaml
run: |
  IMAGE_ID=ghcr.io/${{ github.repository_owner }}/dvwa
  VERSION=$(echo "${{ github.ref }}" | sed -e 's,.*/\(.*\),\1,')
```

## Why it is a problem
`${{ ... }}` values are pasted into the script text before the shell runs. Values such as branch names or tag names can contain shell syntax, so a crafted name could run commands inside the workflow, which has access to `GITHUB_TOKEN`.

## Secure fix
```yaml
env:
  OWNER: ${{ github.repository_owner }}
  REF: ${{ github.ref }}
run: |
  IMAGE_ID=ghcr.io/${OWNER}/dvwa
  IMAGE_ID=$(echo "$IMAGE_ID" | tr '[A-Z]' '[a-z]')
  VERSION=$(echo "$REF" | sed -e 's,.*/\(.*\),\1,')
```

## Best practice
Pass GitHub context values through environment variables and quote them in the script. Do not insert them directly into `run:` blocks.
