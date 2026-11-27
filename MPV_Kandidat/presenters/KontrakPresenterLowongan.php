<?php
interface KontrakPresenterLowongan {
    public function tampilkanLowongan(): string;
    public function tampilkanFormLowongan(?int $lowonganId = null): string;
    public function tambahLowongan(
        string $posisi, string $departemen, string $deskripsi,
        string $kualifikasi, string $status, string $tanggalTutup
    ): void;
    public function ubahLowongan(
        int $lowonganId, string $posisi, string $departemen, string $deskripsi,
        string $kualifikasi, string $status, string $tanggalTutup
    ): void;
    public function hapusLowongan(int $lowonganId): void;
}
?>