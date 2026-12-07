<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kos;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class FasilitasController extends Controller
{
    // ✅ Get semua fasilitas (tanpa filter)
    public function all()
    {
        $fasilitas = Fasilitas::all();
        return response()->json($fasilitas);
    }

    // ✅ Get fasilitas by ID
    public function show($id)
    {
        $fasilitas = Fasilitas::find($id);

        if (!$fasilitas) {
            return response()->json(['message' => 'Facility not found'], 404);
        }

        return response()->json($fasilitas);
    }

    // ✅ Get fasilitas berdasarkan kos_id
    public function index($kos_id)
    {
        $kos = Kos::findOrFail($kos_id);
        return response()->json($kos->facilities);
    }

    // ✅ Tambah fasilitas ke kos (hanya owner)
    public function store(Request $request, $kos_id)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kos_id);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden, only owner can add facilities'], 403);
        }

        $validated = $request->validate([
            'facility' => 'required|string|max:255',
        ]);

        $facility = Fasilitas::create([
            'kos_id' => $kos_id,
            'facility' => $validated['facility'],
        ]);

        // ✅ Ambil ulang data yang baru dibuat agar respons lengkap
        $freshFacility = Fasilitas::find($facility->id);

        return response()->json([
            'message' => 'Facility added successfully',
            'data' => $freshFacility
        ], 201);
    }

    // ✅ Update fasilitas (hanya owner)
    public function update(Request $request, $id)
    {
        $user = JWTAuth::user();
        $facility = Fasilitas::findOrFail($id);
        $kos = Kos::findOrFail($facility->kos_id);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden, only owner can update this facility'], 403);
        }

        $validated = $request->validate([
            'facility' => 'required|string|max:255',
        ]);

        $facility->update([
            'facility' => $validated['facility'],
        ]);

        // ✅ Ambil ulang data terbaru
        $freshFacility = Fasilitas::find($facility->id);

        return response()->json([
            'message' => 'Facility updated successfully',
            'data' => $freshFacility
        ]);
    }

    // ✅ Hapus fasilitas dari kos (hanya owner)
    public function destroy($id)
    {
        $user = JWTAuth::user();
        $facility = Fasilitas::findOrFail($id);
        $kos = Kos::findOrFail($facility->kos_id);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden, only owner can delete this facility'], 403);
        }

        $facility->delete();

        return response()->json(['message' => 'Facility deleted successfully']);
    }
}
