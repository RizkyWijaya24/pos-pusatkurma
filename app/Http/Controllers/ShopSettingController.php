<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopSettingController extends Controller
{
    /**
     * Update the shop settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        $settings = $request->input('settings');

        // Update visibilitas produk di shop
        if (isset($settings['active_product_ids_submitted'])) {
            $activeIds = array_map('intval', (array) $request->input('settings.active_product_ids', []));

            // Ambil hanya produk yang statusnya benar-benar berubah untuk dicatat di log
            $turnedOn = !empty($activeIds)
                ? Product::whereIn('id', $activeIds)->where('is_active_in_shop', false)->get(['id', 'name', 'sku', 'is_active_in_shop'])
                : collect();
            $turnedOff = !empty($activeIds)
                ? Product::whereNotIn('id', $activeIds)->where('is_active_in_shop', true)->get(['id', 'name', 'sku', 'is_active_in_shop'])
                : Product::where('is_active_in_shop', true)->get(['id', 'name', 'sku', 'is_active_in_shop']);

            // Set is_active_in_shop = true untuk produk yang dicentang
            if (!empty($activeIds)) {
                Product::whereIn('id', $activeIds)->update(['is_active_in_shop' => true]);
                Product::whereNotIn('id', $activeIds)->update(['is_active_in_shop' => false]);
            } else {
                Product::query()->update(['is_active_in_shop' => false]);
            }

            if ($turnedOn->isNotEmpty()) {
                \App\Models\ProductActivityLog::recordBatchFieldChange(
                    $turnedOn,
                    'is_active_in_shop',
                    true,
                    'status_changed',
                    'shop_settings',
                    'Diaktifkan di katalog /shop melalui Pengaturan Shop'
                );
            }
            if ($turnedOff->isNotEmpty()) {
                \App\Models\ProductActivityLog::recordBatchFieldChange(
                    $turnedOff,
                    'is_active_in_shop',
                    false,
                    'status_changed',
                    'shop_settings',
                    'Dinonaktifkan dari katalog /shop melalui Pengaturan Shop'
                );
            }

            \App\Support\PosCache::flushProducts();

            // Hapus keys ini agar tidak tersimpan di tabel settings
            unset($settings['active_product_ids_submitted']);
            unset($settings['active_product_ids']);
        }

        foreach ($settings as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            }
            Setting::set($key, $value);
        }

        // Checkbox tidak terkirim kalau tidak dicentang — set eksplisit ke '0'
        if (!isset($settings['payment_fee_enabled'])) {
            Setting::set('payment_fee_enabled', '0');
        }
        if (!isset($settings['shop_enabled'])) {
            Setting::set('shop_enabled', '0');
        }
        if (!isset($settings['shop_show_trust_strip'])) {
            Setting::set('shop_show_trust_strip', '0');
        }
        if (!isset($settings['shop_show_quick_usecases'])) {
            Setting::set('shop_show_quick_usecases', '0');
        }

        return redirect()->route('admin.dashboard', ['tab' => 'settings'])->with('success', 'Pengaturan shop berhasil diperbarui!');
    }

    /**
     * Saklar cepat toko online publik (AJAX).
     */
    public function toggleShop(Request $request)
    {
        $current = Setting::get('shop_enabled', '1');
        $newStatus = ($current === '1' || $current === 'true' || $current === true) ? '0' : '1';
        Setting::set('shop_enabled', $newStatus);

        return response()->json([
            'success' => true,
            'shop_enabled' => $newStatus === '1',
            'status_label' => $newStatus === '1' ? 'Toko Buka' : 'Tutup Sementara',
            'message' => $newStatus === '1'
                ? 'Toko online publik BERHASIL DIAKTIFKAN! Pengunjung dapat mengakses katalog dan berbelanja normal.'
                : 'Toko online publik BERHASIL DITUTUP SEMENTARA! Pengunjung dialihkan ke halaman pemeliharaan & beban hosting aman.'
        ]);
    }

    /**
     * Sync shop settings from external profile API.
     */
    public function syncFromApi(Request $request)
    {
        try {
            $apiUrl = 'https://pusatkurmacianjur.my.id/api/profile';
            $response = \Illuminate\Support\Facades\Http::timeout(10)->get($apiUrl);

            if ($response->successful()) {
                $json = $response->json();
                $store = $json['data']['store'] ?? null;

                if ($store) {
                    if (!empty($store['name'])) {
                        Setting::set('shop_name', $store['name']);
                    }
                    if (!empty($store['logo'])) {
                        Setting::set('shop_logo', $store['logo']);
                    }
                    if (!empty($store['wa_number'])) {
                        Setting::set('shop_whatsapp', $store['wa_number']);
                        Setting::set('shop_phone', $store['wa_number']);
                    }
                    if (!empty($store['address'])) {
                        Setting::set('shop_address', $store['address']);
                    }
                    if (!empty($store['opening_hours'])) {
                        Setting::set('shop_operational_hours', $store['opening_hours']);
                    }
                    if (!empty($store['shipping_info'])) {
                        Setting::set('shop_shipping_info', $store['shipping_info']);
                    }
                    if (!empty($store['maps_embed_url'])) {
                        Setting::set('shop_maps_embed_url', $store['maps_embed_url']);
                    }
                    if (isset($store['social_media']['instagram']) && !empty($store['social_media']['instagram'])) {
                        Setting::set('shop_social_instagram', $store['social_media']['instagram']);
                    }
                    if (isset($store['social_media']['facebook']) && !empty($store['social_media']['facebook'])) {
                        Setting::set('shop_social_facebook', $store['social_media']['facebook']);
                    }
                    if (!empty($store['branches']) && is_array($store['branches'])) {
                        Setting::set('shop_branches', json_encode($store['branches']));
                    }

                    return redirect()->route('admin.dashboard', ['tab' => 'settings'])->with('success', 'Berhasil melakukan sinkronisasi profil toko dari API web profil!');
                }
            }

            return redirect()->back()->with('error', 'Gagal mengambil data dari API profil toko.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat koneksi ke API: ' . $e->getMessage());
        }
    }
}
