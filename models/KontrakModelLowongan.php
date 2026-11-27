<?php
interface KontrakModelLowongan {
    /** @return Lowongan[] */
    public function getAllLowongan(): array;

    public function getLowonganById(int $lowonganId): ?Lowongan;

    public function addLowongan(
        string $posisi,
        string $departemen,
        string $deskripsi,
        string $kualifikasi,
        string $status,
        string $tanggalTutup
    ): void;

    public function updateLowongan(
        int $lowonganId,
        string $posisi,
        string $departemen,
        string $deskripsi,
        string $kualifikasi,
        string $status,
        string $tanggalTutup
    ): void;

    public function deleteLowongan(int $lowonganId): void;
}
?>