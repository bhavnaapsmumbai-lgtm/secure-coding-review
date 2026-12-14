# 06 - Overly Permissive CORS (CWE-346)
- **Severity:** Medium
- **Location:** `vulnerabilities/api/gen_openapi.php:6-10`
- **Detected by:** Semgrep rule `php-permissive-cors`

## Vulnerable code
```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
```

## Why it is a problem
Any website can call this API from a visitor's browser. Combined with the `Authorization` header and state-changing methods (PUT, DELETE), a malicious site could abuse a logged-in user's access.

## Secure fix
```php
$allowed_origins = array( 'https://app.example.com' );
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ( in_array( $origin, $allowed_origins, true ) ) {
    header( "Access-Control-Allow-Origin: $origin" );
    header( "Vary: Origin" );
}
```

## Best practice
Allow only specific trusted origins, never use `*` on endpoints that need authentication, and limit the allowed methods to what is needed.
