<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    private static ?array $memoryCache = null;

    /**
     * Ambil seluruh map settings dari memory + File Cache (0 query MySQL saat cache hit).
     */
    public static function allMap(): array
    {
        if (self::$memoryCache !== null) {
            return self::$memoryCache;
        }

        try {
            $map = \Illuminate\Support\Facades\Cache::store('file')->remember('shop_settings_file_v1', 86400, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                    return self::pluck('value', 'key')->all();
                }
                return [];
            });
            self::$memoryCache = is_array($map) ? $map : [];
        } catch (\Throwable) {
            self::$memoryCache = [];
        }

        return self::$memoryCache;
    }

    /**
     * Get setting value by key with fallback.
     */
    public static function get(string $key, $default = null)
    {
        $map = self::allMap();
        if (array_key_exists($key, $map)) {
            return $map[$key];
        }

        try {
            $setting = self::where('key', $key)->first();
            if ($setting) {
                self::$memoryCache[$key] = $setting->value;
                return $setting->value;
            }
        } catch (\Throwable) {
            // Fallback ke default jika DB tidak tersedia
        }

        return $default;
    }

    /**
     * Set setting value by key.
     */
    public static function set(string $key, $value): self
    {
        $setting = self::updateOrCreate(['key' => $key], ['value' => $value]);

        // Hapus cache SETELAH data tersimpan agar request paralel tidak meng-cache ulang nilai lama
        self::$memoryCache = null;
        try {
            \Illuminate\Support\Facades\Cache::forget('shop_settings_global');
            \Illuminate\Support\Facades\Cache::store('file')->forget('shop_settings_file_v1');
        } catch (\Throwable) {
        }

        return $setting;
    }

    /**
     * Resolve normalized store profile for PDF/Excel reports and formal headers.
     *
     * @return array{name:string, upper_name:string, initials:string, address:string, phone:string, email:?string, contact_line:string}
     */
    public static function shopProfile(): array
    {
        $map = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $map = self::whereIn('key', [
                    'shop_name',
                    'shop_address',
                    'shop_phone',
                    'shop_whatsapp',
                    'shop_email',
                ])->pluck('value', 'key')->all();
            }
        } catch (\Throwable) {
            $map = [];
        }

        $rawName = trim((string) ($map['shop_name'] ?? ''));
        $rawAddress = trim((string) ($map['shop_address'] ?? ''));
        $rawPhone = trim((string) ($map['shop_phone'] ?? ''));
        $rawWa = trim((string) ($map['shop_whatsapp'] ?? ''));
        $rawEmail = trim((string) ($map['shop_email'] ?? ''));

        $isDummySeed = str_contains($rawAddress, 'Jl. Contoh No. 123');
        $name = (!$isDummySeed && $rawName !== '') ? $rawName : 'Pusat Kurma Al Karim';
        $address = (!$isDummySeed && $rawAddress !== '')
            ? str_replace(["\r\n", "\r", "\n"], ', ', $rawAddress)
            : 'Jl. Dr. Muwardi No.48, Muka, Kec. Cianjur, Kab. Cianjur, Jawa Barat 43215';

        $phone = ($rawPhone !== '' && $rawPhone !== '+62 812-3456-7890')
            ? $rawPhone
            : (($rawWa !== '' && $rawWa !== '6281234567890') ? $rawWa : '');

        $contactParts = [];
        if ($phone !== '') {
            $contactParts[] = 'Telp/WA: ' . $phone;
        }
        if ($rawEmail !== '' && $rawEmail !== 'info@pusatkurma.com') {
            $contactParts[] = 'Email: ' . $rawEmail;
        }

        $words = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= mb_strtoupper(mb_substr($w, 0, 1, 'UTF-8'), 'UTF-8');
        }

        return [
            'name' => $name,
            'upper_name' => mb_strtoupper($name, 'UTF-8'),
            'initials' => $initials !== '' ? $initials : 'PK',
            'address' => $address,
            'phone' => $phone,
            'email' => $rawEmail !== '' ? $rawEmail : null,
            'contact_line' => implode(' | ', $contactParts),
        ];
    }

    /**
     * Render shared PDF report header HTML using the configured shop profile.
     */
    public static function renderPdfReportHeader(string $title, string $subtitle = 'Laporan Keuangan Resmi', bool $requireGd = true): string
    {
        $profile = self::shopProfile();
        $logoPath = public_path('images/logo.png');
        $fallbackBadge = '<div style="width:50px;height:50px;background-color:#059669;border-radius:8px;text-align:center;line-height:50px;font-size:16pt;font-weight:bold;color:#ffffff;display:inline-block;">' . htmlspecialchars($profile['initials']) . '</div>';
        $logoHtml = $fallbackBadge;

        if (file_exists($logoPath) && (!$requireGd || extension_loaded('gd'))) {
            try {
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoHtml = '<img src="data:image/png;base64,' . $logoData . '" style="height: 50px; max-width: 100px; display: block;">';
            } catch (\Throwable) {
                $logoHtml = $fallbackBadge;
            }
        }

        $contactHtml = $profile['contact_line'] !== ''
            ? '<div style="font-size: 7.5pt; color: #6b7280; margin-top: 1px;">' . htmlspecialchars($profile['contact_line']) . '</div>'
            : '';

        return '
        <table style="width: 100%; border: none !important; margin-bottom: 8px; background: transparent;">
            <tr style="border: none !important; background: transparent;">
                <td style="width: 60px; border: none !important; text-align: left; vertical-align: middle; background: transparent; padding: 0;">
                    ' . $logoHtml . '
                </td>
                <td style="border: none !important; text-align: left; vertical-align: middle; background: transparent; padding-left: 10px;">
                    <div style="font-size: 14pt; font-weight: bold; color: #064e3b; letter-spacing: 0.5px; line-height: 1.2;">' . htmlspecialchars($profile['upper_name']) . '</div>
                    <div style="font-size: 8.5pt; color: #4b5563; margin-top: 1px;">' . htmlspecialchars($profile['address']) . '</div>
                    ' . $contactHtml . '
                </td>
                <td style="border: none !important; text-align: right; vertical-align: middle; background: transparent; padding: 0;">
                    <div style="font-size: 10pt; font-weight: 800; color: #059669; text-transform: uppercase; letter-spacing: 0.5px; max-width: 250px; line-height: 1.2;">' . htmlspecialchars($title) . '</div>
                    <div style="font-size: 7.5pt; color: #6b7280; margin-top: 1px;">' . htmlspecialchars($subtitle) . '</div>
                </td>
            </tr>
        </table>
        <div style="border-top: 2px solid #059669; border-bottom: 1px solid #059669; height: 2px; margin-bottom: 12px; margin-top: 3px;"></div>
        ';
    }
}
