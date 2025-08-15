<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // GET: /menus
    public function index()
    {
        $menu = Menu::latest()->get();

        return response()->json([
            'success' => true,
            'data'    => $menu,
            'message' => 'List Menu',
        ], 200);
    }

    // POST: /menus
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string',
            'stok' => 'required|integer|min:0',
            'foto' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Simpan file foto ke storage/app/public/menus
        $path = $request->file('foto')->store('menus', 'public');
        $validated['foto'] = $path;

        $menu = Menu::create($validated);

        return response()->json([
            'success' => true,
            'data' => $menu
        ], 201);
    }

    

    // GET: /menus/{id}
    public function show($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        return response()->json($menu, 200);
    }

    // PUT/PATCH: /menus/{id}
    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);
    
        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }
    
        $validated = $request->validate([
            'nama_menu' => 'sometimes|string|max:255',
            'harga'     => 'sometimes|numeric|min:0',
            'kategori'  => 'sometimes|string|max:255',
            'stok'      => 'sometimes|integer|min:0',
            'foto'      => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);
    
        // Simpan foto kalau ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('menus', 'public');
        }
    
        $menu->fill($validated); // isi data yang diubah saja
        $menu->save();           // simpan perubahan
    
        return response()->json([
            'success' => true,
            'data'    => $menu,
            'message' => 'Menu berhasil diperbarui',
        ], 200);
    }
    

    // DELETE: /menus/{id}
    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        $menu->delete();

        return response()->json(['message' => 'Menu berhasil dihapus'], 200);
    }
}
