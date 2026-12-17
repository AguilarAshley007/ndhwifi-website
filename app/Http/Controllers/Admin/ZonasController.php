<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ZonasController extends Controller
{
    public function index(): View
    {
        $zonas = Zona::withCount('paquetes')->orderBy('posicion')->orderBy('id')->get();

        return view('admin.zonas.index', compact('zonas'));
    }

    public function create(): View
    {
        $nextPosition = (Zona::max('posicion') ?? 0) + 1;

        return view('admin.zonas.create', compact('nextPosition'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'posicion' => ['required', 'integer', 'min:1'],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'icono' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($data) {
            Zona::where('posicion', '>=', $data['posicion'])->increment('posicion');
            $data['slug'] = $this->slugDisponible($data['nombre']);
            $data['icono'] = $data['icono'] ?: 'bi bi-geo-alt';
            Zona::create($data);
        });

        return redirect()->route('zonas.index')->with('success', '¡Zona creada exitosamente!');
    }

    public function edit(Zona $zona): View
    {
        return view('admin.zonas.edit', compact('zona'));
    }

    public function update(Request $request, Zona $zona): RedirectResponse
    {
        $data = $request->validate([
            'posicion' => ['required', 'integer', 'min:1'],
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'icono' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($data, $zona) {
            if ($data['posicion'] < $zona->posicion) {
                Zona::where('id', '<>', $zona->id)
                    ->whereBetween('posicion', [$data['posicion'], $zona->posicion - 1])
                    ->increment('posicion');
            } elseif ($data['posicion'] > $zona->posicion) {
                Zona::where('id', '<>', $zona->id)
                    ->whereBetween('posicion', [$zona->posicion + 1, $data['posicion']])
                    ->decrement('posicion');
            }

            $data['slug'] = $this->slugDisponible($data['nombre'], $zona->id);
            $data['icono'] = $data['icono'] ?: 'bi bi-geo-alt';
            $zona->update($data);
        });

        return redirect()->route('zonas.index')->with('success', '¡Zona actualizada exitosamente!');
    }

    public function destroy(Zona $zona): RedirectResponse
    {
        DB::transaction(function () use ($zona) {
            $posicionEliminada = $zona->posicion;
            $zona->delete();
            Zona::where('posicion', '>', $posicionEliminada)->decrement('posicion');
        });

        return redirect()->route('zonas.index')->with('success', '¡Zona eliminada exitosamente!');
    }

    private function slugDisponible(string $nombre, ?int $exceptoId = null): string
    {
        $base = Str::slug($nombre) ?: 'zona';
        $slug = $base;
        $sufijo = 2;

        while (Zona::where('slug', $slug)
            ->when($exceptoId, fn ($query) => $query->where('id', '<>', $exceptoId))
            ->exists()) {
            $slug = $base.'-'.$sufijo++;
        }

        return $slug;
    }
}
