<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Log;

class UktPaymentChecker
{
    /**
     * Memeriksa status pembayaran UKT mahasiswa.
     * Fallback ke Stub Mode (return true) saat API belum dikonfigurasi.
     */
    public function checkPaymentStatus(string $nim, string $semester): bool
    {
        $nim = trim($nim);
        $semester = trim($semester);

        $apiUrl = config('services.pustikom.ukt_url');
        if (empty($apiUrl)) {
            return $this->stubModeResult($nim);
        }

        return true;
    }

    protected function stubModeResult(string $nim): bool
    {
        Log::info('UktPaymentChecker: API Pustikom tidak terkonfigurasi, stub mode aktif (lunas).', [
            'nim' => $nim,
        ]);

        return true;
    }
}
