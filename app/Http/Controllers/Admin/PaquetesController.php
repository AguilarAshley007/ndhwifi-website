<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paquete;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaquetesController extends Controller
{
    public function index(): View
    {
        $paquetes = Paquete::with('zona')->orderBy('zona_id')->orderBy('posicion')->orderBy('id')->get();

        return view('admin.paquetes.index', compact('paquetes'));
    }

    public function create(): View
    {
        $zonas = Zona::orderBy('posicion')->orderBy('id')->get();
        $selectedZonaId = $zonas->first()?->id;
        $nextPosition = $selectedZonaId
            ? (Paquete::where('zona_id', $selectedZonaId)->max('posicion') ?? 0) + 1
            : 1;

        return view('admin.paquetes.create', compact('zonas', 'nextPosition', 'selectedZonaId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data) {
            Paquete::where('zona_id', $data['zona_id'])
                ->where('posicion', '>=', $data['posicion'])
                ->increment('posicion');
            Paquete::create($data);
        });

        return redirect()->route('paquetes.index')->with('success', '¡Paquete creado exitosamente!');
    }

    public function edit(Paquete $paquete): View
    {
        $zonas = Zona::orderBy('posicion')->orderBy('id')->get();
        $selectedZonaId = $paquete->zona_id;

        return view('admin.paquetes.edit', compact('paquete', 'zonas', 'selectedZonaId'));
    }

    public function update(Request $request, Paquete $paquete): RedirectResponse
    {
        $data = $this->validatedData($request);
        $zonaAnteriorId = (int) $paquete->zona_id;
        $posicionAnterior = $paquete->posicion;
        $zonaNuevaId = (int) $data['zona_id'];
        $data['zona_id'] = $zonaNuevaId;

        DB::transaction(function () use ($data, $paquete, $zonaAnteriorId, $zonaNuevaId, $posicionAnterior) {
            if ($zonaNuevaId === $zonaAnteriorId) {
                if ($data['posicion'] < $posicionAnterior) {
                    Paquete::where('zona_id', $zonaAnteriorId)
                        ->where('id', '<>', $paquete->id)
                        ->whereBetween('posicion', [$data['posicion'], $posicionAnterior - 1])
                        ->increment('posicion');
                } elseif ($data['posicion'] > $posicionAnterior) {
                    Paquete::where('zona_id', $zonaAnteriorId)
                        ->where('id', '<>', $paquete->id)
                        ->whereBetween('posicion', [$posicionAnterior + 1, $data['posicion']])
                        ->decrement('posicion');
                }
            } else {
                Paquete::where('zona_id', $zonaAnteriorId)
                    ->where('posicion', '>', $posicionAnterior)
                    ->decrement('posicion');
                Paquete::where('zona_id', $data['zona_id'])
                    ->where('posicion', '>=', $data['posicion'])
                    ->increment('posicion');
            }

            $paquete->update($data);
        });

        return redirect()->route('paquetes.index')->with('success', '¡Paquete actualizado exitosamente!');
    }

    public function destroy(Paquete $paquete): RedirectResponse
    {
        DB::transaction(function () use ($paquete) {
            $zonaId = $paquete->zona_id;
            $posicionEliminada = $paquete->posicion;
            $paquete->delete();
            Paquete::where('zona_id', $zonaId)
                ->where('posicion', '>', $posicionEliminada)
                ->decrement('posicion');
        });

        return redirect()->route('paquetes.index')->with('success', '¡Paquete eliminado exitosamente!');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'zona_id' => ['required', 'integer', 'exists:zonas,id'],
            'posicion' => ['required', 'integer', 'min:1'],
            'nombre' => ['required', 'string', 'max:100'],
            'megas' => ['required', 'integer', 'min:1'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'caracteristicas' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
