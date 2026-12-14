# 02 - OS Command Injection (CWE-78)
- **Severity:** Critical
- **Location:** `vulnerabilities/api/src/HealthController.php:88`
- **Detected by:** Semgrep rule `tainted-exec`, confirmed manually

## Vulnerable code
```php
$target = $input['target'];
exec ("ping -c 4 " . $target, $output, $ret_var);
```

## Why it is exploitable
`target` comes from the JSON request body and is appended to a shell command. Sending `8.8.8.8; cat /etc/passwd` runs a second command on the server.

## Secure fix
```php
$target = $input['target'];
if ( !filter_var( $target, FILTER_VALIDATE_IP ) &&
     !filter_var( $target, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME ) ) {
    $response['status_code_header'] = 'HTTP/1.1 400 Bad Request';
    $response['body'] = json_encode( array( "status" => "Invalid target" ) );
    return $response;
}
exec( "ping -c 4 " . escapeshellarg( $target ), $output, $ret_var );
```

## Best practice
Validate against a strict allow-list first, escape arguments as a second layer, and avoid shell calls where a library function exists.
