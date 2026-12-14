# 05 - Reflected Cross-Site Scripting (CWE-79)
- **Severity:** Medium
- **Location:** `vulnerabilities/sqli/source/low.php:20`
- **Detected by:** Manual review (Semgrep did not flag it)

## Vulnerable code
```php
$html .= "<pre>ID: {$id}<br />First name: {$first}<br />Surname: {$last}</pre>";
```

## Why it is exploitable
`$id` is the raw request parameter and is printed into the HTML page. An `id` value containing `<script>` runs JavaScript in the victim's browser.

## Secure fix
```php
$safe_id = htmlspecialchars( $id, ENT_QUOTES, 'UTF-8' );
$html .= "<pre>ID: {$safe_id}<br />First name: {$first}<br />Surname: {$last}</pre>";
```

## Best practice
Encode all output for its context, add a Content-Security-Policy header, and validate input types.
