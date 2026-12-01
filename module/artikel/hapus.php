<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metode tidak diizinkan';
    return;
}

$db = new Database('latihan_oop');

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $db->delete('artikel', 'id', $id);
}

header('Location: ' . $baseUrl . '/index.php?page=artikel/index');
exit;
