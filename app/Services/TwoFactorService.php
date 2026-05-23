<?php

declare(strict_types = 1);

namespace App\Services;

class TwoFactorService
{
    /**
     * Generate a new 16-character Base32 secret key.
     */
    public function generateSecret(): string
    {
        $map    = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';

        for ($i = 0; $i < 16; $i++) {
            $secret .= $map[random_int(0, 31)];
        }

        return $secret;
    }

    /**
     * Decode a Base32 string.
     */
    protected function decodeBase32(string $secret): string
    {
        $secret = strtoupper($secret);
        $buf    = '';
        $val    = 0;
        $bits   = 0;
        $map    = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

        for ($i = 0, $len = strlen($secret); $i < $len; $i++) {
            $char = $secret[$i];

            if ($char === '=') {
                break;
            }

            $pos = strpos($map, $char);

            if ($pos === false) {
                continue;
            }

            $val = ($val << 5) | $pos;
            $bits += 5;

            if ($bits >= 8) {
                $bits -= 8;
                $buf .= chr(($val >> $bits) & 255);
            }
        }

        return $buf;
    }

    /**
     * Calculate the TOTP code for a given secret and time slice.
     */
    public function calculateCode(string $secret, int $timeSlice): string
    {
        $secretBinary = $this->decodeBase32($secret);
        $timeBinary   = pack('N*', 0) . pack('N*', $timeSlice);
        $hmac         = hash_hmac('sha1', $timeBinary, $secretBinary, true);

        $offset = ord($hmac[19]) & 0xf;
        $code   = (((ord($hmac[$offset]) & 0x7f) << 24) |
                 ((ord($hmac[$offset + 1]) & 0xff) << 16) |
                 ((ord($hmac[$offset + 2]) & 0xff) << 8) |
                 (ord($hmac[$offset + 3]) & 0xff)) % 1000000;

        return str_pad((string) $code, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a 6-digit TOTP code against the secret key.
     */
    public function verifyCode(string $secret, string $code, int $drift = 1): bool
    {
        $currentTimeSlice = (int) floor(time() / 30);
        $code             = preg_replace('/\s+/', '', $code); // Strip whitespace

        for ($i = -$drift; $i <= $drift; $i++) {
            if ($this->calculateCode($secret, $currentTimeSlice + $i) === $code) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the QR Code image URL for authenticator apps.
     */
    public function getQrCodeUrl(string $companyName, string $email, string $secret): string
    {
        $label      = rawurlencode($companyName . ':' . $email);
        $issuer     = rawurlencode($companyName);
        $otpauthUrl = sprintf('otpauth://totp/%s?secret=%s&issuer=%s', $label, $secret, $issuer);

        return "https://quickchart.io/chart?cht=qr&chs=200x200&chl=" . urlencode($otpauthUrl);
    }
}
