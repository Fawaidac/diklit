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
            ->assertRedirect(route('public.magang_mandiri.form'));

        $this->get(route('public.magang_mandiri.form'))
            ->assertOk()
            ->assertSee('Pendaftaran Magang Mandiri')
            ->assertSee('Area Magang')
            ->assertSee('Nominal Pembayaran')
            ->assertSee('Bukti Pembayaran');

        $this->get(route('public.magang_mitra.form'))
            ->assertOk()
            ->assertSee('Pendaftaran Magang Mitra')
            ->assertSee('Institusi')
            ->assertSee('Jenis Kelamin')
            ->assertSee('Tanggal Lahir');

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

    public function test_guest_can_submit_public_magang_mandiri_and_mitra_registrations(): void
    {
        Storage::fake('public');

        $mandiriResponse = $this->post(route('public.magang_mandiri.store'), [
            'answers' => [
                'mgm-1' => 'Dimas Aditya Pratama',
                'mgm-2' => '2',
                'mgm-3' => '2026-12-01',
                'mgm-4' => '2026-12-31',
                'mgm-5' => 'Jl. Kalimantan No. 44, Jember',
                'mgm-6' => 'Farmasi',
                'mgm-7' => '085231004521',
                'mgm-email' => 'dimas@example.com',
                'mgm-8' => 'Instalasi Farmasi',
                'mgm-9' => UploadedFile::fake()->image('foto.jpg'),
                'mgm-10' => UploadedFile::fake()->create('surat.pdf', 120, 'application/pdf'),
                'mgm-11' => UploadedFile::fake()->image('ktp.jpg'),
                'mgm-14' => '500000',
                'mgm-15' => UploadedFile::fake()->image('bukti.jpg'),
            ],
        ]);

        $mandiriResponse->assertRedirect(route('public.magang_mandiri.form'));
        $mandiriResponse->assertSessionHas('registration_success');

        $this->assertDatabaseHas('magang_registrations', [
            'category' => MagangRegistration::CATEGORY_MANDIRI,
            'name' => 'Dimas Aditya Pratama',
            'participant_count' => 2,
            'email' => 'dimas@example.com',
            'profession' => 'Farmasi',
            'target_location' => 'Instalasi Farmasi',
            'fee' => 500000,
            'status' => 'Menunggu',
        ]);

        $mitraResponse = $this->post(route('public.magang_mitra.store'), [
            'answers' => [
                'mgt-1' => 'Aulia Rahman Hakim',
                'mgt-2' => '6',
                'mgt-3' => '2026-12-05',
                'mgt-4' => '2026-12-30',
                'mgt-5' => 'Universitas Jember',
                'mgt-6' => 'Laki-laki',
                'mgt-7' => '2004-08-14',
                'mgt-8' => '082245671234',
                'mgt-email' => 'aulia@unej.ac.id',
                'mgt-9' => UploadedFile::fake()->image('foto-mitra.jpg'),
                'mgt-10' => UploadedFile::fake()->create('surat-mitra.pdf', 150, 'application/pdf'),
                'mgt-11' => UploadedFile::fake()->image('ktp-mitra.jpg'),
            ],
        ]);

        $mitraResponse->assertRedirect(route('public.magang_mitra.form'));
        $mitraResponse->assertSessionHas('registration_success');

        $this->assertDatabaseHas('magang_registrations', [
            'category' => MagangRegistration::CATEGORY_MITRA,
            'name' => 'Aulia Rahman Hakim',
            'participant_count' => 6,
            'institution_origin' => 'Universitas Jember',
            'gender' => 'Laki-laki',
            'email' => 'aulia@unej.ac.id',
            'fee' => 0,
            'status' => 'Menunggu',
        ]);

        $this->assertSame(2, MagangRegistration::count());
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
