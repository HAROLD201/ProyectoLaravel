<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('orden')->paginate(10);

        return view('banners.index', compact('banners'));
    }

    public function create()
    {
        return view('banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'enlace' => 'nullable|string|max:255',
            'orden' => 'required|integer|min:0',
            'activo' => 'required|boolean',
        ]);

        $validated['imagen'] = $request->file('imagen')->store('banners', 'public');

        Banner::create($validated);

        return redirect()->route('banners.index')
            ->with('success', 'Banner creado correctamente.');
    }

    public function show(Banner $banner)
    {
        return view('banners.show', compact('banner'));
    }

    public function edit(Banner $banner)
    {
        return view('banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'enlace' => 'nullable|string|max:255',
            'orden' => 'required|integer|min:0',
            'activo' => 'required|boolean',
        ]);

        if ($request->hasFile('imagen')) {
            if ($banner->imagen) {
                Storage::disk('public')->delete($banner->imagen);
            }

            $validated['imagen'] = $request->file('imagen')->store('banners', 'public');
        } else {
            unset($validated['imagen']);
        }

        $banner->update($validated);

        return redirect()->route('banners.index')
            ->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->imagen) {
            Storage::disk('public')->delete($banner->imagen);
        }

        $banner->delete();

        return redirect()->route('banners.index')
            ->with('success', 'Banner eliminado correctamente.');
    }
}
