<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Tampilkan semua review untuk kos tertentu
    public function index($kos_id)
    {
        $reviews = Review::with('user')
            ->where('kos_id', $kos_id)
            ->latest()
            ->get();

        return response()->json($reviews);
    }

    // Tambah review (hanya society)
    public function store(Request $request, $kos_id)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'kos_id'  => $kos_id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review added successfully',
            'data'    => $review
        ], 201);
    }

    // Update review (hanya milik sendiri)
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak boleh edit review orang lain'
            ], 403);
        }

        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $review->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Review berhasil diupdate',
            'review'  => $review
        ]);
    }

    // Hapus review (hanya milik sendiri)
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted']);
    }
}
