<?php
$id = $_REQUEST['id'];
if (is_numeric($id)) {
    $id = intval($id);
    $data = $db->prepare('SELECT first_name, last_name FROM users WHERE user_id = (:id) LIMIT 1;');
    $data->bindParam(':id', $id, PDO::PARAM_INT);
    $data->execute();
}
