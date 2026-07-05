<?php

if (!function_exists('hitung_diskon')) {
    /**
     * Hitung diskon berdasarkan total pembelian (rupiah)
     * * @param int $totalHarga
     * @return int Nilai diskon dalam bentuk Rupiah
     */
    function hitung_diskon($totalHarga)
    {
        $persenDiskon = 0;

        if ($totalHarga >= 50000000) {
            $persenDiskon = 0.15; // 15%
        } elseif ($totalHarga >= 30000000) {
            $persenDiskon = 0.10; // 10%
        } elseif ($totalHarga >= 10000000) {
            $persenDiskon = 0.05; // 5%
        } else {
            $persenDiskon = 0;    // 0%
        }

        return $totalHarga * $persenDiskon;
    }
}

if (!function_exists('get_persen_diskon')) {
    /**
     * Helper tambahan untuk mendapatkan label persentase (berguna untuk View)
     */
    function get_persen_diskon($totalHarga)
    {
        if ($totalHarga >= 50000000) return '15%';
        if ($totalHarga >= 30000000) return '10%';
        if ($totalHarga >= 10000000) return '5%';
        return '0%';
    }
}