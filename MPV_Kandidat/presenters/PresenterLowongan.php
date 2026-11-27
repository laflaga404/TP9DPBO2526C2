<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';
require_once __DIR__ . '/../models/lowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getLowonganId();
        $posisi = htmlspecialchars($lowongan->getPosisi(), ENT_QUOTES, 'UTF-8');
        $departemen = htmlspecialchars($lowongan->getDepartemen(), ENT_QUOTES, 'UTF-8');
        $deskripsi = htmlspecialchars($lowongan->getDeskripsi(), ENT_QUOTES, 'UTF-8');
        $kualifikasi = htmlspecialchars($lowongan->getKualifikasi(), ENT_QUOTES, 'UTF-8');
        $status = htmlspecialchars($lowongan->getStatus(), ENT_QUOTES, 'UTF-8');
        $tanggalTutup = htmlspecialchars($lowongan->getTanggalTutup(), ENT_QUOTES, 'UTF-8');
        $statusClass = $status === 'Dibuka' ? 'status-open' : 'status-closed';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$posisi}</strong></td>
            <td>{$departemen}</td>
            <td class='text-cell'>{$deskripsi}</td>
            <td class='text-cell'>{$kualifikasi}</td>
            <td><span class='status {$statusClass}'>{$status}</span></td>
            <td>{$tanggalTutup}</td>
            <td class='col-actions'>
                <a href='index.php?screen=edit_lowongan&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='action' value='hapus_lowongan'>
                    <input type='hidden' name='lowonganId' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="8" class="empty-state">Belum ada data lowongan. Klik tombol Tambah Lowongan untuk memulai.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }
        return $this->view->renderDaftarLowongan($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $lowonganId = null): string {
        if ($lowonganId !== null) {
            $lowongan = $this->model->getLowonganById($lowonganId);
            if ($lowongan === null) {
                header('Location: index.php?screen=lowongan');
                exit();
            }

            $formData = [
                'lowonganId' => $lowongan->getLowonganId(),
                'posisi' => $lowongan->getPosisi(),
                'departemen' => $lowongan->getDepartemen(),
                'deskripsi' => $lowongan->getDeskripsi(),
                'kualifikasi' => $lowongan->getKualifikasi(),
                'status' => $lowongan->getStatus(),
                'tanggalTutup' => $lowongan->getTanggalTutup(),
            ];
            return $this->view->renderFormLowongan('Ubah Data Lowongan', 'ubah_lowongan', $formData);
        }

        return $this->view->renderFormLowongan('Tambah Lowongan Baru', 'tambah_lowongan', [
            'status' => 'Dibuka'
        ]);
    }

    public function tambahLowongan(
        string $posisi, string $departemen, string $deskripsi,
        string $kualifikasi, string $status, string $tanggalTutup
    ): void {
        $this->model->addLowongan($posisi, $departemen, $deskripsi, $kualifikasi, $status, $tanggalTutup);
        header('Location: index.php?screen=lowongan');
        exit();
    }

    public function ubahLowongan(
        int $lowonganId, string $posisi, string $departemen, string $deskripsi,
        string $kualifikasi, string $status, string $tanggalTutup
    ): void {
        $this->model->updateLowongan($lowonganId, $posisi, $departemen, $deskripsi, $kualifikasi, $status, $tanggalTutup);
        header('Location: index.php?screen=lowongan');
        exit();
    }

    public function hapusLowongan(int $lowonganId): void {
        $this->model->deleteLowongan($lowonganId);
        header('Location: index.php?screen=lowongan');
        exit();
    }
}
?>
