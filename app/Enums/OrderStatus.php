<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING_PAYMENT = 'pending_payment';
    case PAID = 'paid';
    case BEING_PACKED = 'being_packed';
    case SHIPPED = 'shipped';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::PAID => 'Sudah Dibayar',
            self::BEING_PACKED => 'Sedang Dikemas',
            self::SHIPPED => 'Sedang Dikirim',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => 'bg-amber-100 text-amber-800 border-amber-200',
            self::PAID => 'bg-sky-100 text-sky-800 border-sky-200',
            self::BEING_PACKED => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::SHIPPED => 'bg-cyan-100 text-cyan-800 border-cyan-200',
            self::COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
        };
    }

    public function stepIndex(): int
    {
        return match ($this) {
            self::PENDING_PAYMENT => 0,
            self::PAID => 1,
            self::BEING_PACKED => 2,
            self::SHIPPED => 3,
            self::COMPLETED => 4,
            self::CANCELLED => -1,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function fromLegacy(?string $status): self
    {
        return match (strtolower(trim((string) $status))) {
            'pending', 'pending_payment' => self::PENDING_PAYMENT,
            'paid' => self::PAID,
            'being packed', 'being_packed' => self::BEING_PACKED,
            'on_the_way', 'on the way', 'shipped' => self::SHIPPED,
            'completed' => self::COMPLETED,
            'cancelled', 'canceled' => self::CANCELLED,
            default => self::PENDING_PAYMENT,
        };
    }
}
