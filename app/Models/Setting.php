<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $record = static::where('key', $key)->first();

        return $record ? $record->value : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public static function registrationEndDate(): ?Carbon
    {
        $raw = static::get('registration_end_date');

        if (empty($raw)) {
            return null;
        }

        // Berlaku sampai pukul 23:59:59 WIB pada tanggal tersebut
        return Carbon::parse($raw, 'Asia/Jakarta')->endOfDay();
    }

    public static function registrationEndDateFormatted(): ?string
    {
        $endDate = static::registrationEndDate();

        return $endDate
            ? $endDate->copy()->locale('id')->translatedFormat('d F Y')
            : null;
    }

    public static function isRegistrationExpired(): bool
    {
        $endDate = static::registrationEndDate();

        if (! $endDate) {
            return false;
        }

        return now('Asia/Jakarta')->gt($endDate);
    }

    public static function isRegistrationOpen(): bool
    {
        // Default '1' (buka) saat tabel settings masih kosong
        if (static::get('registration_is_open', '1') !== '1') {
            return false;
        }

        return ! static::isRegistrationExpired();
    }
}