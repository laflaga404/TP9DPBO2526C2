<?php
class Lowongan {
    private ?int $lowonganId;
    private string $posisi;
    private string $departemen;
    private string $deskripsi;
    private string $kualifikasi;
    private string $status;
    private string $tanggalTutup;

    public function __construct(
        ?int $lowonganId,
        string $posisi,
        string $departemen,
        string $deskripsi,
        string $kualifikasi,
        string $status,
        string $tanggalTutup
    ) {
        $this->lowonganId = $lowonganId;
        $this->posisi = $posisi;
        $this->departemen = $departemen;
        $this->deskripsi = $deskripsi;
        $this->kualifikasi = $kualifikasi;
        $this->status = $status;
        $this->tanggalTutup = $tanggalTutup;
    }

    public function getLowonganId(): ?int { return $this->lowonganId; }
    public function getPosisi(): string { return $this->posisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getDeskripsi(): string { return $this->deskripsi; }
    public function getKualifikasi(): string { return $this->kualifikasi; }
    public function getStatus(): string { return $this->status; }
    public function getTanggalTutup(): string { return $this->tanggalTutup; }

    public function setPosisi(string $posisi): void { $this->posisi = $posisi; }
    public function setDepartemen(string $departemen): void { $this->departemen = $departemen; }
    public function setDeskripsi(string $deskripsi): void { $this->deskripsi = $deskripsi; }
    public function setKualifikasi(string $kualifikasi): void { $this->kualifikasi = $kualifikasi; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function setTanggalTutup(string $tanggalTutup): void { $this->tanggalTutup = $tanggalTutup; }
}
?>