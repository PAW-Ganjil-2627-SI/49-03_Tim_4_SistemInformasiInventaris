<?php

namespace Tests\Feature;

use App\Auth\User;
use App\Barang\Barang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_belum_login_diarahkan_ke_login_saat_akses_barang(): void
    {
        $this->get('/barang')->assertRedirect('/login');
    }

    public function test_guest_bisa_lihat_katalog_barang_tapi_tidak_bisa_crud(): void
    {
        $guest = User::factory()->create(['role' => User::ROLE_GUEST]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Kardus Packing',
            'kategori' => 'Kemasan',
            'spesifikasi' => '40x40x40 cm',
            'satuan_unit' => 'pcs',
        ]);

        $this->actingAs($guest)->get('/barang')->assertOk()->assertSee('Kardus Packing');
        $this->actingAs($guest)->get('/barang/create')->assertStatus(403);
        $this->actingAs($guest)->post('/barang', [
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Lakban',
            'kategori' => 'Kemasan',
            'satuan_unit' => 'roll',
        ])->assertStatus(403);
        $this->actingAs($guest)->delete("/barang/{$barang->kode_barang}")->assertStatus(403);
    }

    public function test_admin_dan_staff_bisa_crud_katalog_barang(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)->post('/barang', [
            'kode_barang' => 'BRG-010',
            'nama_barang' => 'Pallet Kayu',
            'kategori' => 'Logistik',
            'spesifikasi' => '120x100 cm',
            'satuan_unit' => 'unit',
        ])->assertRedirect('/barang');

        $this->assertDatabaseHas('katalog_barang', ['kode_barang' => 'BRG-010']);

        $this->actingAs($staff)->put('/barang/BRG-010', [
            'kode_barang' => 'BRG-010',
            'nama_barang' => 'Pallet Kayu Euro',
            'kategori' => 'Logistik',
            'spesifikasi' => '120x80 cm',
            'satuan_unit' => 'unit',
        ])->assertRedirect('/barang');

        $this->assertDatabaseHas('katalog_barang', ['nama_barang' => 'Pallet Kayu Euro']);

        $this->actingAs($staff)->delete('/barang/BRG-010')->assertRedirect('/barang');
        $this->assertDatabaseMissing('katalog_barang', ['kode_barang' => 'BRG-010']);
    }
}
