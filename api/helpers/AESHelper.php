<?php

class AESHelper
{
    private static $cipher = "AES-256-CBC";

    public static function encryptData($data, $key = null)
    {
        if ($data === null || $data === '') {
            return $data;
        }

        if (!$key) {
            $key = $_ENV['ENCRYPTION_KEY'] ?? '32_byte_secret_key_for_aes_256!';
        }

        $ivLength = openssl_cipher_iv_length(self::$cipher);
        $iv = random_bytes($ivLength);

        $encrypted = openssl_encrypt(
            $data,
            self::$cipher,
            $key,
            0,
            $iv
        );

        return base64_encode($iv . $encrypted);
    }

    public static function decryptData($encryptedData, $key = null)
    {
        if ($encryptedData === null || $encryptedData === '') {
            return $encryptedData;
        }

        if (!$key) {
            $key = $_ENV['ENCRYPTION_KEY'] ?? '32_byte_secret_key_for_aes_256!';
        }

        $decoded = base64_decode($encryptedData, true);
        if ($decoded === false) {
            return $encryptedData;
        }

        $ivLength = openssl_cipher_iv_length(self::$cipher);
        if (strlen($decoded) <= $ivLength) {
            return $encryptedData;
        }

        $iv = substr($decoded, 0, $ivLength);
        $encrypted = substr($decoded, $ivLength);

        $decrypted = openssl_decrypt(
            $encrypted,
            self::$cipher,
            $key,
            0,
            $iv
        );

        return $decrypted !== false ? $decrypted : $encryptedData;
    }
}
