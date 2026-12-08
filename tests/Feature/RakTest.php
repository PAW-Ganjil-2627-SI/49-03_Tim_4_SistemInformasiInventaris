<?php

namespace Tests\Feature;

use App\Auth\User;
use App\Models\Rak;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RakTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_belum_login_diarahkan_ke_login_saat_akses_rak(): void
    {
        $this->get('/rak')->assertRedirect('/login');
    }

    public function test_guest_bisa_lihat_rak_tapi_tidak_bisa_tambah_atau_hapus(): void
    {
        $guest = User::factory()->create(['role' => User::ROLE_GUEST]);
        $rak = Rak::create([
            'kode' => 'A101',
            'lorong' => 'Lorong A',
            'kapasitas' => 1000,
            'terisi' => 500,
            'tipe' => 'Pallet Rack',
        ]);

        $this->actingAs($guest)->get('/rak')->assertOk()->assertSee('A101')->assertSee('Hanya lihat');
        $this->actingAs($guest)->get('/rak/tambah')->assertStatus(403);
        $this->actingAs($guest)->delete("/rak/{$rak->kode}")->assertStatus(403);
    }

    public function test_staff_bisa_tambah_dan_edit_rak_tapi_hanya_admin_bisa_hapus(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($staff)->post('/rak', [
            'kode' => 'B202',
            'lorong' => 'Lorong B',
            'kapasitas' => 1000,
            'terisi' => 850,
            'tipe' => 'Shelving',
        ])->assertRedirect('/rak');

        $this->assertDatabaseHas('rak', ['kode' => 'B202']);
        $this->actingAs($staff)->get('/rak')->assertSee('Hampir Penuh');

        $this->actingAs($staff)->put('/rak/B202', [
            'lorong' => 'Lorong B',
            'kapasitas' => 1000,
            'terisi' => 1000,
            'tipe' => 'Shelving',
        ])->assertRedirect('/rak');

        $this->assertDatabaseHas('rak', ['kode' => 'B202', 'terisi' => 1000]);

        $this->actingAs($staff)->delete('/rak/B202')->assertStatus(403);
        $this->actingAs($admin)->delete('/rak/B202')->assertRedirect('/rak');
        $this->assertDatabaseMissing('rak', ['kode' => 'B202']);
    }
}
