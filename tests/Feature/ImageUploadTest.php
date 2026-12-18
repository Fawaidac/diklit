<?php

namespace Tests\Feature;

use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_upload_rejects_files_larger_than_2mb(): void
    {
        Storage::fake('public');

        $oversizedFile = UploadedFile::fake()->create('bukti-besar.jpg', 2500, 'image/jpeg');

        $response = $this->from(route('public.pelatihan.form'))->post(route('public.pelatihan.store'), [
            'answers' => [
                'plt-1' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'plt-2' => 'Ns. Budi Santoso',
                'plt-3' => '3509191204940002',
                'plt-4' => 'RSUD Kalisat',
                'plt-5' => 'Jl. Mawar No. 1',
                'plt-6' => '081234567890',
                'plt-7' => 'budi@example.com',
                'plt-8' => $oversizedFile,
                'plt-9' => '1500000',
            ],
        ]);

        $response->assertRedirect(route('public.pelatihan.form'));
        $response->assertSessionHasErrors('answers.plt-8');
        $this->assertSame(0, PelatihanRegistration::count());
    }

    public function test_uploaded_image_is_compressed_to_around_half_size_and_previewable_in_data(): void
    {
        Storage::fake('public');

        $rawImage = $this->createRealisticTestJpeg(900, 600);
        $originalSize = strlen($rawImage);
        $tmpPath = sys_get_temp_dir() . '/test_upload_' . uniqid() . '.jpg';
        file_put_contents($tmpPath, $rawImage);

        $uploaded = new UploadedFile($tmpPath, 'bukti-bayar.jpg', 'image/jpeg', null, true);

        $this->post(route('public.pelatihan.store'), [
            'answers' => [
                'plt-1' => 'BTCLS (Basic Trauma Cardiac Life Support)',
                'plt-2' => 'Ns. Siti Aminah',
                'plt-3' => '3509191204940009',
                'plt-4' => 'RSD dr. Soebandi',
                'plt-5' => 'Jl. Soebandi No. 124',
                'plt-6' => '081234567899',
                'plt-7' => 'siti@example.com',
                'plt-8' => $uploaded,
                'plt-9' => '1750000',
            ],
        ])->assertRedirect(route('public.pelatihan.form'));

        @unlink($tmpPath);

        $record = PelatihanRegistration::firstOrFail();
        Storage::disk('public')->assertExists($record->payment_proof_path);

        $compressedSize = Storage::disk('public')->size($record->payment_proof_path);
        $this->assertLessThanOrEqual((int) ceil($originalSize * 0.55), $compressedSize);

        $this->assertSame(asset('storage/' . $record->payment_proof_path), $record->toTableArray()['payment_proof_url']);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $dataResponse = $this->actingAs($admin)->get(route('pelatihan.data'));
        $dataResponse->assertOk();
        $dataResponse->assertSee('image-lightbox-modal');
        $dataResponse->assertSee(json_encode(asset('storage/' . $record->payment_proof_path)), false);
    }

    public function test_penelitian_uploaded_images_are_compressed_and_exposed_for_preview(): void
    {
        Storage::fake('public');

        $rawSocial = $this->createRealisticTestJpeg(800, 600);
        $rawPayment = $this->createRealisticTestJpeg(800, 600);
        $socialSize = strlen($rawSocial);
        $paymentSize = strlen($rawPayment);

        $socialTmp = sys_get_temp_dir() . '/test_social_' . uniqid() . '.jpg';
        $paymentTmp = sys_get_temp_dir() . '/test_pay_' . uniqid() . '.jpg';
        file_put_contents($socialTmp, $rawSocial);
        file_put_contents($paymentTmp, $rawPayment);

        $this->post(route('public.penelitian.store'), [
            'answers' => [
                'pnl-email' => 'andi@example.com',
                'pnl-1' => 'dr. Andi Wijaya',
                'pnl-2' => '081234567000',
                'pnl-3' => 'Universitas Jember',
                'pnl-4' => 'Akademisi',
                'pnl-5' => 'Kuantitatif',
                'pnl-6' => 'Mahasiswa',
                'pnl-7' => 'Mahasiswa S2',
                'pnl-8' => 'Studi Evaluasi Mutu Layanan',
                'pnl-9' => 'Penelitian',
                'pnl-10' => '3',
                'pnl-11' => new UploadedFile($socialTmp, 'follow.jpg', 'image/jpeg', null, true),
                'pnl-12' => new UploadedFile($paymentTmp, 'bayar.jpg', 'image/jpeg', null, true),
            ],
        ])->assertRedirect(route('public.penelitian.form'));

        @unlink($socialTmp);
        @unlink($paymentTmp);

        $record = PenelitianRegistration::firstOrFail();
        $this->assertLessThanOrEqual((int) ceil($socialSize * 0.55), Storage::disk('public')->size($record->social_proof_path));
        $this->assertLessThanOrEqual((int) ceil($paymentSize * 0.55), Storage::disk('public')->size($record->payment_proof_path));

        $tableRow = $record->toTableArray();
        $this->assertSame(asset('storage/' . $record->social_proof_path), $tableRow['social_proof_url']);
        $this->assertSame(asset('storage/' . $record->payment_proof_path), $tableRow['payment_proof_url']);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('penelitian.data'))
            ->assertOk()
            ->assertSee('image-lightbox-modal')
            ->assertSee(json_encode(asset('storage/' . $record->social_proof_path)), false)
            ->assertSee(json_encode(asset('storage/' . $record->payment_proof_path)), false);
    }

    private function createRealisticTestJpeg(int $width, int $height): string
    {
        $img = imagecreatetruecolor($width, $height);
        for ($y = 0; $y < $height; $y += 4) {
            for ($x = 0; $x < $width; $x += 4) {
                $color = imagecolorallocate($img, ($x + $y) % 255, ($x * 3) % 255, ($y * 5) % 255);
                imagefilledrectangle($img, $x, $y, $x + 3, $y + 3, $color);
            }
        }
        ob_start();
        imagejpeg($img, null, 95);
        $bytes = ob_get_clean();
        imagedestroy($img);

        return (string) $bytes;
    }
}
