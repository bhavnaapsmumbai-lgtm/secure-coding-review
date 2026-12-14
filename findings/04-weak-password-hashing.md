# 04 - Weak Password Hashing (CWE-328)
- **Severity:** High
- **Location:** `login.php:27` (the rule `md5-loose-equality` flagged line 48, which only compares a row count, so that match is a false positive)
- **Detected by:** Manual review of the code around the Semgrep hit

## Vulnerable code
```php
$pass = md5( $pass );
$query = "SELECT * FROM `users` WHERE user='$user' AND password='$pass';";
```

## Why it is a problem
MD5 is fast and unsalted, so leaked hashes can be cracked in seconds with rainbow tables or GPUs. Identical passwords also produce identical hashes. The query is built by string concatenation, with escaping as the only defense.

## Secure fix
```php
// On registration
$hash = password_hash( $password, PASSWORD_DEFAULT );

// On login
$stmt = $db->prepare( 'SELECT password FROM users WHERE user = :user LIMIT 1' );
$stmt->execute( array( ':user' => $user ) );
$row = $stmt->fetch();
if ( $row && password_verify( $password, $row['password'] ) ) { /* login ok */ }
```

## Best practice
Use bcrypt or Argon2 via `password_hash()`, which salts automatically, and use prepared statements for the lookup.
