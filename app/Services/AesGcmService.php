<?php

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

/**
 * Layanan enkripsi dan dekripsi data sensitif menggunakan AES-256-GCM (OpenSSL).
 */
class AesGcmService
{
    private const CIPHER = 'aes-256-gcm';

    private const NONCE_LENGTH = 12;

    private const TAG_LENGTH = 16;

    private string $key;

    /**
     * Inisialisasi kunci biner 256 bit dari parameter atau konfigurasi crypto.data_key.
     */
    public function __construct(?string $hexKey = null)
    {
        $hexKey ??= (string) config('crypto.data_key', '');

        if (! preg_match('/^[0-9a-fA-F]{64}$/', $hexKey)) {
            throw new InvalidArgumentException('Kunci data harus berupa 64 karakter heksadesimal (256 bit).');
        }

        $binaryKey = hex2bin($hexKey);
        if ($binaryKey === false || strlen($binaryKey) !== 32) {
            throw new InvalidArgumentException('Kunci data gagal dikonversi menjadi 32 byte.');
        }

        $this->key = $binaryKey;
    }

    /**
     * Enkripsi teks asli dan kembalikan hasil base64(nonce 12B + tag 16B + ciphertext).
     */
    public function encrypt(string $plain): string
    {
        // Setiap enkripsi wajib memakai nonce 12 byte acak yang unik.
        $nonce = random_bytes(self::NONCE_LENGTH);
        $tag = '';

        $ciphertext = openssl_encrypt(
            $plain,
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            '',
            self::TAG_LENGTH
        );

        if ($ciphertext === false || strlen($tag) !== self::TAG_LENGTH) {
            throw new RuntimeException('Proses enkripsi AES-256-GCM gagal.');
        }

        return base64_encode($nonce.$tag.$ciphertext);
    }

    /**
     * Dekripsi teks tersimpan dan verifikasi integritas melalui tag GCM.
     */
    public function decrypt(string $stored): string
    {
        $raw = base64_decode($stored, true);

        if ($raw === false || strlen($raw) < self::NONCE_LENGTH + self::TAG_LENGTH) {
            throw new RuntimeException('Format data terenkripsi tidak valid.');
        }

        $nonce = substr($raw, 0, self::NONCE_LENGTH);
        $tag = substr($raw, self::NONCE_LENGTH, self::TAG_LENGTH);
        $ciphertext = substr($raw, self::NONCE_LENGTH + self::TAG_LENGTH);

        $plain = openssl_decrypt(
            $ciphertext,
            self::CIPHER,
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag
        );

        if ($plain === false) {
            throw new RuntimeException('Dekripsi gagal: data telah diubah atau kunci tidak cocok.');
        }

        return $plain;
    }
}
