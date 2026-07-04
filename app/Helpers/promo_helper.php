<?php

if (!function_exists('hitung_biaya_jasa')) {
    function hitung_biaya_jasa($total_harga) {
        // Jika total harga <= 10.000.000 dikenakan tarif 1%, jika > 10.000.000 dikenakan 2%
        if ($total_harga <= 10000000) {
            return $total_harga * 0.01;
        } else {
            return $total_harga * 0.02;
        }
    }
}

if (!function_exists('hitung_diskon_voucher')) {
    function hitung_diskon_voucher($total_harga, $voucher_code) {
        $persen = 0;
        $code = strtoupper(trim($voucher_code));
        
        switch ($code) {
            case 'PROMO2025':
                $persen = 10;
                break;
            case 'PROMO2026':
                $persen = 15;
                break;
            case 'AKHIRTAHUN':
                $persen = 25;
                break;
            default:
                $persen = 0;
                break;
        }
        
        return [
            'persen' => $persen,
            'nilai_diskon' => ($persen / 100) * $total_harga
        ];
    }
}

if (!function_exists('hitung_free_mouse')) {
    function hitung_free_mouse($total_harga) {
        // Mendapat Free Mouse senilai Rp 150.000 jika total belanja >= Rp 15.000.000
        if ($total_harga >= 15000000) {
            return 1500000; // Senilai Rp 150.000 (Catatan soal tertulis Rp 150.000)
        }
        return 0;
    }
}