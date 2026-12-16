<?php
$id = $_GET['id'];
eval('?>' . file_get_contents("vulnerabilities/{$id}/help/help.php") . '<?php ');
