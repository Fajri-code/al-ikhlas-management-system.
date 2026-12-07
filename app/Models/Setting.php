<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function mosqueDefaults(): array
    {
        return [
            'mosque_name' => 'Masjid Al-Ikhlas',
            'mosque_address' => 'Kp. Citerep, RT.01/06, Pabuaran, Gunung Sindur, Bogor, Jawa Barat',
            'prayer_city' => 'Bogor',
            'bank_name' => 'Bank Syariah Indonesia (BSI)',
            'bank_account' => '7123 4567 89',
            'bank_holder' => 'a.n. DKM Masjid Al-Ikhlas',
            'treasurer_whatsapp' => '6281234567890',
        ];
    }

    public static function allMosqueSettings(): array
    {
        $defaults = self::mosqueDefaults();
        $stored = self::whereIn('key', array_keys($defaults))
            ->pluck('value', 'key')
            ->toArray();

        return array_merge($defaults, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
    }

    public static function setValue(string $key, ?string $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
