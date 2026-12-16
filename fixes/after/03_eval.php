<?php
$id = $_GET['id'];
$allowed = array('sqli', 'xss_r', 'xss_s', 'upload');
if (!in_array($id, $allowed, true)) {
    exit('Invalid request');
}
include "vulnerabilities/{$id}/help/help.php";
