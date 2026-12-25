<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:150',
            'subtitle'     => 'nullable|string|max:255',
            'badge_text'   => 'nullable|string|max:80',
            'button_text'  => 'nullable|string|max:60',
            'button_url'   => 'nullable|string|max:255',
            'display_mode' => 'nullable|in:editorial,poster',
            'bg_from'      => 'nullable|string|max:30',
            'bg_to'        => 'nullable|string|max:30',
            'sort_order'   => 'nullable|integer|min:0',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'is_active'    => 'boolean',
            'image'        => 'nullable|image|max:3072', // max 3MB
        ]);

        $displayMode = $data['display_mode'] ?? 'editorial';
        unset($data['display_mode']);

        if ($displayMode === 'poster' && !$request->hasFile('image')) {
            return redirect()->back()
                ->withErrors(['image' => 'Mode Full Poster wajib mengunggah gambar poster (JPG, PNG, atau WebP).'])
                ->withInput();
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeOptimizedBannerImage($request->file('image'));
        }

        $data['button_text'] = trim((string) ($data['button_text'] ?? '')) !== '' ? trim((string) $data['button_text']) : 'Belanja Sekarang';
        $data['button_url']  = trim((string) ($data['button_url'] ?? '')) !== '' ? trim((string) $data['button_url']) : '/shop';
        $data['sort_order']  = (int) ($data['sort_order'] ?? 0);

        if ($displayMode === 'poster') {
            $data['bg_from'] = 'poster';
            $data['bg_to']   = 'poster';
        } else {
            $bgFrom = trim((string) ($data['bg_from'] ?? ''));
            $bgTo   = trim((string) ($data['bg_to'] ?? ''));
            $data['bg_from'] = ($bgFrom === '' || $bgFrom === 'poster') ? '#065f46' : $bgFrom;
            $data['bg_to']   = ($bgTo === '' || $bgTo === 'poster') ? '#059669' : $bgTo;
        }

        $data['is_active'] = $request->boolean('is_active');

        Banner::create($data);

        return redirect()->back()->with('success', 'Banner berhasil ditambahkan!');
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:150',
            'subtitle'     => 'nullable|string|max:255',
            'badge_text'   => 'nullable|string|max:80',
            'button_text'  => 'nullable|string|max:60',
            'button_url'   => 'nullable|string|max:255',
            'display_mode' => 'nullable|in:editorial,poster',
            'bg_from'      => 'nullable|string|max:30',
            'bg_to'        => 'nullable|string|max:30',
            'sort_order'   => 'nullable|integer|min:0',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'is_active'    => 'boolean',
            'remove_image' => 'boolean',
            'image'        => 'nullable|image|max:3072',
        ]);

        $displayMode = $data['display_mode'] ?? 'editorial';
        unset($data['display_mode'], $data['remove_image']);

        $hasFinalImage = $request->hasFile('image') || ($banner->image_path && !$request->boolean('remove_image'));
        if ($displayMode === 'poster' && !$hasFinalImage) {
            return redirect()->back()
                ->withErrors(['image' => 'Mode Full Poster wajib memiliki gambar poster. Unggah gambar atau ganti ke mode Editorial.'])
                ->withInput();
        }

        if ($request->hasFile('image')) {
            if ($banner->image_path) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $data['image_path'] = $this->storeOptimizedBannerImage($request->file('image'));
        } elseif ($request->boolean('remove_image') && $displayMode !== 'poster' && $banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
            $data['image_path'] = null;
        }

        $data['button_text'] = trim((string) ($data['button_text'] ?? '')) !== '' ? trim((string) $data['button_text']) : 'Belanja Sekarang';
        $data['button_url']  = trim((string) ($data['button_url'] ?? '')) !== '' ? trim((string) $data['button_url']) : '/shop';
        $data['sort_order']  = (int) ($data['sort_order'] ?? 0);

        if ($displayMode === 'poster') {
            $data['bg_from'] = 'poster';
            $data['bg_to']   = 'poster';
        } else {
            $bgFrom = trim((string) ($data['bg_from'] ?? ''));
            $bgTo   = trim((string) ($data['bg_to'] ?? ''));
            $data['bg_from'] = ($bgFrom === '' || $bgFrom === 'poster') ? '#065f46' : $bgFrom;
            $data['bg_to']   = ($bgTo === '' || $bgTo === 'poster') ? '#059669' : $bgTo;
        }

        $data['is_active'] = $request->boolean('is_active');

        $banner->update($data);

        return redirect()->back()->with('success', 'Banner berhasil diperbarui!');
    }

    public function toggle(Banner $banner)
    {
        $banner->is_active = !$banner->is_active;
        $banner->save();

        $statusLabel = $banner->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Banner \"{$banner->title}\" berhasil {$statusLabel}!");
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'banner_ids'   => 'required|array|min:1',
            'banner_ids.*' => 'integer|exists:banners,id',
            'is_active'    => 'required|boolean',
        ], [
            'banner_ids.required' => 'Pilih minimal satu banner terlebih dahulu.',
        ]);

        $isActive = (bool) $data['is_active'];
        $updated = Banner::whereIn('id', $data['banner_ids'])->update([
            'is_active' => $isActive,
        ]);

        \App\Support\PosCache::flushProducts();

        $actionLabel = $isActive ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "{$updated} banner berhasil {$actionLabel}!");
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image_path) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();
        return redirect()->back()->with('success', 'Banner berhasil dihapus!');
    }

    /**
     * Kompres & resize otomatis gambar banner (maks 1600px, WebP/JPEG ringan)
     * agar unggahan Canva beresolusi besar (2-3 MB) turun menjadi ~120-250 KB tanpa membebani server.
     */
    private function storeOptimizedBannerImage(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        if (!$realPath || !extension_loaded('gd')) {
            return $file->store('banners', 'public');
        }

        $info = @getimagesize($realPath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return $file->store('banners', 'public');
        }

        [$origW, $origH] = [$info[0], $info[1]];
        $mime = strtolower((string) ($info['mime'] ?? ''));

        // Hindari OOM pada gambar berdimensi ekstrem atau format animasi
        if (($origW * $origH) > 20000000 || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $file->store('banners', 'public');
        }

        $rawBytes = @file_get_contents($realPath);
        if ($rawBytes === false) {
            return $file->store('banners', 'public');
        }

        $src = @imagecreatefromstring($rawBytes);
        unset($rawBytes);
        if (!$src) {
            return $file->store('banners', 'public');
        }

        $maxW = 1600;
        $maxH = 1000;
        $scale = min(1.0, $maxW / $origW, $maxH / $origH);
        $targetW = max(1, (int) round($origW * $scale));
        $targetH = max(1, (int) round($origH * $scale));

        if ($targetW !== $origW || $targetH !== $origH) {
            $dst = imagecreatetruecolor($targetW, $targetH);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $targetW, $targetH, $transparent);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);
            imagedestroy($src);
            $canvas = $dst;
        } else {
            imagesavealpha($src, true);
            $canvas = $src;
        }

        ob_start();
        $useWebp = function_exists('imagewebp');
        if ($useWebp) {
            $ok = @imagewebp($canvas, null, 82);
            $ext = 'webp';
        } else {
            $ok = @imagejpeg($canvas, null, 84);
            $ext = 'jpg';
        }
        $encoded = ob_get_clean();
        imagedestroy($canvas);

        if (!$ok || !$encoded) {
            return $file->store('banners', 'public');
        }

        $relativePath = 'banners/' . Str::random(32) . '.' . $ext;
        Storage::disk('public')->put($relativePath, $encoded);

        return $relativePath;
    }
}
