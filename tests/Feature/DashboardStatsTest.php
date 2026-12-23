<?php

namespace Tests\Feature;

use App\Models\MagangRegistration;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Models\User;
use App\Support\RegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_defaults_to_current_month_and_only_counts_verified_revenue_and_active_participants(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $program = Pelatihan::create([
            'code' => 'TRN-DASH',
            'name' => 'BTCLS Intensive',
            'fee' => 1000000,
            'quota' => 20,
            'start_date' => now()->subDays(2)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        // Pelatihan: Terverifikasi (counted in revenue & active) + Menunggu (excluded from both) + Selesai (revenue only, not active)
        PelatihanRegistration::create([
            'code' => 'PLT-D1',
            'pelatihan_id' => $program->id,
            'training_name' => $program->name,
            'full_name' => 'Peserta Verified',
            'nik' => '3509191204940001',
            'institution' => 'RSUD A',
            'address' => 'Jl. A',
            'phone' => '08111111111',
            'email' => 'v@example.com',
            'payment_amount' => 1500000,
            'status' => RegistrationStatus::TERVERIFIKASI,
            'registered_at' => now(),
        ]);

        PelatihanRegistration::create([
            'code' => 'PLT-D2',
            'pelatihan_id' => $program->id,
            'training_name' => $program->name,
            'full_name' => 'Peserta Menunggu',
            'nik' => '3509191204940002',
            'institution' => 'RSUD B',
            'address' => 'Jl. B',
            'phone' => '08111111112',
            'email' => 'm@example.com',
            'payment_amount' => 9999000,
            'status' => RegistrationStatus::MENUNGGU,
            'registered_at' => now(),
        ]);

        PelatihanRegistration::create([
            'code' => 'PLT-D3',
            'pelatihan_id' => $program->id,
            'training_name' => $program->name,
            'full_name' => 'Peserta Selesai',
            'nik' => '3509191204940003',
            'institution' => 'RSUD C',
            'address' => 'Jl. C',
            'phone' => '08111111113',
            'email' => 's@example.com',
            'payment_amount' => 500000,
            'status' => RegistrationStatus::SELESAI,
            'registered_at' => now(),
        ]);

        // Magang Mandiri: Sedang dalam Proses (counted in revenue & active) + Mitra Terverifikasi (active count, fee 0) + Ditolak (excluded)
        MagangRegistration::create([
            'code' => 'MGG-D1',
            'category' => MagangRegistration::CATEGORY_MANDIRI,
            'name' => 'Magang Proses',
            'participant_count' => 1,
            'email' => 'mp@example.com',
            'institution_origin' => 'Mandiri',
            'target_location' => 'Instalasi Farmasi',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(14)->toDateString(),
            'duration' => '15 Hari',
            'fee' => 450000,
            'status' => RegistrationStatus::DALAM_PROSES,
        ]);

        MagangRegistration::create([
            'code' => 'MGG-D3',
            'category' => MagangRegistration::CATEGORY_MITRA,
            'name' => 'Magang Mitra Aktif',
            'participant_count' => 3,
            'email' => 'mmitra@example.com',
            'institution_origin' => 'Universitas Jember',
            'target_location' => 'Institusi Mitra',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
            'duration' => '21 Hari',
            'fee' => 0,
            'status' => RegistrationStatus::TERVERIFIKASI,
        ]);

        MagangRegistration::create([
            'code' => 'MGG-D2',
            'name' => 'Magang Ditolak',
            'email' => 'md@example.com',
            'institution_origin' => 'Polije',
            'target_location' => 'IGD',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(14)->toDateString(),
            'duration' => '2 Minggu',
            'fee' => 888000,
            'status' => RegistrationStatus::DITOLAK,
        ]);

        // Penelitian: Terverifikasi (counted in revenue & active)
        PenelitianRegistration::create([
            'code' => 'PNL-D1',
            'name' => 'Peneliti Aktif',
            'phone' => '081234567800',
            'email' => 'pa@example.com',
            'institution_origin' => 'FK UNEJ',
            'institution_type' => 'Akademisi',
            'research_type' => 'Kuantitatif',
            'profession' => 'Mahasiswa',
            'research_title' => 'Studi Mutu',
            'data_collection' => 'Penelitian',
            'satisfaction_score' => 3,
            'payment_amount' => 300000,
            'status' => RegistrationStatus::TERVERIFIKASI,
            'registered_at' => now(),
        ]);

        // Expected verified revenue: 1.500.000 + 500.000 + 450.000 + 300.000 = Rp 2.750.000
        // Pending (Menunggu): Rp 9.999.000 (not included)
        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('period', 'month');
        $response->assertViewHas('totalRevenue', 2750000);
        $response->assertViewHas('pelatihanStats', fn (array $stats): bool => $stats['active'] === 1 && $stats['pending'] === 1 && $stats['completed'] === 1);
        $response->assertViewHas('magangStats', fn (array $stats): bool => $stats['active'] === 4 && $stats['activeMandiri'] === 1 && $stats['activeMitra'] === 3 && $stats['activeUnits'] === 2);
        $response->assertViewHas('penelitianStats', fn (array $stats): bool => $stats['active'] === 1);

        $response->assertSee('Rp 2.750.000');
        $response->assertSee('Rp 9.999.000');
        $response->assertSee('Dummy');
        $response->assertSee('9.444');
        $response->assertSee('Mahasiswa Aktif');
        $response->assertSee('KSM / STASE / LAB');
        $response->assertSee('9.010');
        $response->assertSee('744');
    }

    public function test_dashboard_can_filter_by_custom_date_range(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $inRangeDate = now()->subDays(10);
        $outRangeDate = now()->subMonths(2);

        PelatihanRegistration::create([
            'code' => 'PLT-IN',
            'training_name' => 'Pelatihan In Range',
            'full_name' => 'Dalam Rentang',
            'nik' => '3509191204940010',
            'institution' => 'RSUD',
            'address' => 'Jember',
            'phone' => '08111111119',
            'email' => 'in@example.com',
            'payment_amount' => 1200000,
            'status' => RegistrationStatus::TERVERIFIKASI,
            'registered_at' => $inRangeDate,
        ]);

        PelatihanRegistration::create([
            'code' => 'PLT-OUT',
            'training_name' => 'Pelatihan Out Range',
            'full_name' => 'Luar Rentang',
            'nik' => '3509191204940011',
            'institution' => 'RSUD',
            'address' => 'Jember',
            'phone' => '08111111120',
            'email' => 'out@example.com',
            'payment_amount' => 4500000,
            'status' => RegistrationStatus::TERVERIFIKASI,
            'registered_at' => $outRangeDate,
        ]);

        $rangeResponse = $this->actingAs($admin)->get(route('dashboard', [
            'period' => 'range',
            'start_date' => $inRangeDate->copy()->subDay()->toDateString(),
            'end_date' => $inRangeDate->copy()->addDay()->toDateString(),
        ]));

        $rangeResponse->assertOk();
        $rangeResponse->assertViewHas('period', 'range');
        $rangeResponse->assertViewHas('totalRevenue', 1200000);
        $rangeResponse->assertSee('Rp 1.200.000');

        $yearResponse = $this->actingAs($admin)->get(route('dashboard', [
            'period' => 'year',
        ]));

        $yearResponse->assertOk();
        $yearResponse->assertViewHas('period', 'year');
        $yearResponse->assertViewHas('totalRevenue', 5700000);
        $yearResponse->assertSee('Rp 5.700.000');
    }

    public function test_dashboard_fetches_live_pendidikan_stats_from_soedik_connection(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        config([
            'database.connections.soedik' => [
                'enabled' => true,
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
        DB::purge('soedik');

        $soedik = DB::connection('soedik');
        $soedik->statement('CREATE TABLE institusi (id INTEGER PRIMARY KEY, singkatan TEXT, nama TEXT)');
        $soedik->statement('CREATE TABLE fakultas (id INTEGER PRIMARY KEY, institusi_id INTEGER, nama TEXT)');
        $soedik->statement('CREATE TABLE biodata (nim TEXT PRIMARY KEY, fakultas_id INTEGER, pradik TEXT)');
        $soedik->statement('CREATE TABLE pendataan (id INTEGER PRIMARY KEY, status TEXT, kuisioner TEXT)');
        $soedik->statement('CREATE TABLE det_pendataan (id INTEGER PRIMARY KEY, pendataan_id INTEGER, nim TEXT, ksm TEXT)');
        $soedik->statement('CREATE TABLE preyudisium (id INTEGER PRIMARY KEY, nim TEXT, ket TEXT)');

        $soedik->table('institusi')->insert([
            ['id' => 1, 'singkatan' => 'UNEJ', 'nama' => 'Universitas Jember'],
            ['id' => 2, 'singkatan' => 'UDS', 'nama' => 'Universitas dr. Soebandi'],
        ]);
        $soedik->table('fakultas')->insert([
            ['id' => 1, 'institusi_id' => 1, 'nama' => 'FK'],
            ['id' => 2, 'institusi_id' => 2, 'nama' => 'FIKES'],
        ]);
        $soedik->table('biodata')->insert([
            ['nim' => 'M01', 'fakultas_id' => 1, 'pradik' => 'N'],
            ['nim' => 'M02', 'fakultas_id' => 1, 'pradik' => 'N'],
            ['nim' => 'M03', 'fakultas_id' => 2, 'pradik' => 'N'],
            ['nim' => 'M04', 'fakultas_id' => 2, 'pradik' => 'N'], // Excluded: preyudisium L
        ]);
        $soedik->table('preyudisium')->insert([
            ['id' => 1, 'nim' => 'M04', 'ket' => 'L'],
        ]);
        $soedik->table('pendataan')->insert([
            ['id' => 1, 'status' => 'disetujui', 'kuisioner' => ''],
            ['id' => 2, 'status' => 'menunggu', 'kuisioner' => ''], // Excluded
        ]);
        $soedik->table('det_pendataan')->insert([
            ['id' => 1, 'pendataan_id' => 1, 'nim' => 'M01', 'ksm' => 'ANES'],
            ['id' => 2, 'pendataan_id' => 1, 'nim' => 'M02', 'ksm' => 'ANES'],
            ['id' => 3, 'pendataan_id' => 1, 'nim' => 'M03', 'ksm' => 'FOR'],
            ['id' => 4, 'pendataan_id' => 1, 'nim' => 'M04', 'ksm' => 'FOR'],
            ['id' => 5, 'pendataan_id' => 2, 'nim' => 'M01', 'ksm' => 'BED'],
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('pendidikanStats', fn (array $stats): bool => $stats['isLive'] === true
            && $stats['totalMahasiswaAktif'] === 3
            && $stats['instCount'] === 2
            && $stats['ksmCount'] === 2
            && $stats['totalKsmPenempatan'] === 4
        );
        $response->assertSee('Live · soedik');
        $response->assertSee('Ins. UNEJ (2)');
        $response->assertSee('KSM. ANES (2)');
    }
}
