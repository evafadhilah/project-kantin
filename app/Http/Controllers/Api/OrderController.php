<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            // kalau belum login dan mau kirim manual, user_id harus ada
            'user_id' => 'nullable|exists:users,id',
            'nama_pembeli' => 'required',
            'total_harga' => 'required|numeric',
            'status' => 'required'
        ]);

        $order = Order::create([
            // ambil dari auth kalau login, kalau tidak pakai yang dikirim manual
            'user_id' => auth()->check() ? auth()->id() : $request->user_id,
            'nama_pembeli' => $request->nama_pembeli,
            'total_harga' => $request->total_harga,
            'status' => $request->status,
        ]);

        return response()->json($order, 201);
    }

    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        return response()->json($order, 200);
    }

    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'total_harga' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:pending,proses,selesai',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'data' => $order
        ], 200);
    }

    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $order->delete();

        return response()->json(['message' => 'Order berhasil dihapus'], 200);
    }
}
