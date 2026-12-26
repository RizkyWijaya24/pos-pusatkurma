<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ProductActivityLog extends Model
{
    public $timestamps = false;

    protected $table = 'product_activity_logs';

    protected $fillable = [
        'product_id',
        'product_name',
        'product_sku',
        'action_type',
        'source',
        'summary',
        'changes',
        'changed_by',
        'changed_by_name',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'changes'    => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Daftar kolom master produk yang dilacak (tidak termasuk `stock` karena sudah dicatat di stock_adjustment_logs).
     */
    public const TRACKED_FIELDS = [
        'name'              => 'Nama Produk',
        'sku'               => 'SKU',
        'category'          => 'Kategori',
        'cost_price'        => 'Harga Modal (HPP)',
        'selling_price'     => 'Harga Jual',
        'reseller_price'    => 'Harga Reseller',
        'price_unit'        => 'Satuan',
        'weight_grams'      => 'Berat (gram)',
        'price_tiers'       => 'Harga Grosir / Tier',
        'is_bundle'         => 'Tipe Paket Bundle',
        'is_active'         => 'Status POS',
        'is_active_in_shop' => 'Tampil di /shop',
        'is_point_eligible' => 'Layak Poin Member',
        'image_path'        => 'Foto Produk',
    ];

    public const PRICE_FIELDS = ['cost_price', 'selling_price', 'reseller_price', 'price_tiers'];
    public const RENAME_FIELDS = ['name', 'sku'];
    public const STATUS_FIELDS = ['is_active', 'is_active_in_shop'];

    /** Context stack untuk memberi label sumber & catatan dari controller (misal: Pembelian PO-xxx) */
    private static ?string $contextSource = null;
    private static ?string $contextNotes = null;
    private static ?bool $tableExistsCache = null;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public static function tableReady(): bool
    {
        if (self::$tableExistsCache === null) {
            try {
                self::$tableExistsCache = Schema::hasTable('product_activity_logs');
            } catch (\Throwable) {
                self::$tableExistsCache = false;
            }
        }
        return self::$tableExistsCache;
    }

    public static function resetTableReadyCache(): void
    {
        self::$tableExistsCache = null;
    }

    /**
     * Jalankan operasi mutasi Product dengan konteks sumber & catatan khusus (misal dari PurchaseController).
     */
    public static function withContext(string $source, ?string $notes, callable $callback)
    {
        $prevSource = self::$contextSource;
        $prevNotes  = self::$contextNotes;

        self::$contextSource = $source;
        self::$contextNotes  = $notes;

        try {
            return $callback();
        } finally {
            self::$contextSource = $prevSource;
            self::$contextNotes  = $prevNotes;
        }
    }

    public static function currentActor(): array
    {
        try {
            $user = auth()->user();
            if ($user) {
                return ['id' => $user->id, 'name' => (string) $user->name];
            }
        } catch (\Throwable) {
        }

        return ['id' => null, 'name' => 'Sistem'];
    }

    /**
     * Catat log produk baru didaftarkan.
     */
    public static function recordCreated(Product $product): void
    {
        if (!self::tableReady()) {
            return;
        }

        try {
            $actor = self::currentActor();
            $source = self::$contextSource ?? 'admin_product';
            $notes = self::$contextNotes;

            $cost = (int) ($product->cost_price ?? 0);
            $sell = (int) ($product->selling_price ?? 0);
            $unit = (string) ($product->price_unit ?? 'pcs');
            $cat  = (string) ($product->category ?? '-');

            $changes = [
                'name'          => ['label' => 'Nama Produk', 'old' => null, 'new' => $product->name],
                'sku'           => ['label' => 'SKU', 'old' => null, 'new' => $product->sku],
                'category'      => ['label' => 'Kategori', 'old' => null, 'new' => $cat],
                'cost_price'    => ['label' => 'Harga Modal (HPP)', 'old' => null, 'new' => $cost],
                'selling_price' => ['label' => 'Harga Jual', 'old' => null, 'new' => $sell],
                'price_unit'    => ['label' => 'Satuan', 'old' => null, 'new' => $unit],
            ];

            if ($product->reseller_price !== null) {
                $changes['reseller_price'] = ['label' => 'Harga Reseller', 'old' => null, 'new' => (int) $product->reseller_price];
            }

            $summary = "Produk baru didaftarkan (Kategori: {$cat} · HPP Rp "
                . number_format($cost, 0, ',', '.')
                . ' · Jual Rp ' . number_format($sell, 0, ',', '.') . "/{$unit})";

            self::create([
                'product_id'      => $product->id,
                'product_name'    => (string) $product->name,
                'product_sku'     => $product->sku ? (string) $product->sku : null,
                'action_type'     => 'created',
                'source'          => $source,
                'summary'         => mb_substr($summary, 0, 500),
                'changes'         => $changes,
                'changed_by'      => $actor['id'],
                'changed_by_name' => $actor['name'],
                'notes'           => $notes ? mb_substr($notes, 0, 255) : null,
                'created_at'      => now(),
            ]);
        } catch (\Throwable) {
            // Jangan gagalkan simpan produk jika pencatatan log bermasalah
        }
    }

    /**
     * Catat log perubahan kolom master produk (mengabaikan perubahan stok murni).
     */
    public static function recordUpdated(Product $product): void
    {
        if (!self::tableReady()) {
            return;
        }

        try {
            $dirty = $product->getChanges();
            if (empty($dirty)) {
                return;
            }

            $changes = [];
            foreach (self::TRACKED_FIELDS as $field => $label) {
                if (!array_key_exists($field, $dirty)) {
                    continue;
                }

                $oldVal = $product->getOriginal($field);
                $newVal = $product->getAttribute($field);

                // Normalisasi nilai agar tidak mencatat perubahan palsu ("1" vs true, "100" vs 100, json sama)
                if (self::valuesAreEqual($field, $oldVal, $newVal)) {
                    continue;
                }

                $changes[$field] = [
                    'label' => $label,
                    'old'   => self::normalizeValue($field, $oldVal),
                    'new'   => self::normalizeValue($field, $newVal),
                ];
            }

            // Jika hanya `stock` / `updated_at` yang berubah -> abaikan (bukan noise)
            if (empty($changes)) {
                return;
            }

            $changedKeys = array_keys($changes);
            $actionType = self::classifyActionType($changedKeys);
            $summary = self::buildChangeSummary($changes);
            $actor = self::currentActor();
            $source = self::$contextSource ?? ($actionType === 'photo_updated' ? 'fast_upload' : 'admin_product');
            $notes = self::$contextNotes;

            self::create([
                'product_id'      => $product->id,
                'product_name'    => (string) $product->name,
                'product_sku'     => $product->sku ? (string) $product->sku : null,
                'action_type'     => $actionType,
                'source'          => $source,
                'summary'         => mb_substr($summary, 0, 500),
                'changes'         => $changes,
                'changed_by'      => $actor['id'],
                'changed_by_name' => $actor['name'],
                'notes'           => $notes ? mb_substr($notes, 0, 255) : null,
                'created_at'      => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * Catat log sebelum produk dihapus (menyimpan snapshot terakhir).
     */
    public static function recordDeleted(Product $product): void
    {
        if (!self::tableReady()) {
            return;
        }

        try {
            $actor = self::currentActor();
            $cost = (int) ($product->cost_price ?? 0);
            $sell = (int) ($product->selling_price ?? 0);
            $unit = (string) ($product->price_unit ?? 'pcs');

            $changes = [
                'name'          => ['label' => 'Nama Produk', 'old' => $product->name, 'new' => null],
                'sku'           => ['label' => 'SKU', 'old' => $product->sku, 'new' => null],
                'category'      => ['label' => 'Kategori', 'old' => $product->category, 'new' => null],
                'cost_price'    => ['label' => 'Harga Modal (HPP)', 'old' => $cost, 'new' => null],
                'selling_price' => ['label' => 'Harga Jual', 'old' => $sell, 'new' => null],
            ];

            $summary = 'Produk dihapus (Snapshot terakhir: HPP Rp '
                . number_format($cost, 0, ',', '.')
                . ' · Jual Rp ' . number_format($sell, 0, ',', '.') . "/{$unit})";

            self::create([
                'product_id'      => $product->id,
                'product_name'    => (string) $product->name,
                'product_sku'     => $product->sku ? (string) $product->sku : null,
                'action_type'     => 'deleted',
                'source'          => self::$contextSource ?? 'admin_product',
                'summary'         => mb_substr($summary, 0, 500),
                'changes'         => $changes,
                'changed_by'      => $actor['id'],
                'changed_by_name' => $actor['name'],
                'notes'           => self::$contextNotes ? mb_substr(self::$contextNotes, 0, 255) : null,
                'created_at'      => now(),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * Catat batch log 1-query untuk mass update (misal rename kategori / ubah visibilitas /shop).
     *
     * @param  iterable<int, object>  $products
     */
    public static function recordBatchFieldChange(
        iterable $products,
        string $field,
        $newValue,
        string $actionType,
        string $source,
        ?string $notes = null
    ): void {
        if (!self::tableReady()) {
            return;
        }

        try {
            $label = self::TRACKED_FIELDS[$field] ?? $field;
            $actor = self::currentActor();
            $now   = now();
            $rows  = [];

            foreach ($products as $prod) {
                $oldVal = $prod->{$field} ?? null;
                if (self::valuesAreEqual($field, $oldVal, $newValue)) {
                    continue;
                }

                $normOld = self::normalizeValue($field, $oldVal);
                $normNew = self::normalizeValue($field, $newValue);

                $changes = [
                    $field => [
                        'label' => $label,
                        'old'   => $normOld,
                        'new'   => $normNew,
                    ],
                ];

                $rows[] = [
                    'product_id'      => $prod->id,
                    'product_name'    => (string) $prod->name,
                    'product_sku'     => $prod->sku ? (string) $prod->sku : null,
                    'action_type'     => $actionType,
                    'source'          => $source,
                    'summary'         => mb_substr(self::buildChangeSummary($changes), 0, 500),
                    'changes'         => json_encode($changes, JSON_UNESCAPED_UNICODE),
                    'changed_by'      => $actor['id'],
                    'changed_by_name' => $actor['name'],
                    'notes'           => $notes ? mb_substr($notes, 0, 255) : null,
                    'created_at'      => $now,
                ];
            }

            if (!empty($rows)) {
                foreach (array_chunk($rows, 200) as $chunk) {
                    self::insert($chunk);
                }
            }
        } catch (\Throwable) {
        }
    }

    public static function classifyActionType(array $changedKeys): string
    {
        if (array_intersect($changedKeys, self::RENAME_FIELDS)) {
            return 'renamed';
        }
        if (array_intersect($changedKeys, self::PRICE_FIELDS)) {
            return 'price_updated';
        }
        if (array_intersect($changedKeys, self::STATUS_FIELDS)) {
            return 'status_changed';
        }
        if ($changedKeys === ['image_path']) {
            return 'photo_updated';
        }
        return 'updated';
    }

    public static function normalizeValue(string $field, $val)
    {
        if (in_array($field, ['is_bundle', 'is_active', 'is_active_in_shop', 'is_point_eligible'], true)) {
            return (bool) $val;
        }
        if (in_array($field, ['cost_price', 'selling_price', 'reseller_price', 'weight_grams'], true)) {
            return ($val === null || $val === '') ? null : (int) $val;
        }
        if ($field === 'price_tiers') {
            if (is_string($val)) {
                $decoded = json_decode($val, true);
                return is_array($decoded) ? $decoded : [];
            }
            return is_array($val) ? $val : [];
        }
        return $val === null ? null : (string) $val;
    }

    public static function valuesAreEqual(string $field, $old, $new): bool
    {
        $a = self::normalizeValue($field, $old);
        $b = self::normalizeValue($field, $new);

        if ($field === 'price_tiers') {
            return json_encode($a) === json_encode($b);
        }
        return $a === $b;
    }

    public static function buildChangeSummary(array $changes): string
    {
        $parts = [];
        foreach ($changes as $field => $diff) {
            $label = $diff['label'] ?? $field;
            $old   = $diff['old'] ?? null;
            $new   = $diff['new'] ?? null;

            if (in_array($field, ['cost_price', 'selling_price', 'reseller_price'], true)) {
                $oldStr = $old === null ? '-' : 'Rp ' . number_format((int) $old, 0, ',', '.');
                $newStr = $new === null ? '-' : 'Rp ' . number_format((int) $new, 0, ',', '.');
                $delta  = '';
                if ($old !== null && $new !== null) {
                    $diffRp = (int) $new - (int) $old;
                    $sign = $diffRp >= 0 ? '+' : '-';
                    $pct = (int) $old > 0 ? ' / ' . $sign . number_format(abs($diffRp / (int) $old) * 100, 1) . '%' : '';
                    $delta = " ({$sign}Rp " . number_format(abs($diffRp), 0, ',', '.') . "{$pct})";
                }
                $parts[] = "{$label}: {$oldStr} → {$newStr}{$delta}";
            } elseif (in_array($field, ['is_active', 'is_active_in_shop', 'is_bundle', 'is_point_eligible'], true)) {
                $oldStr = $old ? 'Aktif' : 'Nonaktif';
                $newStr = $new ? 'Aktif' : 'Nonaktif';
                $parts[] = "{$label}: {$oldStr} → {$newStr}";
            } elseif ($field === 'price_tiers') {
                $oldCnt = is_array($old) ? count($old) : 0;
                $newCnt = is_array($new) ? count($new) : 0;
                $parts[] = "{$label}: {$oldCnt} tier → {$newCnt} tier";
            } elseif ($field === 'image_path') {
                $parts[] = empty($old) ? 'Foto produk ditambahkan' : 'Foto produk diperbarui';
            } else {
                $oldStr = ($old === null || $old === '') ? '-' : (string) $old;
                $newStr = ($new === null || $new === '') ? '-' : (string) $new;
                $parts[] = "{$label}: {$oldStr} → {$newStr}";
            }
        }

        return implode('; ', $parts);
    }

    public function getActionMetaAttribute(): array
    {
        return match ($this->action_type) {
            'created'        => ['label' => 'Produk Baru', 'bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
            'renamed'        => ['label' => 'Ganti Nama / SKU', 'bg' => 'bg-indigo-100 text-indigo-800 border-indigo-200'],
            'price_updated'  => ['label' => 'Update Harga', 'bg' => 'bg-amber-100 text-amber-900 border-amber-200'],
            'status_changed' => ['label' => 'Ubah Status', 'bg' => 'bg-slate-200 text-slate-800 border-slate-300'],
            'photo_updated'  => ['label' => 'Update Foto', 'bg' => 'bg-teal-100 text-teal-800 border-teal-200'],
            'deleted'        => ['label' => 'Produk Dihapus', 'bg' => 'bg-rose-100 text-rose-800 border-rose-200'],
            default          => ['label' => 'Edit Info', 'bg' => 'bg-slate-100 text-slate-700 border-slate-200'],
        };
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'admin_product'         => 'Edit Produk Admin',
            'purchase_hpp'          => 'Update HPP Pembelian',
            'purchase_quick_create' => 'Daftar Cepat Pembelian',
            'fast_upload'           => 'Fast Upload Foto',
            'category_rename'       => 'Rename Kategori',
            'shop_settings'         => 'Pengaturan Shop',
            default                 => ucfirst(str_replace('_', ' ', (string) $this->source)),
        };
    }
}
