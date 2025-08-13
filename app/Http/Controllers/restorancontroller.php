<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class restorancontroller extends Controller
{
    public function index()
    {
        $Menus = Menu::all();
        return view('menu.index', compact('Menus'));
    }
    public function create()
    {
        return view('menu.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);
        Menu::create($request->all());
        return redirect()->route('menu.index')->with('success', 'Menu berhasil di tambahkan!');
    }
    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
        ]);
        $menu->update($request->all());
        return redirect()->route('menu.index')->with('success', 'Menu berhasil di perbarui!');
    }
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil di hapus!');
    }
}
