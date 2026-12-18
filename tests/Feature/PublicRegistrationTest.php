<?php

namespace Tests\Feature;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_forms_are_accessible_without_login(): void
    {
        $this->get(route('public.pelatihan.form'))
            ->assertOk()
            ->assertSee('Pendaftaran Pelatihan')
            ->assertSee('Form Publik')
            ->assertSee('Nama Lengkap (Beserta Gelar)');

        $this->get(route('public.magang.form'))
            ->assertOk()
            ->assertSee('Pendaftaran Magang')
            ->assertSee('Tujuan Lokasi Magang')
            ->assertSee('Tanggal Magang');

        $this->get(route('public.penelitian.form'))
            ->assertOk()
            ->assertSee('Pendaftaran Penelitian')
            ->assertSee('Judul Penelitian')
            ->assertSee('Bukti Pembayaran');
    }

    public function test_guest_can_submit_public_pelatihan_registration(): void
    {
        Storage::fake('public');

        $response = $this->post(route('public.pelatihan.store'), [
            'answers' => [
                'plt-1' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'plt-2' => 'Ns. Budi Santoso, S.Kep',
                'plt-3' => '3509191204940002',
                'plt-4' => 'RSUD Kalisat',
                'plt-5' => 'Jl. MH Thamrin No. 45, Jember',
                'plt-6' => '085231004521',
                'plt-7' => 'budi@example.com',
                'plt-8' => UploadedFile::fake()->image('bukti-bayar.jpg'),
                'plt-9' => '1750000',
            ],
        ]);

        $response->assertRedirect(route('public.pelatihan.form'));
        $response->assertSessionHas('registration_success');

        $this->assertDatabaseHas('pelatihan_registrations', [
            'training_name' => 'BTCLS (Basic Trauma Cardiac Life Support)',
            'full_name' => 'Ns. Budi Santoso, S.Kep',
            'nik' => '3509191204940002',
            'payment_amount' => 1750000,
            'status' => 'Menunggu',
        ]);

        $record = PelatihanRegistration::firstOrFail();
        Storage::disk('public')->assertExists($record->payment_proof_path);
    }

    public function test_guest_can_submit_public_magang_registration(): void
    {
        $response = $this->post(route('public.magang.store'), [
            'answers' => [
                'mg-email' => 'aulia@example.com',
                'mg-1' => 'Aulia Rahman Hakim',
                'mg-2' => 'Universitas Jember',
                'mg-3' => 'Rekam Medis & PDE',
                'mg-4' => ['start' => '2026-12-01', 'end' => '2026-12-31'],
                'mg-5' => '1 Bulan',
                'mg-6' => '450000',
                'mg-7' => 'Magang MBKM',
            ],
        ]);

        $response->assertRedirect(route('public.magang.form'));
        $response->assertSessionHas('registration_success');

        $this->assertDatabaseHas('magang_registrations', [
            'name' => 'Aulia Rahman Hakim',
            'email' => 'aulia@example.com',
            'institution_origin' => 'Universitas Jember',
            'target_location' => 'Rekam Medis & PDE',
            'fee' => 450000,
            'status' => 'Menunggu',
        ]);
        $this->assertSame(1, MagangRegistration::count());
    }

    public function test_guest_can_submit_public_penelitian_registration(): void
    {
        Storage::fake('public');

        $response = $this->post(route('public.penelitian.store'), [
            'answers' => [
                'pnl-email' => 'rizky@example.com',
                'pnl-1' => 'Rizky Pratama Putra',
                'pnl-2' => '082245671234',
                'pnl-3' => 'Universitas Jember',
                'pnl-4' => 'Akademisi',
                'pnl-5' => 'Kuantitatif',
                'pnl-6' => 'Mahasiswa',
                'pnl-7' => 'Mahasiswa S1',
                'pnl-8' => 'Hubungan Beban Kerja Perawat dengan Keselamatan Pasien',
                'pnl-9' => 'Penelitian',
                'pnl-10' => '3',
                'pnl-11' => UploadedFile::fake()->image('follow.png'),
                'pnl-12' => UploadedFile::fake()->create('bayar.pdf', 200, 'application/pdf'),
            ],
        ]);

        $response->assertRedirect(route('public.penelitian.form'));
        $response->assertSessionHas('registration_success');

        $this->assertDatabaseHas('penelitian_registrations', [
            'name' => 'Rizky Pratama Putra',
            'email' => 'rizky@example.com',
            'institution_type' => 'Akademisi',
            'research_type' => 'Kuantitatif',
            'satisfaction_score' => 3,
            'status' => 'Menunggu',
        ]);

        $record = PenelitianRegistration::firstOrFail();
        Storage::disk('public')->assertExists($record->social_proof_path);
        Storage::disk('public')->assertExists($record->payment_proof_path);
    }

    public function test_admin_can_sync_form_questions_and_reflects_on_public_form(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $direktur = User::factory()->direktur()->create();

        $payload = [
            'questions' => [
                [
                    'id' => 'custom-1',
                    'label' => 'Pertanyaan Khusus Diklit',
                    'type' => 'freetext',
                    'subtype' => 'text',
                    'required' => true,
                    'placeholder' => 'Isi di sini',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
                [
                    'id' => 'custom-date',
                    'label' => 'Tanggal Lahir Peserta',
                    'type' => 'date',
                    'subtype' => 'date',
                    'required' => true,
                    'placeholder' => '',
                    'options' => [],
                    'accept' => '',
                    'maxSizeMb' => 2,
                ],
            ],
        ];

        $this->actingAs($direktur)
            ->postJson(route('form-builder.sync', FormQuestion::MODULE_PELATIHAN), $payload)
            ->assertForbidden();

        $this->actingAs($admin)
            ->postJson(route('form-builder.sync', FormQuestion::MODULE_PELATIHAN), $payload)
            ->assertOk()
            ->assertJson(['saved_to_db' => true]);

        $this->get(route('public.pelatihan.form'))
            ->assertOk()
            ->assertSee('Pertanyaan Khusus Diklit')
            ->assertSee('Tanggal Lahir Peserta')
            ->assertSee('type="date"', false)
            ->assertSee('Email');

        $this->assertDatabaseHas('form_questions', [
            'module' => FormQuestion::MODULE_PELATIHAN,
            'question_key' => 'plt-7',
            'is_required' => true,
            'is_locked' => true,
        ]);
    }
}
