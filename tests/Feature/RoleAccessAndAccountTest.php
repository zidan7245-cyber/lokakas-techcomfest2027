<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessAndAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_and_product_detail_display_gucci_footer_sdg8_and_checkout_cta(): void
    {
        $category = Category::create(['name' => 'T-Shirts', 'slug' => 't-shirts']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'DEEPWAVE Boxy Tee',
            'description' => 'Kaos streetwear lokal.',
            'cost_price' => 65000,
            'selling_price' => 139000,
            'stock' => 12,
        ]);

        $catalogResponse = $this->get(route('catalog.index'));
        $catalogResponse->assertOk();
        $catalogResponse->assertSee('SDG 8');
        $catalogResponse->assertSee('Jelajahi Koleksi', false);
        $catalogResponse->assertSee('Kunjungi Store Kami');
        $catalogResponse->assertSee('DEEPWAVE STUDIO · POWERED BY LOKAKAS');
        $catalogResponse->assertSee('Store Locator');
        $catalogResponse->assertSee('Buka Titik Lokasi');
        $catalogResponse->assertSee('Jl. Ikan Sepat No. 30, Pesawahan, Kec. Telukbetung Selatan, Kota Bandar Lampung');
        $catalogResponse->assertSee('https://wa.me/6282382262838');
        $catalogResponse->assertSee('https://www.google.com/maps/search/?api=1&query=Jl.+Ikan+Sepat+No.+30+Pesawahan+Telukbetung+Selatan+Bandar+Lampung', false);
        $catalogResponse->assertSee('maps.google.com/maps');
        $catalogResponse->assertSee('images/logo-deepwave.png');

        $detailResponse = $this->get(route('catalog.show', $product));
        $detailResponse->assertOk();
        $detailResponse->assertSee('BELI SEKARANG');
        $detailResponse->assertSee(route('login'));
        $detailResponse->assertSee('Hubungi Client Services');
        $detailResponse->assertSee('6282382262838');
        $detailResponse->assertSee('Kunjungi Store Kami');
        $detailResponse->assertDontSee('orderWhatsApp');
        $detailResponse->assertSee('images/logo-deepwave.png');
    }

    public function test_customer_can_verify_address_and_checkout_uses_or_auto_saves_verified_address(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Jidan']);
        $customerWithoutAddress = User::factory()->create(['name' => 'Raka Pratama']);
        $category = Category::create(['name' => 'Outerwear', 'slug' => 'outerwear']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'LOCAL CORE Heavyweight Hoodie',
            'description' => 'Hoodie fleece 330gsm.',
            'cost_price' => 125000,
            'selling_price' => 259000,
            'stock' => 10,
        ]);

        // Tamu tidak bisa checkout langsung
        $this->post(route('checkout.store', $product), [
            'quantity' => 1,
            'phone' => '081234567890',
            'shipping_address' => 'Jl. Sudirman No. 10, Bandar Lampung',
            'payment_method' => 'QRIS',
        ])->assertRedirect(route('login'));

        // Akun tanpa alamat melihat peringatan di /akun
        $this->actingAs($customerWithoutAddress)
            ->get(route('account.index'))
            ->assertOk()
            ->assertSee('LENGKAPI & VERIFIKASI ALAMAT');

        // Customer checkout saat belum punya alamat -> otomatis simpan & verifikasi ke profil users
        $checkoutResponse = $this->actingAs($customerWithoutAddress)->post(route('checkout.store', $product), [
            'quantity' => 2,
            'phone' => '082382262838',
            'shipping_address' => 'Jl. ZA Pagar Alam No. 45, Kedaton, Bandar Lampung',
            'payment_method' => 'QRIS',
        ]);

        $checkoutResponse->assertRedirect(route('account.index'));
        $checkoutResponse->assertSessionHas('success');

        $customerWithoutAddress->refresh();
        $this->assertTrue($customerWithoutAddress->hasVerifiedAddress());
        $this->assertSame('082382262838', $customerWithoutAddress->phone);
        $this->assertSame('Jl. ZA Pagar Alam No. 45, Kedaton, Bandar Lampung', $customerWithoutAddress->address);

        $product->refresh();
        $this->assertSame(8, $product->stock);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $this->assertStringStartsWith('DW-', $transaction->order_code);
        $this->assertSame($customerWithoutAddress->id, $transaction->user_id);
        $this->assertSame(518000, $transaction->total_price);
        $this->assertSame(268000, $transaction->total_profit);
        $this->assertSame(Transaction::STATUS_DIKEMAS, $transaction->status);
        $this->assertSame('QRIS', $transaction->payment_method);

        // Halaman detail sekarang pre-fill alamat terverifikasi + tombol "Gunakan alamat lain"
        $this->actingAs($customerWithoutAddress)
            ->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('ALAMAT TERVERIFIKASI')
            ->assertSee('Gunakan alamat lain');

        // Halaman /akun menampilkan badge ALAMAT TERVERIFIKASI & tracking
        $accountBefore = $this->actingAs($customerWithoutAddress)->get(route('account.index'));
        $accountBefore->assertOk();
        $accountBefore->assertSee('ALAMAT TERVERIFIKASI');
        $accountBefore->assertSee($transaction->order_code);
        $accountBefore->assertSee('Sedang Dikemas');
        $accountBefore->assertSee('Jl. ZA Pagar Alam No. 45, Kedaton, Bandar Lampung');
        $accountBefore->assertSee('2 - 3 Hari Kerja');

        // Customer juga dapat memperbarui alamat lewat PATCH /akun/alamat
        $this->actingAs($customerWithoutAddress)
            ->patch(route('account.address.update'), [
                'phone' => '081111222333',
                'address' => 'Jl. Ikan Sepat No. 30',
                'city' => 'Telukbetung Selatan, Bandar Lampung',
                'postal_code' => '35223',
            ])
            ->assertRedirect(route('account.index'))
            ->assertSessionHas('success');

        $customerWithoutAddress->refresh();
        $this->assertSame('081111222333', $customerWithoutAddress->phone);
        $this->assertSame('Jl. Ikan Sepat No. 30, Telukbetung Selatan, Bandar Lampung 35223', $customerWithoutAddress->formattedShippingAddress());

        // Customer tidak bisa mengubah status transaksi
        $this->actingAs($customerWithoutAddress)
            ->patch(route('admin.transactions.update', $transaction), [
                'status' => Transaction::STATUS_DIKIRIM,
                'estimated_arrival' => 'Hari ini',
            ])
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHas('error');

        // Admin (Jidan) ubah status ke "dikirim"
        $this->actingAs($admin)
            ->patch(route('admin.transactions.update', $transaction), [
                'status' => Transaction::STATUS_DIKIRIM,
                'estimated_arrival' => 'Besok, 18.00 WIB',
            ])
            ->assertRedirect(route('admin.transactions.index'))
            ->assertSessionHas('success');

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_DIKIRIM, $transaction->status);
        $this->assertSame('Besok, 18.00 WIB', $transaction->estimated_arrival);

        // Status di /akun customer ikut berubah real-time
        $accountAfter = $this->actingAs($customerWithoutAddress)->get(route('account.index'));
        $accountAfter->assertOk();
        $accountAfter->assertSee('Dalam Pengiriman');
        $accountAfter->assertSee('Besok, 18.00 WIB');
    }

    public function test_customer_is_redirected_from_admin_routes_with_error_message(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHas('error');

        $this->actingAs($customer)
            ->get(route('admin.products.index'))
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHas('error');
    }

    public function test_admin_can_access_dashboard_products_and_transactions(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('images/logo-deepwave.png');
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.transactions.index'))->assertOk();
    }

    public function test_guest_cannot_access_customer_account_page(): void
    {
        $this->get(route('account.index'))->assertRedirect(route('login'));
    }

    public function test_customer_can_only_view_own_transactions_on_account_page(): void
    {
        $customer = User::factory()->create(['name' => 'Budi Santoso']);
        $otherCustomer = User::factory()->create(['name' => 'Sari Wijaya']);

        $category = Category::create(['name' => 'Outerwear', 'slug' => 'outerwear']);
        $ownProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'DEEPWAVE Hoodie',
            'description' => 'Hoodie fleece lokal.',
            'cost_price' => 120000,
            'selling_price' => 250000,
            'stock' => 10,
        ]);
        $otherProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Varsity Jacket Other',
            'description' => 'Jaket varsity.',
            'cost_price' => 150000,
            'selling_price' => 300000,
            'stock' => 5,
        ]);

        Transaction::create([
            'order_code' => 'DW-20260001',
            'product_id' => $ownProduct->id,
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'shipping_address' => 'Bandar Lampung',
            'payment_method' => 'QRIS',
            'quantity' => 2,
            'total_price' => 500000,
            'total_profit' => 260000,
            'status' => Transaction::STATUS_DIKEMAS,
            'estimated_arrival' => '2 - 3 Hari Kerja',
        ]);

        Transaction::create([
            'order_code' => 'DW-20260002',
            'product_id' => $otherProduct->id,
            'user_id' => $otherCustomer->id,
            'customer_name' => $otherCustomer->name,
            'shipping_address' => 'Metro',
            'payment_method' => 'COD',
            'quantity' => 1,
            'total_price' => 300000,
            'total_profit' => 150000,
            'status' => Transaction::STATUS_DIKEMAS,
            'estimated_arrival' => '2 - 3 Hari Kerja',
        ]);

        $response = $this->actingAs($customer)->get(route('account.index'));

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('DW-20260001');
        $response->assertSee('DEEPWAVE Hoodie');
        $response->assertDontSee('Varsity Jacket Other');
        $response->assertDontSee('DW-20260002');
    }

    public function test_auth_pages_render_without_default_laravel_logo(): void
    {
        $login = $this->get(route('login'));
        $login->assertOk();
        $login->assertDontSee('x-application-logo');
        $login->assertSee('DEEPWAVE');
        $login->assertSee('images/logo-deepwave.png');

        $register = $this->get(route('register'));
        $register->assertOk();
        $register->assertDontSee('x-application-logo');
        $register->assertSee('DEEPWAVE');
    }
}
