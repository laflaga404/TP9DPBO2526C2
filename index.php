<?php
require_once __DIR__ . '/models/TabelKandidat.php';
require_once __DIR__ . '/views/ViewKandidat.php';
require_once __DIR__ . '/presenters/PresenterKandidat.php';

require_once __DIR__ . '/models/TabelLowongan.php';
require_once __DIR__ . '/views/ViewLowongan.php';
require_once __DIR__ . '/presenters/PresenterLowongan.php';

$modelKandidat = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
$viewKandidat = new ViewKandidat();
$presenterKandidat = new PresenterKandidat($modelKandidat, $viewKandidat);

$modelLowongan = new TabelLowongan('localhost', 'mvp_kandidat_db', 'root', '');
$viewLowongan = new ViewLowongan();
$presenterLowongan = new PresenterLowongan($modelLowongan, $viewLowongan);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // CRUD Kandidat
    if ($action === 'tambah') {
        $presenterKandidat->tambahKandidat(
            trim($_POST['nama'] ?? ''),
            trim($_POST['posisi'] ?? ''),
            trim($_POST['domisili'] ?? ''),
            (int)($_POST['skorTes'] ?? 0),
            (int)($_POST['pengalamanTahun'] ?? 0)
        );
    } elseif ($action === 'ubah') {
        $presenterKandidat->ubahKandidat(
            (int)($_POST['id'] ?? 0),
            trim($_POST['nama'] ?? ''),
            trim($_POST['posisi'] ?? ''),
            trim($_POST['domisili'] ?? ''),
            (int)($_POST['skorTes'] ?? 0),
            (int)($_POST['pengalamanTahun'] ?? 0)
        );
    } elseif ($action === 'hapus') {
        $presenterKandidat->hapusKandidat((int)($_POST['id'] ?? 0));
    }

    // CRUD Lowongan
    elseif ($action === 'tambah_lowongan') {
        $presenterLowongan->tambahLowongan(
            trim($_POST['posisi'] ?? ''),
            trim($_POST['departemen'] ?? ''),
            trim($_POST['deskripsi'] ?? ''),
            trim($_POST['kualifikasi'] ?? ''),
            trim($_POST['status'] ?? 'Dibuka'),
            trim($_POST['tanggalTutup'] ?? '')
        );
    } elseif ($action === 'ubah_lowongan') {
        $presenterLowongan->ubahLowongan(
            (int)($_POST['lowonganId'] ?? 0),
            trim($_POST['posisi'] ?? ''),
            trim($_POST['departemen'] ?? ''),
            trim($_POST['deskripsi'] ?? ''),
            trim($_POST['kualifikasi'] ?? ''),
            trim($_POST['status'] ?? 'Dibuka'),
            trim($_POST['tanggalTutup'] ?? '')
        );
    } elseif ($action === 'hapus_lowongan') {
        $presenterLowongan->hapusLowongan((int)($_POST['lowonganId'] ?? 0));
    }

    // Fallback jika action tidak dikenali.
    header('Location: index.php');
    exit();
}

$screen = $_GET['screen'] ?? 'kandidat';

if ($screen === 'lowongan') {
    echo $presenterLowongan->tampilkanLowongan();
} elseif ($screen === 'add_lowongan') {
    echo $presenterLowongan->tampilkanFormLowongan();
} elseif ($screen === 'edit_lowongan' && isset($_GET['id'])) {
    echo $presenterLowongan->tampilkanFormLowongan((int)$_GET['id']);
} elseif ($screen === 'add') {
    echo $presenterKandidat->tampilkanFormKandidat();
} elseif ($screen === 'edit' && isset($_GET['id'])) {
    echo $presenterKandidat->tampilkanFormKandidat((int)$_GET['id']);
} else {
    echo $presenterKandidat->tampilkanKandidat();
}
?>