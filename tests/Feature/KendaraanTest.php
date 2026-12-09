<?php

namespace Tests\Feature;

use App\Auth\User;
use App\Kendaraan\Kendaraan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KendaraanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_belum_login_diarahkan_ke_login_saat_akses_kendaraan(): void
    {
        $this->get('/kendaraan')->assertRedirect('/login');
    }

    public function test_guest_bisa_lihat_kendaraan_tapi_tidak_bisa_crud(): void
    {
        $guest = User::factory()->create(['role' => User::ROLE_GUEST]);
        $kendaraan = Kendaraan::create([
            'jenis_kendaraan' => 'Forklift',
            'nama_kendaraan' => 'Toyota 8FGCU25',
            'nomor_seri' => 'FL-001',
            'kondisi' => 'Baik',
            'perawatan_terakhir' => '2026-12-01',
        ]);

        $this->actingAs($guest)->get('/kendaraan')->assertOk()->assertSee('Toyota 8FGCU25');
        $this->actingAs($guest)->get('/kendaraan/tambah')->assertStatus(403);
        $this->actingAs($guest)->post('/kendaraan', [
            'jenis_kendaraan' => 'Troli',
            'nama_kendaraan' => 'Troli Gudang',
            'nomor_seri' => 'TR-001',
            'kondisi' => 'Baik',
            'perawatan_terakhir' => '2026-12-01',
        ])->assertStatus(403);
        $this->actingAs($guest)->delete("/kendaraan/{$kendaraan->id}")->assertStatus(403);
    }

    public function test_admin_dan_staff_bisa_crud_kendaraan(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)->post('/kendaraan', [
            'jenis_kendaraan' => 'Pick-up',
            'nama_kendaraan' => 'Mitsubishi L300',
            'nomor_seri' => 'PU-101',
            'kondisi' => 'Baik',
            'perawatan_terakhir' => '2026-12-05',
        ])->assertRedirect('/kendaraan');

        $this->assertDatabaseHas('kendaraan', ['nomor_seri' => 'PU-101']);

        $kendaraan = Kendaraan::where('nomor_seri', 'PU-101')->firstOrFail();

        $this->actingAs($staff)->put("/kendaraan/{$kendaraan->id}", [
            'jenis_kendaraan' => 'Pick-up',
            'nama_kendaraan' => 'Mitsubishi L300 Box',
            'nomor_seri' => 'PU-101',
            'kondisi' => 'Perlu Perbaikan',
            'perawatan_terakhir' => '2026-12-08',
        ])->assertRedirect('/kendaraan');

        $this->assertDatabaseHas('kendaraan', [
            'id' => $kendaraan->id,
            'nama_kendaraan' => 'Mitsubishi L300 Box',
            'kondisi' => 'Perlu Perbaikan',
        ]);

        $this->actingAs($staff)->delete("/kendaraan/{$kendaraan->id}")->assertRedirect('/kendaraan');
        $this->assertDatabaseMissing('kendaraan', ['id' => $kendaraan->id]);
    }
}
