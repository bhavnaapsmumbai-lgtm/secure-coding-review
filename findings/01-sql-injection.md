# 01 - SQL Injection (CWE-89)
- **Severity:** Critical
- **Location:** `vulnerabilities/sqli/source/low.php:5-10`
- **Detected by:** Semgrep rule `tainted-sql-string`, confirmed manually

## Vulnerable code
```php
$id = $_REQUEST[ 'id' ];
$query = "SELECT first_name, last_name FROM users WHERE user_id = '$id';";
```

## Why it is exploitable
User input goes straight into the SQL string with no validation or escaping. An input such as `1' OR '1'='1` changes the query logic and dumps every user. `UNION SELECT` payloads can read other tables, such as password hashes.

## Secure fix (parameterized query, as in the project's own `impossible.php`)
```php
if ( is_numeric( $id ) ) {
    $id = intval( $id );
    $data = $db->prepare( 'SELECT first_name, last_name FROM users WHERE user_id = (:id) LIMIT 1;' );
    $data->bindParam( ':id', $id, PDO::PARAM_INT );
    $data->execute();
}
```

## Best practice
Use prepared statements for every query, validate input type, and give the database account least privilege.
