<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $media = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar media FlipPlay berhasil ditampilkan',
            'data' => MediaResource::collection($media)
        ], 200);
    }

    public function show(string $id)
    {
        $media = Media::with('users')->find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail media berhasil ditampilkan',
            'data' => new MediaResource($media)
        ], 200);
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('thumbnails', 'public');
        }

        $media = Media::create($data);
        $media->load('users');

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan',
            'data' => new MediaResource($media)
        ], 201);
    }

    public function update(UpdateMediaRequest $request, string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail) {
                Storage::disk('public')->delete($media->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')
                ->store('thumbnails', 'public');
        } else {
            unset($data['thumbnail']);
        }

        $media->update($data);
        $media->load('users');

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil diperbarui',
            'data' => new MediaResource($media)
        ], 200);
    }

    public function destroy(string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        if ($media->thumbnail) {
            Storage::disk('public')->delete($media->thumbnail);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus'
        ], 200);
    }
}
