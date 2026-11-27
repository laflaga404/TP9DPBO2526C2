<?php
/**
 * Kontrak untuk Strict Passive View pada modul Lowongan.
 * View hanya membaca template dan mengganti placeholder.
 */
interface KontrakViewLowongan {
    public function renderDaftarLowongan(string $tableRowsHtml, int $totalData): string;
    public function renderFormLowongan(string $title, string $action, array $formData = []): string;
}
?>