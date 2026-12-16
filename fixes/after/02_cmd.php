<?php
$input = (array) json_decode(file_get_contents('php://input'), TRUE);
$target = $input['target'];
if (!filter_var($target, FILTER_VALIDATE_IP) && !filter_var($target, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
    http_response_code(400);
    exit('Invalid target');
}
exec("ping -c 4 " . escapeshellarg($target), $output, $ret_var);
