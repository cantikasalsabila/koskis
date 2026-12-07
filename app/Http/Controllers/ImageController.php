<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ImageController extends Controller
{

  /**
     * GET: Tampilkan semua gambar dari semua kos
     */
    public function getAll()
    {
        $images = Image::all();

        return response()->json([
            'success' => true,
            'data' => $images
        ]);
    }


    /**
     * GET: Tampilkan semua gambar milik kos tertentu
     */
    public function index($kos_id)
    {
        $images = Image::where('kos_id', $kos_id)->get();

        return response()->json([
            'success' => true,
            'data' => $images
        ]);
    }

    /**
     * POST: Upload gambar untuk kos tertentu
     */
    public function store(Request $request, $kos_id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Pastikan folder penyimpanan tersedia
        if (!Storage::disk('public')->exists('images')) {
            Storage::disk('public')->makeDirectory('images');
        }

        // Simpan file ke storage/app/public/images
        $path = $request->file('file')->store('images', 'public');

        // Simpan data ke database
        $image = Image::create([
            'kos_id' => $kos_id,
            'file'   => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Image uploaded successfully',
            'data' => $image
        ], 201);
    }

    /**
     * DELETE: Hapus gambar berdasarkan ID
     */
    public function destroy($id)
    {
        $image = Image::find($id);

        if (!$image) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found'
            ], 404);
        }

        // Hapus file fisik jika ada
        if (Storage::disk('public')->exists($image->file)) {
            Storage::disk('public')->delete($image->file);
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully'
        ]);
    }
}
