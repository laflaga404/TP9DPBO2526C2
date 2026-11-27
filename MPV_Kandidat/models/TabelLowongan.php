<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelLowongan.php';
require_once __DIR__ . '/lowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {
    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['lowonganId'],
            $row['posisi'],
            $row['departemen'],
            $row['deskripsi'],
            $row['kualifikasi'],
            $row['status'],
            $row['tanggalTutup']
        );
    }

    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY tanggalTutup ASC, lowonganId DESC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $lowonganId): ?Lowongan {
        $query = "SELECT * FROM lowongan WHERE lowonganId = :lowonganId LIMIT 1";
        $this->executeQuery($query, [':lowonganId' => $lowonganId]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(
        string $posisi,
        string $departemen,
        string $deskripsi,
        string $kualifikasi,
        string $status,
        string $tanggalTutup
    ): void {
        $query = "INSERT INTO lowongan
            (posisi, departemen, deskripsi, kualifikasi, status, tanggalTutup)
            VALUES
            (:posisi, :departemen, :deskripsi, :kualifikasi, :status, :tanggalTutup)";

        $this->executeQuery($query, [
            ':posisi' => $posisi,
            ':departemen' => $departemen,
            ':deskripsi' => $deskripsi,
            ':kualifikasi' => $kualifikasi,
            ':status' => $status,
            ':tanggalTutup' => $tanggalTutup,
        ]);
    }

    public function updateLowongan(
        int $lowonganId,
        string $posisi,
        string $departemen,
        string $deskripsi,
        string $kualifikasi,
        string $status,
        string $tanggalTutup
    ): void {
        $query = "UPDATE lowongan
            SET posisi = :posisi,
                departemen = :departemen,
                deskripsi = :deskripsi,
                kualifikasi = :kualifikasi,
                status = :status,
                tanggalTutup = :tanggalTutup
            WHERE lowonganId = :lowonganId";

        $this->executeQuery($query, [
            ':lowonganId' => $lowonganId,
            ':posisi' => $posisi,
            ':departemen' => $departemen,
            ':deskripsi' => $deskripsi,
            ':kualifikasi' => $kualifikasi,
            ':status' => $status,
            ':tanggalTutup' => $tanggalTutup,
        ]);
    }

    public function deleteLowongan(int $lowonganId): void {
        $query = "DELETE FROM lowongan WHERE lowonganId = :lowonganId";
        $this->executeQuery($query, [':lowonganId' => $lowonganId]);
    }
}
?>