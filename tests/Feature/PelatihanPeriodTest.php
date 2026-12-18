<?php

namespace Tests\Feature;

use App\Models\Pelatihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelatihanPeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_dropdown_only_shows_trainings_within_active_period(): void
    {
        Pelatihan::create([
            'code' => 'TRN-OPEN',
            'name' => 'Pelatihan Aktif Periode Ini',
            'fee' => 1000000,
            'quota' => 30,
            'start_date' => now()->subDays(2)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_active' => true,
        ]);

        Pelatihan::create([
            'code' => 'TRN-EXPIRED',
            'name' => 'Pelatihan Sudah Lewat Batas',
            'fee' => 1000000,
            'quota' => 30,
            'start_date' => now()->subDays(20)->toDateString(),
            'end_date' => now()->subDays(1)->toDateString(),
            'is_active' => true,
        ]);

        Pelatihan::create([
            'code' => 'TRN-UPCOMING',
            'name' => 'Pelatihan Bulan Depan',
            'fee' => 1000000,
            'quota' => 30,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'is_active' => true,
        ]);

        $response = $this->get(route('public.pelatihan.form'));

        $response->assertOk();
        $response->assertSee('Pelatihan Aktif Periode Ini');
        $response->assertDontSee('Pelatihan Sudah Lewat Batas');
        $response->assertDontSee('Pelatihan Bulan Depan');
    }

    public function test_public_submission_rejects_expired_training(): void
    {
        Storage::fake('public');

        Pelatihan::create([
            'code' => 'TRN-OPEN',
            'name' => 'Pelatihan Dibuka',
            'fee' => 1000000,
            'quota' => 30,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'is_active' => true,
        ]);

        Pelatihan::create([
            'code' => 'TRN-EXP',
            'name' => 'Pelatihan Kadaluarsa',
            'fee' => 1000000,
            'quota' => 30,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'is_active' => true,
        ]);

        $response = $this->from(route('public.pelatihan.form'))->post(route('public.pelatihan.store'), [
            'answers' => [
                'plt-1' => 'Pelatihan Kadaluarsa',
                'plt-2' => 'Ns. Budi',
                'plt-3' => '3509191204940002',
                'plt-4' => 'RSUD Kalisat',
                'plt-5' => 'Jl. Mawar No. 1',
                'plt-6' => '081234567890',
                'plt-7' => 'budi@example.com',
                'plt-8' => UploadedFile::fake()->image('bukti.jpg'),
                'plt-9' => '1000000',
            ],
        ]);

        $response->assertRedirect(route('public.pelatihan.form'));
        $response->assertSessionHasErrors('answers.plt-1');
    }

    public function test_admin_can_manage_pelatihan_periods_and_direktur_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $direktur = User::factory()->direktur()->create();

        $this->actingAs($direktur)->post(route('pelatihan.programs.store'), [
            'name' => 'Pelatihan ACLS',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ])->assertForbidden();

        // Admin creates an expired training first
        $this->actingAs($admin)->post(route('pelatihan.programs.store'), [
            'name' => 'Pelatihan ACLS',
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'fee' => 2000000,
            'quota' => 25,
            'is_active' => 1,
        ])->assertRedirect(route('pelatihan.pendaftaran'));

        $pelatihan = Pelatihan::where('name', 'Pelatihan ACLS')->firstOrFail();

        // Not visible in public dropdown because end_date < today
        $this->get(route('public.pelatihan.form'))
            ->assertOk()
            ->assertDontSee('Pelatihan ACLS')
            ->assertSee('Saat ini tidak ada program yang sedang dalam periode pendaftaran aktif.');

        // Admin extends end_date into the future
        $this->actingAs($admin)->put(route('pelatihan.programs.update', $pelatihan), [
            'name' => 'Pelatihan ACLS',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'fee' => 2000000,
            'quota' => 25,
            'is_active' => 1,
        ])->assertRedirect(route('pelatihan.pendaftaran'));

        // Verify pagination controls render on Pendaftaran Pelatihan
        $this->actingAs($admin)->get(route('pelatihan.pendaftaran'))
            ->assertOk()
            ->assertSee('program-periods-pagination')
            ->assertSee('const PER_PAGE = 5;', false);

        // Now visible in public dropdown
        $this->get(route('public.pelatihan.form'))
            ->assertOk()
            ->assertSee('Pelatihan ACLS');

        // Admin deletes it
        $this->actingAs($admin)
            ->delete(route('pelatihan.programs.destroy', $pelatihan))
            ->assertRedirect(route('pelatihan.pendaftaran'));

        $this->assertDatabaseMissing('pelatihans', ['id' => $pelatihan->id]);
    }
}
