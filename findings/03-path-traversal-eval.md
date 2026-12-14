# 03 - Path Traversal leading to Eval Injection (CWE-22 / CWE-95)
- **Severity:** High
- **Location:** `vulnerabilities/view_help.php:12-22`
- **Detected by:** Semgrep rule `eval-use` (labelled CWE-78 by the tool; reclassified after manual review)

## Vulnerable code
```php
$id = $_GET[ 'id' ];
$locale = $_GET[ 'locale' ];
eval( '?>' . file_get_contents( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.php" ) . '<?php ' );
```

## Why it is exploitable
`id` and `locale` are used in a file path without validation, so `../` sequences can point to other files. The contents are then run with `eval()`, so any attacker-controlled PHP file on the server gets executed.

## Secure fix
```php
$allowed_locales = array( 'en', 'fr', 'zh' );
if ( !preg_match( '/^[a-z_]+$/', $id ) ||
     !in_array( $locale, $allowed_locales, true ) ) {
    die( 'Invalid request' );
}
$file = DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help." . ( $locale == 'en' ? '' : $locale . '.' ) . 'php';
if ( is_file( $file ) ) { include $file; }
```

## Best practice
Never pass file contents to `eval()`. Allow-list path components, and use `realpath()` to confirm the file stays inside the intended folder.
