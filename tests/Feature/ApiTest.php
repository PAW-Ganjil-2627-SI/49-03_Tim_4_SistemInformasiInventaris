<?php

namespace Tests\Feature;

use App\Auth\User;
use App\Vendor\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function sampleVendorPayload(array $overrides = []): array
    {
        return array_merge([
            'code' => 'VND-001',
            'name' => 'PT Maju Jaya',
            'office_address' => 'Jl. Merdeka No. 10, Jakarta',
            'email' => 'info@majujaya.co.id',
            'phone' => '021-5551234',
            'tax_id' => '01.234.567.8-901.000',
            'business_license_number' => 'NIB-123456789',
            'status' => 'active',
            'pic_name' => 'Budi Santoso',
            'pic_position' => 'Account Manager',
            'pic_email' => 'budi@majujaya.co.id',
            'pic_phone' => '081234567890',
        ], $overrides);
    }

    public function test_user_can_register_and_receive_bearer_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Budi',
            'email' => '  BUDI@Example.com ',
            'role' => 'admin',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'name', 'email', 'role'],
            ])
            ->assertJsonPath('user.role', 'guest')
            ->assertJsonMissingPath('user.api_token');

        $token = $response->json('token');
        $this->assertNotEmpty($token);

        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'guest',
            'api_token' => hash('sha256', $token),
        ]);
    }

    public function test_user_can_login_and_wrong_password_returns_401(): void
    {
        User::create([
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $badLogin = $this->postJson('/api/login', [
            'email' => 'siti@example.com',
            'password' => 'wrongpass',
        ]);

        $badLogin->assertStatus(401)
            ->assertJson(['message' => 'Email atau password salah.']);

        $goodLogin = $this->postJson('/api/login', [
            'email' => 'SITI@example.com',
            'password' => 'secret123',
        ]);

        $goodLogin->assertStatus(200)
            ->assertJsonStructure(['message', 'token', 'user' => ['id', 'name', 'email']])
            ->assertJsonMissingPath('user.api_token');
    }

    public function test_public_read_and_unauthenticated_write_to_vendors_returns_401(): void
    {
        $this->getJson('/api/vendors')->assertStatus(200);

        $this->postJson('/api/vendors', $this->sampleVendorPayload())
            ->assertStatus(401)
            ->assertJson(['message' => 'Token tidak valid atau belum login.']);

        $this->postJson('/api/vendors', $this->sampleVendorPayload(), ['Authorization' => 'Bearer invalid-token'])
            ->assertStatus(401);
    }

    public function test_admin_can_fetch_me_perform_vendor_crud_and_logout(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ]);

        $token = $login->json('token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->getJson('/api/me', $headers)
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'admin@example.com')
            ->assertJsonPath('user.role', 'admin')
            ->assertJsonMissingPath('user.api_token');

        $create = $this->postJson('/api/vendors', $this->sampleVendorPayload(), $headers);
        $create->assertStatus(201)
            ->assertJsonPath('data.code', 'VND-001');
        $vendorId = $create->json('data.id');

        $this->getJson('/api/vendors', $headers)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/vendors/{$vendorId}", $headers)
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'PT Maju Jaya');

        $this->putJson("/api/vendors/{$vendorId}", $this->sampleVendorPayload([
            'name' => 'PT Maju Jaya Updated',
            'status' => 'inactive',
        ]), $headers)
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'PT Maju Jaya Updated')
            ->assertJsonPath('data.status', 'inactive');

        $this->deleteJson("/api/vendors/{$vendorId}", [], $headers)
            ->assertStatus(200);

        $this->assertDatabaseMissing('vendors', ['id' => $vendorId]);

        $this->postJson('/api/logout', [], $headers)
            ->assertStatus(200)
            ->assertJson(['message' => 'Berhasil logout.']);

        $this->getJson('/api/me', $headers)
            ->assertStatus(401);
    }

    public function test_guest_role_has_read_only_api_access_and_cannot_mutate_vendors(): void
    {
        $vendor = Vendor::create($this->sampleVendorPayload());

        $register = $this->postJson('/api/register', [
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $headers = ['Authorization' => 'Bearer '.$register->json('token')];

        $this->getJson('/api/vendors', $headers)->assertStatus(200)->assertJsonCount(1, 'data');
        $this->getJson("/api/vendors/{$vendor->id}", $headers)->assertStatus(200);

        $this->postJson('/api/vendors', $this->sampleVendorPayload(['code' => 'VND-002']), $headers)->assertStatus(403);
        $this->putJson("/api/vendors/{$vendor->id}", $this->sampleVendorPayload(['name' => 'Blocked']), $headers)->assertStatus(403);
        $this->deleteJson("/api/vendors/{$vendor->id}", [], $headers)->assertStatus(403);
    }
}
