<?php

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl(?string $d): string
    {
        return $d ? date('d M Y', strtotime($d)) : '-';
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $s): string
    {
        $map = [
            'pending' => 'warning', 'paid' => 'success', 'expired' => 'secondary', 'cancelled' => 'dark',
            'refunded' => 'info', 'valid' => 'success', 'used' => 'secondary', 'published' => 'success',
            'draft' => 'warning', 'archived' => 'dark', 'active' => 'success', 'inactive' => 'secondary',
        ];

        return '<span class="badge text-bg-' . ($map[$s] ?? 'light') . '">' . esc(ucfirst($s)) . '</span>';
    }
}
