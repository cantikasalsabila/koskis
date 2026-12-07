<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Menampilkan daftar booking berdasarkan role user (JWT Auth)
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'society') {
            // Untuk penyewa (society)
            $books = Book::with(['kos.images', 'kos.user'])
                ->where('user_id', $user->id)
                ->get();
        } elseif ($user->role === 'owner') {
            // Untuk pemilik kos
            $books = Book::with(['user', 'kos.images'])
                ->whereHas('kos', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->get();
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($books);
    }

    /**
     * Membuat booking baru (khusus society)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'society') {
            return response()->json(['message' => 'Only society can create a booking'], 403);
        }

        $request->validate([
            'kos_id'     => 'required|exists:kos,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
        ]);

        $book = Book::create([
            'user_id'    => $user->id,
            'kos_id'     => $request->kos_id,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'data'    => $book->load('kos.images'),
        ], 201);
    }

    /**
     * Update status booking (khusus owner)
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $book = Book::with('kos')->findOrFail($id);

        // Pastikan user yang login adalah owner dan pemilik kos
        if (
            $user->role !== 'owner' ||
            !$book->kos ||
            $book->kos->user_id !== $user->id
        ) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validasi status sesuai enum di database
        $request->validate([
            'status' => 'required|in:pending,accept,reject',
        ]);

        $book->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Booking status updated successfully',
            'data'    => $book->load(['kos.images', 'user']),
        ]);
    }

    /**
     * Menghapus booking (society bisa cancel miliknya)
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $book = Book::findOrFail($id);

        if ($user->role === 'society' && $book->user_id === $user->id) {
            $book->delete();
            return response()->json(['message' => 'Booking cancelled successfully']);
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }
}
