<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class KosController extends Controller
{
    // Semua user bisa lihat daftar kos
    public function index()
    {
        try {
            $kosList = Kos::with(['user', 'images', 'facilities'])->get();
            return response()->json($kosList, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch kos', 'error' => $e->getMessage()], 500);
        }
    }

    // Semua user bisa lihat detail kos
    public function show($id)
    {
        try {
            $kos = Kos::with(['user', 'images', 'facilities'])->findOrFail($id);
            return response()->json($kos, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Kos not found', 'error' => $e->getMessage()], 404);
        }
    }

    // Hanya owner bisa tambah kos
    public function store(Request $request)
    {
        $user = JWTAuth::user();

        if (!$user || $user->role !== 'owner') {
            return response()->json(['message' => 'Forbidden, only owner can add kos'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'price_per_month' => 'required|numeric',
            'gender' => 'required|in:male,female,all',
        ]);

        $kos = Kos::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'address' => $validated['address'],
            'price_per_month' => $validated['price_per_month'],
            'gender' => $validated['gender'],
        ]);

        return response()->json($kos, 201);
    }

    // Hanya owner bisa update kos miliknya
    public function update(Request $request, $id)
    {
        $user = JWTAuth::user();

        try {
            $kos = Kos::findOrFail($id);

            if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
                return response()->json(['message' => 'Forbidden, only owner can update this kos'], 403);
            }

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'address' => 'sometimes|string',
                'price_per_month' => 'sometimes|numeric',
                'gender' => 'sometimes|in:male,female,all',
            ]);

            $kos->update($validated);

            return response()->json($kos, 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Kos not found or update failed', 'error' => $e->getMessage()], 500);
        }
    }

    // Hanya owner bisa hapus kos miliknya
    public function destroy($id)
    {
        $user = JWTAuth::user();

        try {
            $kos = Kos::findOrFail($id);

            if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
                return response()->json(['message' => 'Forbidden, only owner can delete this kos'], 403);
            }

            $kos->delete();

            return response()->json(['message' => 'Kos deleted successfully'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Kos not found or delete failed', 'error' => $e->getMessage()], 500);
        }
    }
}
