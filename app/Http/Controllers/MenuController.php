<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function __construct()
    {
        
        $this->middleware(function ($request, $next) {
            $adminRoutes = ['create', 'store', 'edit', 'update', 'destroy', 'index'];

            if (in_array($request->route()->getActionMethod(), $adminRoutes)) {
                if (!Auth::check() || Auth::user()->role !== 'admin') {
                    abort(403, 'Akses ditolak. Hanya admin yang bisa mengelola menu.');
                }
            }

            return $next($request);
        });
    }
    public function show(Menu $menu)
    {
        return view('menus.show', compact('menu'));
    }
    public function index()
    {
        $menus = Menu::latest()->paginate(12);
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        return view('menus.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/menu'), $filename);
            $data['image'] = 'images/menu/' . $filename;
        }

        $data['slug'] = Str::slug($data['name']) . '-' . time();

        Menu::create($data);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image && file_exists(public_path($menu->image))) {
                @unlink(public_path($menu->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/menu'), $filename);
            $data['image'] = 'images/menu/' . $filename;
        }

        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && file_exists(public_path($menu->image))) {
            @unlink(public_path($menu->image));
        }

        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus');
    }
}
