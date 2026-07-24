<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFeatureTest extends TestCase
{
    // RefreshDatabase memastikan database di-reset setiap kali test dijalankan
    use RefreshDatabase;

    public function test_public_can_create_order_successfully(): void
    {
        // 1. Setup Data: Buat produk aktif
        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'Produk untuk testing',
            'price' => 50000,
            'status' => 'active'
        ]);

        // 2. Siapkan Payload JSON yang persis dengan permintaan dokumen
        $payload = [
            'customer_name' => 'Budi Testing',
            'customer_email' => 'budi@mail.com',
            'items' => [
                [
                    'product_id' => $product->id,
                    'qty' => 2
                ]
            ]
        ];

        // 3. Eksekusi API
        $response = $this->postJson('/api/orders', $payload);

        // 4. Verifikasi Hasil
        // Pastikan HTTP status 201 Created
        $response->assertStatus(201); 
        
        // Pastikan total harga dihitung dengan benar (50000 * 2)
        $this->assertDatabaseHas('orders', [
            'customer_email' => 'budi@mail.com',
            'total_price' => 100000 
        ]);

        // Pastikan items masuk ke database
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'qty' => 2,
            'subtotal' => 100000
        ]);
    }

    public function test_order_fails_if_product_is_inactive(): void
    {
        $product = Product::create([
            'name' => 'Inactive Product',
            'price' => 50000,
            'status' => 'inactive' // Status tidak aktif
        ]);

        $payload = [
            'customer_name' => 'Budi',
            'customer_email' => 'budi@mail.com',
            'items' => [['product_id' => $product->id, 'qty' => 1]]
        ];

        $response = $this->postJson('/api/orders', $payload);

        // Pastikan sistem menolak dengan Bad Request (400)
        $response->assertStatus(400); 
    }
}