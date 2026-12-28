<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MediaController extends Controller
{
    /**
     * GET /api/media            (public)
     * GET /api/creator/media    (Creator Studio, hanya creator)
     *
     * Query string (semua opsional):
     *   ?search=one piece     -> cari berdasarkan judul
     *   ?aura=energy          -> filter aura: energy | melancholy | binge | all
     *   ?type=Anime           -> filter jenis: Anime | Manga | Drama | Light Novel
     *   ?per_page=5           -> jumlah data per halaman (1-50, default 10)
     */
    public function index(Request $request)
    {
        $request->validate([
            'search'   => ['nullable', 'string', 'max:100'],
            'aura'     => ['nullable', Rule::in(Media::AURAS)],
            'type'     => ['nullable', Rule::in(Media::TYPES)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [
            'aura.in'         => 'Aura harus salah satu dari: ' . implode(', ', Media::AURAS),
            'type.in'         => 'Jenis harus salah satu dari: ' . implode(', ', Media::TYPES),
            'per_page.max'    => 'per_page maksimal 50',
        ]);

        $media = Media::query()
            ->withCount('users')                       // jumlah pengguna yang mengoleksi
            ->search($request->query('search'))        // query scope
            ->aura($request->query('aura'))            // query scope
            ->ofType($request->query('type'))          // query scope
            ->orderBy('id')
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();                       // filter ikut terbawa di link halaman berikutnya

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{media}            (public)
     * GET /api/creator/media/{media}    (Creator Studio)
     * Detail satu media beserta pengguna yang memasukkannya ke koleksi (eager loading).
     */
    public function show(Media $media)
    {
        return new MediaResource($media->loadCount('users')->load('users'));
    }

    /**
     * POST /api/creator/media  -> 201 Created  (Creator Studio, form-data bila ada thumbnail)
     */
    public function store(StoreMediaRequest $request)
    {
        $data = $request->safe()->except('thumbnail');

        // File disimpan ke disk "public" (storage/app/public/thumbnails);
        // yang masuk database hanya path-nya.
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /**
     * PATCH /api/creator/media/{media}
     * Untuk update + file lewat Postman: kirim POST dengan field form-data _method=PATCH
     * (PHP tidak membaca form-data pada method PATCH asli).
     */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $data = $request->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            // hapus thumbnail lama supaya storage tidak menumpuk
            if ($media->thumbnail) {
                Storage::disk('public')->delete($media->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media->loadCount('users')->load('users'));
    }

    /**
     * DELETE /api/creator/media/{media}
     * Baris di pivot table ikut terhapus otomatis (cascadeOnDelete); file thumbnail ikut dihapus.
     */
    public function destroy(Media $media)
    {
        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
