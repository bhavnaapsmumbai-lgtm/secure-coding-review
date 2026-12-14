# 08 - Database Error Disclosure (CWE-209)
- **Severity:** Low
- **Location:** `login.php:47`
- **Detected by:** Manual review

## Vulnerable code
```php
$result = @mysqli_query( $conn, $query ) or die( '<pre>' . mysqli_error( $conn ) . '</pre>' );
```

## Why it is a problem
Raw MySQL errors are shown to the user. They reveal table names, query structure and database details, which help an attacker refine SQL injection attempts.

## Secure fix
```php
$result = mysqli_query( $conn, $query );
if ( !$result ) {
    error_log( 'DB error: ' . mysqli_error( $conn ) );
    dvwaMessagePush( 'Login failed. Please try again later.' );
    dvwaRedirect( 'login.php' );
    exit;
}
```

## Best practice
Log detailed errors on the server and show users only a generic message.
