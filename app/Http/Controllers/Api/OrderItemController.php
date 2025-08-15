<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        return response()->json(OrderItem::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'menu_id' => 'required|exists:menus,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0'
        ]);

        $item = OrderItem::create($validated);

        return response()->json([
            'success' => true,
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = OrderItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Order item tidak ditemukan'], 404);
        }

        return response()->json($item, 200);
    }

    public function update(Request $request, $id)
    {
        $item = OrderItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Order item tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'jumlah' => 'sometimes|integer|min:1',
            'harga' => 'sometimes|numeric|min:0'
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'data' => $item
        ], 200);
    }

    public function destroy($id)
    {
        $item = OrderItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Order item tidak ditemukan'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Order item berhasil dihapus'], 200);
    }
}
