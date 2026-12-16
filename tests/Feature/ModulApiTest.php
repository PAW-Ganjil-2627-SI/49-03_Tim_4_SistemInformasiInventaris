<?php

namespace Tests\Feature;

use App\Auth\User;
use App\Rak\Rak;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModulApiTest extends TestCase
{
    use RefreshDatabase;

    private function authHeadersFor(User $user): array
    {
        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        return ['Authorization' => 'Bearer '.$login->json('token')];
    }

    private function makeUser(string $role): User
    {
        $factory = match ($role) {
            User::ROLE_ADMIN => User::factory()->admin(),
            User::ROLE_STAFF => User::factory()->staff(),
            default => User::factory(),
        };

        return $factory->create([
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_public_read_and_unauthenticated_write_to_other_modules_returns_401(): void
    {
        $this->getJson('/api/barang')->assertStatus(200);
        $this->getJson('/api/rak')->assertStatus(200);
        $this->getJson('/api/kendaraan')->assertStatus(200);

        $this->postJson('/api/barang', [])->assertStatus(401);
        $this->postJson('/api/rak', [])->assertStatus(401);
        $this->postJson('/api/kendaraan', [])->assertStatus(401);
    }

    public function test_barang_api_crud_and_role_permissions(): void
    {
        $adminHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_ADMIN));
        $staffHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_STAFF));
        $guestHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_GUEST));

        $payload = [
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Laptop Dell',
            'kategori' => 'Elektronik',
            'spesifikasi' => 'RAM 16GB SSD 512GB',
            'satuan_unit' => 'Unit',
        ];

        $this->postJson('/api/barang', $payload, $guestHeaders)->assertStatus(403);

        $this->postJson('/api/barang', $payload, $staffHeaders)
            ->assertStatus(201)
            ->assertJsonPath('data.kode_barang', 'BRG-001');

        $this->getJson('/api/barang', $guestHeaders)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/barang/BRG-001', $guestHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.nama_barang', 'Laptop Dell');

        $this->putJson('/api/barang/BRG-001', array_merge($payload, [
            'nama_barang' => 'Laptop Dell Updated',
        ]), $adminHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.nama_barang', 'Laptop Dell Updated');

        $this->deleteJson('/api/barang/BRG-001', [], $guestHeaders)->assertStatus(403);
        $this->deleteJson('/api/barang/BRG-001', [], $staffHeaders)->assertStatus(200);

        $this->assertDatabaseMissing('katalog_barang', ['kode_barang' => 'BRG-001']);
    }

    public function test_rak_api_crud_and_delete_restricted_to_admin(): void
    {
        $adminHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_ADMIN));
        $staffHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_STAFF));
        $guestHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_GUEST));

        $payload = [
            'kode' => 'R-01',
            'lorong' => 'A',
            'kapasitas' => 100,
            'terisi' => 25,
            'tipe' => 'Pallet',
        ];

        $this->postJson('/api/rak', $payload, $guestHeaders)->assertStatus(403);

        $this->postJson('/api/rak', $payload, $staffHeaders)
            ->assertStatus(201)
            ->assertJsonPath('data.kode', 'R-01');

        $this->getJson('/api/rak', $guestHeaders)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/rak/R-01', $guestHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.lorong', 'A');

        $this->putJson('/api/rak/R-01', [
            'lorong' => 'B',
            'kapasitas' => 100,
            'terisi' => 50,
            'tipe' => 'Shelving',
        ], $staffHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.lorong', 'B')
            ->assertJsonPath('data.terisi', 50);

        // Only admin can delete rak
        $this->deleteJson('/api/rak/R-01', [], $guestHeaders)->assertStatus(403);
        $this->deleteJson('/api/rak/R-01', [], $staffHeaders)->assertStatus(403);
        $this->deleteJson('/api/rak/R-01', [], $adminHeaders)->assertStatus(200);

        $this->assertDatabaseMissing('rak', ['kode' => 'R-01']);
    }

    public function test_kendaraan_api_crud_and_role_permissions(): void
    {
        $adminHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_ADMIN));
        $staffHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_STAFF));
        $guestHeaders = $this->authHeadersFor($this->makeUser(User::ROLE_GUEST));

        $payload = [
            'jenis_kendaraan' => 'Forklift',
            'nama_kendaraan' => 'Toyota Forklift 3T',
            'nomor_seri' => 'SN-FK-001',
            'kondisi' => 'Baik',
            'perawatan_terakhir' => '2026-12-01',
        ];

        $this->postJson('/api/kendaraan', $payload, $guestHeaders)->assertStatus(403);

        $create = $this->postJson('/api/kendaraan', $payload, $staffHeaders)
            ->assertStatus(201)
            ->assertJsonPath('data.nomor_seri', 'SN-FK-001');

        $id = $create->json('data.id');

        $this->getJson('/api/kendaraan', $guestHeaders)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/kendaraan/{$id}", $guestHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.nama_kendaraan', 'Toyota Forklift 3T');

        $this->putJson("/api/kendaraan/{$id}", array_merge($payload, [
            'kondisi' => 'Perawatan',
        ]), $adminHeaders)
            ->assertStatus(200)
            ->assertJsonPath('data.kondisi', 'Perawatan');

        $this->deleteJson("/api/kendaraan/{$id}", [], $guestHeaders)->assertStatus(403);
        $this->deleteJson("/api/kendaraan/{$id}", [], $staffHeaders)->assertStatus(200);

        $this->assertDatabaseMissing('kendaraan', ['id' => $id]);
    }
}
