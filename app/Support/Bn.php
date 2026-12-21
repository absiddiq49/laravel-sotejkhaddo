<?php

namespace App\Support;

class Bn
{
    public static function num(int|float|string $value): string
    {
        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'],
            (string) $value
        );
    }

    public static function taka(int|float $amount): string
    {
        return '৳'.self::num(number_format((float) $amount));
    }

    public static function districts(): array
    {
        return [
            'ঢাকা', 'রাজশাহী', 'চট্টগ্রাম', 'সিলেট', 'খুলনা',
            'বরিশাল', 'রংপুর', 'ময়মনসিংহ', 'গাজীপুর', 'নারায়ণগঞ্জ',
            'কুমিল্লা', 'বগুড়া', 'যশোর', 'দিনাজপুর', 'নোয়াখালী',
            'টাঙ্গাইল', 'ফরিদপুর', 'নরসিংদী', 'সিরাজগঞ্জ', 'পাবনা',
            'নাটোর', 'চাঁপাইনবাবগঞ্জ', 'নওগাঁ', 'কক্সবাজার', 'ব্রাহ্মণবাড়িয়া',
        ];
    }

    public static function deliveryCharge(int $subtotal, ?string $district): int
    {
        if ($subtotal <= 0 || $subtotal >= 2600) {
            return 0;
        }

        return trim((string) $district) === 'ঢাকা' ? 60 : 100;
    }
}
