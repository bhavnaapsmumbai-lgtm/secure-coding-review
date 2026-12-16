<?php
$input = (array) json_decode(file_get_contents('php://input'), TRUE);
$target = $input['target'];
exec("ping -c 4 " . $target, $output, $ret_var);
