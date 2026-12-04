<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::all();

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
            'imagen' => 'required|string|max:255',
            'enlace' => 'nullable|string|max:255',
            'orden' => 'required|integer|min:0',
            'activo' => 'required|boolean',
        ]);

        Banner::create($validated);

        return redirect()
            ->route('banners.index')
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
            'imagen' => 'required|string|max:255',
            'enlace' => 'nullable|string|max:255',
            'orden' => 'required|integer|min:0',
            'activo' => 'required|boolean',
        ]);

        $banner->update($validated);

        return redirect()
            ->route('banners.index')
            ->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();

        return redirect()
            ->route('banners.index')
            ->with('success', 'Banner eliminado correctamente.');
    }
}
