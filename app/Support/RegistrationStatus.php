<?php

namespace App\Support;

class RegistrationStatus
{
    public const MENUNGGU = 'Menunggu';
    public const TERVERIFIKASI = 'Terverifikasi';
    public const DALAM_PROSES = 'Sedang dalam Proses';
    public const SELESAI = 'Selesai';
    public const DITOLAK = 'Ditolak';

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [
            self::MENUNGGU,
            self::TERVERIFIKASI,
            self::DALAM_PROSES,
            self::SELESAI,
            self::DITOLAK,
        ];
    }

    public static function shouldNotifyApplicant(string $status): bool
    {
        return in_array($status, [self::TERVERIFIKASI, self::DITOLAK], true);
    }
}
