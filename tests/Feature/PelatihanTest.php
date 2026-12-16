<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelatihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelatihan_pendaftaran_page_loads_successfully(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('pelatihan.pendaftaran'));

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Pelatihan');
        $response->assertSee('Nama Pelatihan');
        $response->assertSee('Nama Lengkap (Beserta Gelar)');
        $response->assertSee('NIK (Nomor Induk KTP)');
        $response->assertSee('Nominal Pembayaran');
        $response->assertSee('bg-light-primary-container text-white');
    }

    public function test_pelatihan_data_page_loads_successfully(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get(route('pelatihan.data'));

        $response->assertStatus(200);
        $response->assertSee('Data Pelatihan');
        $response->assertSee('Ns. Budi Santoso, S.Kep');
        $response->assertSee('Semua Pelatihan');
        $response->assertSee('CSV');
    }

    public function test_magang_pages_load_successfully(): void
    {
        $admin = User::factory()->create();

        $pendaftaran = $this->actingAs($admin)->get(route('magang.pendaftaran'));
        $pendaftaran->assertStatus(200);
        $pendaftaran->assertSee('Pendaftaran Magang');
        $pendaftaran->assertSee('Asal Instansi');
        $pendaftaran->assertSee('Mandiri');
        $pendaftaran->assertSee('Tujuan Lokasi Magang');
        $pendaftaran->assertSee('Tanggal Magang');
        $pendaftaran->assertSee('Lama Magang');

        $data = $this->actingAs($admin)->get(route('magang.data'));
        $data->assertStatus(200);
        $data->assertSee('Data Magang');
        $data->assertSee('Aulia Rahman Hakim');
        $data->assertSee('Semua Lokasi Magang');
    }

    public function test_penelitian_pages_load_successfully(): void
    {
        $admin = User::factory()->create();

        $pendaftaran = $this->actingAs($admin)->get(route('penelitian.pendaftaran'));
        $pendaftaran->assertStatus(200);
        $pendaftaran->assertSee('Pendaftaran Penelitian');
        $pendaftaran->assertSee('Asal Institusi Peneliti');
        $pendaftaran->assertSee('Judul Penelitian');
        $pendaftaran->assertSee('Follow Media Sosial RSD dr. Soebandi Jember');

        $data = $this->actingAs($admin)->get(route('penelitian.data'));
        $data->assertStatus(200);
        $data->assertSee('Data Penelitian');
        $data->assertSee('dr. Siti Rahmawati');
        $data->assertSee('Semua Institusi');
        $data->assertSee('Judul &amp; Jenis Penelitian', false);
    }
}
