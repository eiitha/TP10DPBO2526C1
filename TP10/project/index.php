<?php
declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/Models/PerpustakaanModel.php';
require_once __DIR__ . '/ViewModels/PerpustakaanViewModel.php';

$entity = (string)($_POST['entity'] ?? $_GET['entity'] ?? 'anggota');
if (!isset(PerpustakaanModel::TABLES[$entity])) $entity = 'anggota';
$viewModel = null;
$notice = null;
$error = null;

try {
    $model = new PerpustakaanModel(Database::connect());
    $viewModel = new PerpustakaanViewModel($model);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $notice = $viewModel->handle($entity, $_POST);
        header('Location: ?entity=' . rawurlencode($entity) . '&notice=' . rawurlencode((string)$notice));
        exit;
    }
    if (isset($_GET['notice'])) $notice = (string)$_GET['notice'];
} catch (InvalidArgumentException $exception) {
    $error = $exception->getMessage();
} catch (PDOException $exception) {
    $error = str_contains($exception->getMessage(), '23000')
        ? 'Data ini masih digunakan oleh transaksi lain. Hapus atau ubah data terkait terlebih dahulu.'
        : 'Basis data belum siap. Pastikan MySQL aktif dan file database/perpustakaan.sql sudah diimpor.';
} catch (Throwable $exception) {
    $error = 'Terjadi kendala saat memproses permintaan. Periksa konfigurasi dan data yang dimasukkan.';
}

if ($viewModel !== null) {
    try {
        echo $viewModel->render($entity, $_GET, $notice, $error);
    } catch (PDOException $exception) {
        http_response_code(500);
        echo '<main style="font:16px system-ui;max-width:720px;margin:12vh auto;padding:24px"><h1>Basis data belum siap</h1><p>Aktifkan MySQL, impor <code>database/perpustakaan.sql</code>, lalu muat ulang halaman.</p></main>';
    }
} else {
    http_response_code(500);
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Ruang Baca</title><link rel="stylesheet" href="assets/style.css"><body><main class="setup-error"><span class="eyebrow">RUANG BACA</span><h1>Basis data belum tersambung</h1><p>' . PerpustakaanViewModel::escape($error ?? 'Periksa konfigurasi koneksi database.') . '</p><p>Pastikan MySQL aktif dan impor file <code>project/database/perpustakaan.sql</code>.</p></main></body></html>';
}
