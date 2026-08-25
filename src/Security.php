<?php

namespace KHT;

class Security
{
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCsrf(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || $token === null || $token === '') {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function checkRateLimit(string $bucket, int $max, int $windowSeconds): bool
    {
        $ip = self::clientIp();
        $key = 'rl_' . md5($bucket . '|' . $ip);
        $now = time();
        $data = $_SESSION[$key] ?? ['count' => 0, 'start' => $now];

        if (($now - $data['start']) >= $windowSeconds) {
            $data = ['count' => 0, 'start' => $now];
        }

        $data['count']++;
        $_SESSION[$key] = $data;

        return $data['count'] <= $max;
    }

    public static function clientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public static function sanitizeMobile(string $mobile): string
    {
        $digits = preg_replace('/\D+/', '', $mobile);
        if (strlen($digits) > 10) {
            $digits = substr($digits, -10);
        }
        return $digits;
    }

    public static function isValidMobile(string $mobile): bool
    {
        return (bool)preg_match('/^[6-9]\d{9}$/', self::sanitizeMobile($mobile));
    }

    public static function isValidDateYmd(string $date): bool
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        return $dt && $dt->format('Y-m-d') === $date;
    }

    public static function isValidDateDmy(string $date): bool
    {
        $dt = \DateTime::createFromFormat('d-m-Y', $date);
        return $dt && $dt->format('d-m-Y') === $date;
    }

    public static function ymdToDmy(string $ymd): string
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $ymd);
        if (!$dt) {
            throw new \InvalidArgumentException('Invalid date format');
        }
        return $dt->format('d-m-Y');
    }

    public static function dmyToYmd(string $dmy): string
    {
        $dt = \DateTime::createFromFormat('d-m-Y', $dmy);
        if (!$dt) {
            throw new \InvalidArgumentException('Invalid date format');
        }
        return $dt->format('Y-m-d');
    }

    public static function mapGenderToCode(string $gender): string
    {
        $g = strtoupper(trim($gender));
        if ($g === 'M' || $g === 'MALE') {
            return 'M';
        }
        if ($g === 'F' || $g === 'FEMALE') {
            return 'F';
        }
        return 'M';
    }

    public static function mapTitleToId($title): string
    {
        if (is_numeric($title)) {
            return (string)(int)$title;
        }
        $map = [
            'mr.' => '1', 'mr' => '1',
            'dr.' => '2', 'dr' => '2',
            'ms.' => '3', 'ms' => '3',
            'mx.' => '4', 'mx' => '4',
            'b/o' => '5', 'b/o.' => '14',
            'mast' => '7', 'mast.' => '13',
            'kum.' => '8', 'kum' => '8',
            'mrs.' => '9', 'mrs' => '9',
            'mis' => '10', 'mis ' => '10',
            'baby' => '11',
            'smt' => '12', 'smt.' => '15',
            'c/o.' => '16', 'c/o' => '16',
        ];
        $key = strtolower(trim((string)$title));
        return $map[$key] ?? '1';
    }

    public static function calculateAge(string $dob): string
    {
        $formats = ['d-m-Y', 'Y-m-d', 'd/m/Y'];
        $birth = null;
        foreach ($formats as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $dob);
            if ($dt && $dt->format($fmt) === $dob) {
                $birth = $dt;
                break;
            }
        }
        if (!$birth) {
            return '30 Years';
        }
        $years = (int)$birth->diff(new \DateTime('today'))->y;
        return $years . ' Years';
    }

    public static function normalizeDobForRegistration(string $dob): string
    {
        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $dob);
            if ($dt && $dt->format($fmt) === $dob) {
                return $dt->format('Y-m-d');
            }
        }
        throw new \InvalidArgumentException('Invalid DOB format. Use DD-MM-YYYY or YYYY-MM-DD');
    }

    public static function normalizeDobForAppointment(string $dob): string
    {
        foreach (['d-m-Y', 'Y-m-d', 'd/m/Y'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $dob);
            if ($dt && $dt->format($fmt) === $dob) {
                return $dt->format('d-m-Y');
            }
        }
        throw new \InvalidArgumentException('Invalid DOB format');
    }

    public static function maskSensitive(string $message): string
    {
        $message = preg_replace('/\b([6-9]\d{2})\d{4}(\d{3})\b/', '$1****$2', $message);
        $message = preg_replace('/("OTP"\s*:\s*")[^"]+"/i', '$1****"', $message);
        $message = preg_replace('/(client_secret"\s*:\s*")[^"]+"/i', '$1****"', $message);
        $message = preg_replace('/(access_token"\s*:\s*")[^"]+"/i', '$1****"', $message);
        return $message;
    }

    public static function sendSecurityHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: same-origin');
        header('X-XSS-Protection: 1; mode=block');
        header('Cache-Control: no-store, no-cache, must-revalidate');
    }

    public static function applyCors(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $allowed = ALLOWED_ORIGIN;

        if ($allowed !== '') {
            if ($origin === $allowed) {
                header('Access-Control-Allow-Origin: ' . $allowed);
                header('Access-Control-Allow-Credentials: true');
            }
        } else {
            // Same-origin UI: do not open CORS to *
            $host = ($_SERVER['HTTP_HOST'] ?? '');
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $self = $scheme . '://' . $host;
            if ($origin === '' || $origin === $self) {
                if ($origin !== '') {
                    header('Access-Control-Allow-Origin: ' . $origin);
                    header('Access-Control-Allow-Credentials: true');
                }
            }
        }

        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
    }
}
