<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Nomor WhatsApp / HP');
        $response->assertSee('Alamat Lengkap Pengiriman');
    }

    public function test_new_users_register_as_customer_with_verified_address_and_redirect_to_catalog(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Ikan Sepat No. 30, Pesawahan',
            'city' => 'Telukbetung Selatan, Bandar Lampung',
            'postal_code' => '35223',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $user = auth()->user();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('Jl. Ikan Sepat No. 30, Pesawahan', $user->address);
        $this->assertSame('Telukbetung Selatan, Bandar Lampung', $user->city);
        $this->assertSame('35223', $user->postal_code);
        $this->assertNotNull($user->address_verified_at);
        $this->assertTrue($user->hasVerifiedAddress());

        $response->assertRedirect(route('catalog.index', absolute: false));
    }
}
