
<?php
declare(strict_types=1);
ob_start();

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

$baseUrl = rtrim(
    str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),
    '/'
);

if ($baseUrl === '/') {
    $baseUrl = '';
}

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($baseUrl !== '' && str_starts_with($requestPath, $baseUrl)) {
    $requestPath = substr($requestPath, strlen($baseUrl));
}

$path = trim($requestPath, '/');

if ($path === '' || $path === 'index.php') {
    $route = $_GET['page'] ?? 'dashboard';
} else {
    $route = $path;
}

$routes = [
    'dashboard' => ['file' => __DIR__ . '/views/dashboard.php', 'title' => 'Dashboard'],

    'user/list' => ['file' => __DIR__ . '/modules/user/list.php', 'title' => 'Data Barang'],
    'user/add' => ['file' => __DIR__ . '/modules/user/add.php', 'title' => 'Tambah Barang'],
    'user/edit' => ['file' => __DIR__ . '/modules/user/edit.php', 'title' => 'Ubah Barang'],
    'user/delete' => ['file' => __DIR__ . '/modules/user/delete.php', 'title' => 'Hapus Barang'],

    'artikel/index' => ['file' => __DIR__ . '/module/artikel/index.php', 'title' => 'Daftar Artikel'],
    'artikel/tambah' => ['file' => __DIR__ . '/module/artikel/tambah.php', 'title' => 'Tambah Artikel'],
    'artikel/ubah' => ['file' => __DIR__ . '/module/artikel/ubah.php', 'title' => 'Ubah Artikel'],
    'artikel/hapus' => ['file' => __DIR__ . '/module/artikel/hapus.php', 'title' => 'Hapus Artikel'],

    'kategori/index' => ['file' => __DIR__ . '/module/kategori/index.php', 'title' => 'Daftar Kategori'],
    'kategori/tambah' => ['file' => __DIR__ . '/module/kategori/tambah.php', 'title' => 'Tambah Kategori'],
    'kategori/ubah' => ['file' => __DIR__ . '/module/kategori/ubah.php', 'title' => 'Ubah Kategori'],
    'kategori/hapus' => ['file' => __DIR__ . '/module/kategori/hapus.php', 'title' => 'Hapus Kategori'],
];

$pageTitle = $routes[$route]['title'] ?? '404 - Halaman tidak ditemukan';

require __DIR__ . '/template/header.php';

if (isset($routes[$route])) {
    require $routes[$route]['file'];
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}

require __DIR__ . '/template/footer.php';
