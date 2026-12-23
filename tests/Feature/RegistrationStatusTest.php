<?php

namespace Tests\Feature;

use App\Mail\RegistrationStatusUpdatedMail;
use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Models\User;
use App\Support\RegistrationStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_direktur_cannot_update_registration_status(): void
    {
        $direktur = User::factory()->direktur()->create();
        $registration = PelatihanRegistration::create([
            'code' => 'PLT-2026-9901',
            'training_name' => 'BTCLS',
            'full_name' => 'Ns. Rina',
            'nik' => '3509191204940001',
            'institution' => 'RSUD Kalisat',
            'address' => 'Jl. Jember No. 1',
            'phone' => '081234567890',
            'email' => 'rina@example.com',
            'payment_amount' => 1500000,
            'status' => RegistrationStatus::MENUNGGU,
        ]);

        $this->actingAs($direktur)
            ->patchJson(route('registrations.status.update', ['module' => 'pelatihan', 'id' => $registration->id]), [
                'status' => RegistrationStatus::TERVERIFIKASI,
            ])
            ->assertForbidden();

        $this->assertSame(RegistrationStatus::MENUNGGU, $registration->fresh()->status);
    }

    public function test_admin_can_update_status_and_email_is_sent_only_for_verified_and_rejected(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $pelatihan = PelatihanRegistration::create([
            'code' => 'PLT-2026-9902',
            'training_name' => 'BTCLS',
            'full_name' => 'Ns. Rina Sari',
            'nik' => '3509191204940002',
            'institution' => 'RSUD Kalisat',
            'address' => 'Jl. Jember No. 2',
            'phone' => '081234567891',
            'email' => 'rina.sari@example.com',
            'payment_amount' => 1750000,
            'status' => RegistrationStatus::MENUNGGU,
        ]);

        // Status non-email: Sedang dalam Proses & Selesai
        $this->actingAs($admin)
            ->patchJson(route('registrations.status.update', ['module' => 'pelatihan', 'id' => $pelatihan->id]), [
                'status' => RegistrationStatus::DALAM_PROSES,
                'status_note' => 'Sedang dicek bagian keuangan.',
            ])
            ->assertOk()
            ->assertJson([
                'status' => RegistrationStatus::DALAM_PROSES,
                'email_sent' => false,
            ]);

        Mail::assertNothingSent();

        // Status Terverifikasi -> kirim email ke pendaftar
        $this->actingAs($admin)
            ->patchJson(route('registrations.status.update', ['module' => 'pelatihan', 'id' => $pelatihan->id]), [
                'status' => RegistrationStatus::TERVERIFIKASI,
                'status_note' => 'Silakan hadir pukul 07.30 WIB.',
            ])
            ->assertOk()
            ->assertJson([
                'status' => RegistrationStatus::TERVERIFIKASI,
                'email_sent' => true,
            ]);

        Mail::assertSent(RegistrationStatusUpdatedMail::class, function (RegistrationStatusUpdatedMail $mail) {
            return $mail->hasTo('rina.sari@example.com')
                && $mail->status === RegistrationStatus::TERVERIFIKASI
                && $mail->registrationCode === 'PLT-2026-9902'
                && $mail->statusNote === 'Silakan hadir pukul 07.30 WIB.';
        });

        // Status Selesai -> tidak kirim email tambahan
        Mail::fake();

        $this->actingAs($admin)
            ->patchJson(route('registrations.status.update', ['module' => 'pelatihan', 'id' => $pelatihan->id]), [
                'status' => RegistrationStatus::SELESAI,
            ])
            ->assertOk()
            ->assertJson([
                'status' => RegistrationStatus::SELESAI,
                'email_sent' => false,
            ]);

        Mail::assertNothingSent();

        // Status Ditolak pada Magang -> kirim email ke pendaftar
        $magang = MagangRegistration::create([
            'code' => 'MGN-2026-9903',
            'name' => 'Bagas Pratama',
            'email' => 'bagas@example.com',
            'institution_origin' => 'Polije',
            'target_location' => 'Instalasi Farmasi',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-30',
            'duration' => '1 Bulan',
            'fee' => 350000,
            'status' => RegistrationStatus::MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->patchJson(route('registrations.status.update', ['module' => 'magang', 'id' => $magang->id]), [
                'status' => RegistrationStatus::DITOLAK,
                'status_note' => 'Kuota unit penuh.',
            ])
            ->assertOk()
            ->assertJson([
                'status' => RegistrationStatus::DITOLAK,
                'email_sent' => true,
            ]);

        Mail::assertSent(RegistrationStatusUpdatedMail::class, function (RegistrationStatusUpdatedMail $mail) {
            return $mail->hasTo('bagas@example.com')
                && $mail->status === RegistrationStatus::DITOLAK
                && $mail->registrationCode === 'MGN-2026-9903'
                && $mail->statusNote === 'Kuota unit penuh.';
        });

        // Status Terverifikasi pada Penelitian -> kirim email ke peneliti
        Mail::fake();

        $penelitian = PenelitianRegistration::create([
            'code' => 'PNL-2026-9904',
            'name' => 'dr. Lestari',
            'email' => 'lestari@example.com',
            'phone' => '081234567892',
            'institution_origin' => 'FK UNEJ',
            'institution_type' => 'Akademisi',
            'research_type' => 'Kuantitatif',
            'profession' => 'Staf Medis / Dokter',
            'research_title' => 'Evaluasi Mutu Pelayanan',
            'data_collection' => 'Penelitian',
            'satisfaction_score' => 3,
            'status' => RegistrationStatus::MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->patchJson(route('registrations.status.update', ['module' => 'penelitian', 'id' => $penelitian->id]), [
                'status' => RegistrationStatus::TERVERIFIKASI,
            ])
            ->assertOk()
            ->assertJson([
                'status' => RegistrationStatus::TERVERIFIKASI,
                'email_sent' => true,
            ]);

        Mail::assertSent(RegistrationStatusUpdatedMail::class, function (RegistrationStatusUpdatedMail $mail) {
            return $mail->hasTo('lestari@example.com')
                && $mail->status === RegistrationStatus::TERVERIFIKASI
                && $mail->registrationCode === 'PNL-2026-9904';
        });
    }

    public function test_locked_required_email_question_cannot_be_removed_or_made_optional_in_any_module(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $modules = [
            FormQuestion::MODULE_PELATIHAN => 'plt-7',
            FormQuestion::MODULE_MAGANG_MANDIRI => 'mgm-email',
            FormQuestion::MODULE_MAGANG_MITRA => 'mgt-email',
            FormQuestion::MODULE_PENELITIAN => 'pnl-email',
        ];

        foreach ($modules as $module => $emailKey) {
            $this->actingAs($admin)
                ->postJson(route('form-builder.sync', $module), [
                    'questions' => [
                        [
                            'id' => $emailKey,
                            'label' => 'Email Pribadi',
                            'type' => 'freetext',
                            'subtype' => 'text',
                            'required' => false,
                            'locked' => false,
                        ],
                        [
                            'id' => 'extra-field',
                            'label' => 'Keterangan Tambahan',
                            'type' => 'freetext',
                            'subtype' => 'text',
                            'required' => false,
                        ],
                    ],
                ])
                ->assertOk();

            $this->assertDatabaseHas('form_questions', [
                'module' => $module,
                'question_key' => $emailKey,
                'subtype' => 'email',
                'is_required' => true,
                'is_locked' => true,
            ]);
        }
    }
}
