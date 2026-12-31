<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BANK_TRANSFER = 'bank_transfer';
    case EWALLET = 'ewallet';
    case COD = 'cod';
    case STRIPE = 'stripe';

    public function label(): string
    {
        return match ($this) {
            self::BANK_TRANSFER => 'Transfer Bank / Virtual Account',
            self::EWALLET => 'E-Wallet (QRIS / GoPay / OVO)',
            self::COD => 'Bayar di Tempat (COD)',
            self::STRIPE => 'Kartu Kredit / Debit (Stripe)',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::BANK_TRANSFER => 'BCA, Mandiri, BNI, BRI — verifikasi otomatis',
            self::EWALLET => 'Scan QRIS atau bayar instan via e-wallet',
            self::COD => 'Bayar tunai langsung ke kurir saat barang tiba',
            self::STRIPE => 'Pembayaran kartu internasional aman melalui Stripe',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
