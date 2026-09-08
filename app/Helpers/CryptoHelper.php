<?php

namespace App\Helpers;

use Illuminate\Encryption\Encrypter;

class CryptoHelper
{
    private static function data_encrypter()
    {
        static $encrypter = null;

        if ($encrypter === null) {
            $key = config('app.encryption_key');
            $cipher = config('app.cipher');

            if (!$key) {
                throw new \Exception('EKey is not set');
            }

            if (!$cipher) {
                throw new \Exception('Cipher is not set');
            }

            $encrypter = new Encrypter($key, $cipher);
        }

        return $encrypter;
    }

    public static function data_encrypt($value)
    {
        if ($value === null) {
            return null;
        }

        try {
            self::data_encrypter()->decryptString($value);
            return $value;
        } catch (\Exception $e) {
            return self::data_encrypter()->encryptString($value);
        }
    }

    public static function data_decrypt($value)
    {
        if ($value === null) {
            return null;
        }

        try {
            return self::data_encrypter()->decryptString($value);
        } catch (\Exception $e) {
            return $value;
        }
    }

    public static function data_hash(string $value)
    {
        if ($value === null) return null;

        $hashSecretKey = config('app.hash_secret_key');

        if (!$hashSecretKey) {
            throw new \Exception('HSKey is not set');
        }

        return hash_hmac('sha256', $value, $hashSecretKey);
    }
}
