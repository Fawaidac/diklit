<?php

namespace Tests\Feature;

use App\Models\FormQuestion;
use App\Models\MagangRegistration;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Models\PendidikanMitra;
use App\Models\PenelitianRegistration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('pelatihan.data'))->assertRedirect(route('login'));
        $this->get(route('magang.pendaftaran'))->assertRedirect(route('login'));
        $this->get(route('penelitian.data'))->assertRedirect(route('login'));
    }

    public function test_direktur_can_only_view_dashboard_and_cannot_access_admin_modules(): void
    {
        $direktur = User::factory()->direktur()->create([
            'name' => 'Direktur RSD',
            'username' => 'direktur',
        ]);

        $dashboard = $this->actingAs($direktur)->get(route('dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Dashboard');
        $dashboard->assertSee('Direktur');
        $dashboard->assertSee('newsoebandi.png');
        $dashboard->assertDontSee('id="nav-pelatihan"', false);
        $dashboard->assertDontSee('id="nav-magang"', false);
        $dashboard->assertDontSee('id="nav-penelitian"', false);

        $this->actingAs($direktur)->get(route('pelatihan.pendaftaran'))->assertForbidden();
        $this->actingAs($direktur)->get(route('pelatihan.data'))->assertForbidden();
        $this->actingAs($direktur)->get(route('magang.pendaftaran'))->assertForbidden();
        $this->actingAs($direktur)->get(route('magang.data'))->assertForbidden();
        $this->actingAs($direktur)->get(route('penelitian.pendaftaran'))->assertForbidden();
        $this->actingAs($direktur)->get(route('penelitian.data'))->assertForbidden();
    }

    public function test_admin_has_full_access_across_dashboard_and_all_modules(): void
    {
        $admin = User::factory()->create([
            'name' => 'Achmad Fawaid',
            'username' => 'admin',
            'role' => User::ROLE_ADMIN,
        ]);

        $dashboard = $this->actingAs($admin)->get(route('dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('id="nav-pelatihan"', false);
        $dashboard->assertSee('id="nav-magang"', false);
        $dashboard->assertSee('id="nav-penelitian"', false);

        $this->actingAs($admin)->get(route('pelatihan.pendaftaran'))->assertOk();
        $this->actingAs($admin)->get(route('pelatihan.data'))->assertOk();
        $this->actingAs($admin)->get(route('magang.pendaftaran'))->assertOk();
        $this->actingAs($admin)->get(route('magang.data'))->assertOk();
        $this->actingAs($admin)->get(route('penelitian.pendaftaran'))->assertOk();
        $this->actingAs($admin)->get(route('penelitian.data'))->assertOk();
    }

    public function test_database_seeder_populates_roles_and_domain_models(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => User::ROLE_ADMIN]);
        $this->assertDatabaseHas('users', ['username' => 'direktur', 'role' => User::ROLE_DIREKTUR]);

        $this->assertSame(9, FormQuestion::forModule(FormQuestion::MODULE_PELATIHAN)->count());
        $this->assertSame(16, FormQuestion::forModule(FormQuestion::MODULE_MAGANG_MANDIRI)->count());
        $this->assertSame(14, FormQuestion::forModule(FormQuestion::MODULE_MAGANG_MITRA)->count());
        $this->assertSame(13, FormQuestion::forModule(FormQuestion::MODULE_PENELITIAN)->count());

        $this->assertSame(4, Pelatihan::count());
        $this->assertSame(4, PelatihanRegistration::count());
        $this->assertSame(4, MagangRegistration::count());
        $this->assertSame(4, PenelitianRegistration::count());
        $this->assertSame(4, PendidikanMitra::count());

        $firstRegistration = PelatihanRegistration::with('pelatihan')->first();
        $this->assertNotNull($firstRegistration?->pelatihan);

        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('pelatihan.data'))->assertOk()->assertSee('Ns. Budi Santoso, S.Kep');
        $this->actingAs($admin)->get(route('magang.data', ['tab' => 'mandiri']))->assertOk()->assertSee('Dimas Aditya Pratama');
        $this->actingAs($admin)->get(route('magang.data', ['tab' => 'mitra']))->assertOk()->assertSee('Aulia Rahman Hakim');
        $this->actingAs($admin)->get(route('penelitian.data'))->assertOk()->assertSee('dr. Siti Rahmawati');
    }
}
