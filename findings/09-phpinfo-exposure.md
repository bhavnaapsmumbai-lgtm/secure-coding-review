# 09 - Information Exposure via phpinfo() (CWE-200)
- **Severity:** Low
- **Location:** `phpinfo.php:8`
- **Detected by:** Semgrep rule `phpinfo-use`

## Vulnerable code
```php
dvwaPageStartup( array( 'authenticated') );
phpinfo();
```

## Why it is a problem
`phpinfo()` prints the PHP version, loaded modules, server paths and environment details. Login is required, which lowers the risk, but any authenticated user can still see this data.

## Secure fix
Remove the file from production. If it is needed for debugging, restrict it to administrators or localhost:
```php
if ( $_SERVER['REMOTE_ADDR'] !== '127.0.0.1' ) { http_response_code( 403 ); exit; }
```
Also set `expose_php = Off` in `php.ini`.

## Best practice
Never leave diagnostic pages enabled on production systems.
