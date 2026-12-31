<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $vouchers = [
            [
                'code' => 'ARKANA10',
                'name' => 'Diskon 10% Semua Produk',
                'type' => 'percentage',
                'value' => 10,
                'min_purchase' => 100000,
                'max_discount' => 250000,
                'usage_limit' => 500,
                'used_count' => 12,
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'HEMAT50K',
                'name' => 'Potongan Langsung Rp 50.000',
                'type' => 'fixed',
                'value' => 50000,
                'min_purchase' => 300000,
                'max_discount' => null,
                'usage_limit' => 200,
                'used_count' => 5,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(['code' => $voucher['code']], $voucher);
        }
    }
}
