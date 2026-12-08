<?php

namespace Tests\Unit;

use App\Services\AesGcmService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class AesGcmServiceTest extends TestCase
{
    private string $hexKey;

    private AesGcmService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hexKey = bin2hex(random_bytes(32));
        $this->service = new AesGcmService($this->hexKey);
    }

    public function test_hasil_dekripsi_sama_dengan_teks_asli(): void
    {
        $teleponAsli = '081234567890';
        $terenkripsi = $this->service->encrypt($teleponAsli);

        $this->assertNotSame($teleponAsli, $terenkripsi);
        $this->assertSame($teleponAsli, $this->service->decrypt($terenkripsi));
    }

    public function test_dua_enkripsi_teks_sama_menghasilkan_keluaran_berbeda(): void
    {
        $teleponAsli = '081234567890';
        $hasilPertama = $this->service->encrypt($teleponAsli);
        $hasilKedua = $this->service->encrypt($teleponAsli);

        $this->assertNotSame($hasilPertama, $hasilKedua);
        $this->assertSame($teleponAsli, $this->service->decrypt($hasilPertama));
        $this->assertSame($teleponAsli, $this->service->decrypt($hasilKedua));
    }

    public function test_ciphertext_yang_diubah_satu_byte_ditolak(): void
    {
        $terenkripsi = $this->service->encrypt('081299998888');
        $raw = base64_decode($terenkripsi, true);
        $this->assertIsString($raw);

        // Ubah 1 byte pada bagian ciphertext (indeks terakhir).
        $lastIndex = strlen($raw) - 1;
        $raw[$lastIndex] = chr(ord($raw[$lastIndex]) ^ 0xFF);
        $dimodifikasi = base64_encode($raw);

        $this->expectException(RuntimeException::class);
        $this->service->decrypt($dimodifikasi);
    }

    public function test_kunci_yang_salah_ditolak(): void
    {
        $terenkripsi = $this->service->encrypt('081234567890');
        $layananKunciLain = new AesGcmService(bin2hex(random_bytes(32)));

        $this->expectException(RuntimeException::class);
        $layananKunciLain->decrypt($terenkripsi);
    }

    public function test_kunci_dengan_panjang_atau_format_tidak_valid_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new AesGcmService('kunci-terlalu-pendek');
    }

    public function test_format_base64_atau_panjang_payload_tidak_valid_ditolak(): void
    {
        $this->expectException(RuntimeException::class);
        $this->service->decrypt('bukan-payload-valid');
    }
}
