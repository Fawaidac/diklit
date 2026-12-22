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

    /**
     * Statuses whose payment is verified and counted toward realized Diklit revenue.
     *
     * @return array<int, string>
     */
    public static function revenueStatuses(): array
    {
        return [
            self::TERVERIFIKASI,
            self::DALAM_PROSES,
            self::SELESAI,
        ];
    }

    /**
     * Statuses counted as active/ongoing participants (excludes Menunggu, Selesai, and Ditolak).
     *
     * @return array<int, string>
     */
    public static function activeParticipantStatuses(): array
    {
        return [
            self::TERVERIFIKASI,
            self::DALAM_PROSES,
        ];
    }
}
