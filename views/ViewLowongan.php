<?php
require_once __DIR__ . '/KontrakViewLowongan.php';

class ViewLowongan implements KontrakViewLowongan {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/lowongan_skin.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/lowongan_form.html';
    }

    public function renderDaftarLowongan(string $tableRowsHtml, int $totalData): string {
        $template = file_get_contents($this->skinPath);
        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];
        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderFormLowongan(string $title, string $action, array $formData = []): string {
        $template = file_get_contents($this->formPath);
        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}' => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}' => htmlspecialchars((string)($formData['lowonganId'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{POSISI}}' => htmlspecialchars($formData['posisi'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{DEPARTEMEN}}' => htmlspecialchars($formData['departemen'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{DESKRIPSI}}' => htmlspecialchars($formData['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{KUALIFIKASI}}' => htmlspecialchars($formData['kualifikasi'] ?? '', ENT_QUOTES, 'UTF-8'),
            '{{STATUS_DIBUKA}}' => (($formData['status'] ?? 'Dibuka') === 'Dibuka') ? 'selected' : '',
            '{{STATUS_DITUTUP}}' => (($formData['status'] ?? '') === 'Ditutup') ? 'selected' : '',
            '{{TANGGAL_TUTUP}}' => htmlspecialchars($formData['tanggalTutup'] ?? '', ENT_QUOTES, 'UTF-8'),
        ];
        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>