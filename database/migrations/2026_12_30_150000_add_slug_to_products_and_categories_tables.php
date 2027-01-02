<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom slug ke tabel categories (VARCHAR 191 aman untuk utf8mb4 MySQL/MariaDB cPanel)
        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('slug', 191)->nullable()->after('name');
            });
        }

        // 2. Tambah kolom slug ke tabel products
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('slug', 191)->nullable()->after('name');
            });
        }

        // 3. Sinkronkan kategori yang dipakai produk tapi belum ada di tabel categories, lalu backfill slug
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'slug')) {
            if (Schema::hasTable('products')) {
                $existingNames = DB::table('categories')
                    ->pluck('name')
                    ->map(fn ($n) => strtolower(trim((string) $n)))
                    ->flip()
                    ->all();

                $productCats = DB::table('products')
                    ->whereNotNull('category')
                    ->distinct()
                    ->pluck('category');

                $now = now();
                foreach ($productCats as $catName) {
                    $clean = trim((string) $catName);
                    if ($clean === '') {
                        continue;
                    }
                    $key = strtolower($clean);
                    if (!isset($existingNames[$key])) {
                        DB::table('categories')->insert([
                            'name' => $clean,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                        $existingNames[$key] = true;
                    }
                }
            }

            $usedCatSlugs = DB::table('categories')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->pluck('slug')
                ->flip()
                ->all();

            DB::table('categories')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use (&$usedCatSlugs) {
                    foreach ($rows as $row) {
                        if (!empty($row->slug)) {
                            continue;
                        }
                        $base = Str::limit(Str::slug((string) $row->name), 175, '');
                        if ($base === '') {
                            $base = 'kategori-' . $row->id;
                        }
                        $slug = $base;
                        $counter = 2;
                        while (isset($usedCatSlugs[$slug])) {
                            $slug = $base . '-' . $counter;
                            $counter++;
                        }
                        $usedCatSlugs[$slug] = true;
                        DB::table('categories')->where('id', $row->id)->update(['slug' => $slug]);
                    }
                });

            if (!$this->hasIndex('categories', 'categories_slug_unique')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->unique('slug', 'categories_slug_unique');
                });
            }
        }

        // 4. Backfill slug produk secara chunked (hemat memori di shared hosting cPanel)
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'slug')) {
            $usedProdSlugs = DB::table('products')
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->pluck('slug')
                ->flip()
                ->all();

            DB::table('products')
                ->orderBy('id')
                ->chunkById(200, function ($rows) use (&$usedProdSlugs) {
                    foreach ($rows as $row) {
                        if (!empty($row->slug)) {
                            continue;
                        }
                        $base = Str::limit(Str::slug((string) $row->name), 175, '');
                        if ($base === '') {
                            $base = 'produk-' . $row->id;
                        }
                        $slug = $base;
                        $counter = 2;
                        while (isset($usedProdSlugs[$slug])) {
                            $slug = $base . '-' . $counter;
                            $counter++;
                        }
                        $usedProdSlugs[$slug] = true;
                        DB::table('products')->where('id', $row->id)->update(['slug' => $slug]);
                    }
                });

            if (!$this->hasIndex('products', 'products_slug_unique')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique('slug', 'products_slug_unique');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'slug')) {
            if ($this->hasIndex('products', 'products_slug_unique')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->dropUnique('products_slug_unique');
                });
            }
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'slug')) {
            if ($this->hasIndex('categories', 'categories_slug_unique')) {
                Schema::table('categories', function (Blueprint $table) {
                    $table->dropUnique('categories_slug_unique');
                });
            }
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $driver = DB::getDriverName();
        try {
            if ($driver === 'mysql') {
                $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
                return count($rows) > 0;
            }
            if ($driver === 'sqlite') {
                $rows = DB::select("PRAGMA index_list('{$table}')");
                foreach ($rows as $row) {
                    if (($row->name ?? '') === $indexName) {
                        return true;
                    }
                }
                return false;
            }
        } catch (\Throwable) {
            return false;
        }
        return false;
    }
};
