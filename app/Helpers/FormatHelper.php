<?php

if (!function_exists('statusLabel')) {
    function statusLabel($status)
    {
        return match($status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'diterima' => 'Diterima',
            'disposisi' => 'Disposisi',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
            default => 'Tidak Diketahui',
        };
    }
}

if (!function_exists('statusBadgeColor')) {
    function statusBadgeColor($status)
    {
        return match($status) {
            'menunggu' => 'secondary',
            'diproses' => 'warning',
            'diterima' => 'success',
            'disposisi' => 'primary',
            'selesai' => 'dark',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }
}

if (!function_exists('prioritasLabel')) {
    function prioritasLabel($prioritas)
    {
        return match($prioritas) {
            'biasa' => 'Biasa',
            'penting' => 'Penting',
            'sangat penting' => 'Sangat Penting',
            default => 'Biasa',
        };
    }
}

if (!function_exists('roleLabel')) {
    function roleLabel($role)
    {
        return match($role) {
            'admin' => 'Administrator',
            'petugas' => 'Petugas',
            'bupati' => 'Bupati',
            default => 'Tidak Diketahui',
        };
    }
}

if (!function_exists('formatFileSize')) {
    function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}

if (!function_exists('getFileIcon')) {
    function getFileIcon($fileType)
    {
        return match(strtolower($fileType)) {
            'pdf' => 'fa-file-pdf',
            'doc', 'docx' => 'fa-file-word',
            'jpg', 'jpeg', 'png' => 'fa-file-image',
            default => 'fa-file',
        };
    }
}
