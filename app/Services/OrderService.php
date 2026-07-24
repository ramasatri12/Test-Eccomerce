<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Exception;

class OrderService
{
    public function createOrder(array $data)
    {
        // Mulai Database Transaction
        DB::beginTransaction();

        try {
            $totalPrice = 0;
            $orderItems = [];

            // 1. Validasi produk dan siapkan data order items
            foreach ($data['items'] as $item) {
                // Gunakan lockForUpdate untuk mencegah race condition (opsional tapi bagus untuk e-commerce)
                $product = Product::where('id', $item['product_id'])->lockForUpdate()->first();

                // Hanya produk dengan status active
                if ($product->status !== 'active') {
                    throw new Exception("Produk {$product->name} sedang tidak aktif dan tidak dapat dibeli.");
                }

                $qty = $item['qty'];
                $price = $product->price; // Harga disimpan sebagai snapshot
                $subtotal = $qty * $price; // Subtotal = qty * price

                $totalPrice += $subtotal; // Total_price dihitung otomatis

                $orderItems[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            // 2. Buat record Order
            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'status' => 'pending',
                'total_price' => $totalPrice,
            ]);

            // 3. Masukkan Order Items menggunakan relasi
            $order->items()->createMany($orderItems);

            // Jika semua lancar, simpan permanen ke database
            DB::commit();

            return $order->load('items.product');

        } catch (Exception $e) {
            // Jika terjadi error (misal produk inactive atau database down), batalkan semua proses
            DB::rollBack();
            throw $e; 
        }
    }
}