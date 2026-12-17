<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeria;

class GaleriaController extends Controller
{
    public function index(){
        $imagenes = Galeria::orderBy('posicion', 'asc')->get();
        return view('admin.galeria.index', compact('imagenes'));
    }

    public function create(){
        $posiciones = Galeria::pluck('posicion');
        return view('admin.galeria.create', compact('posiciones'));
    }

    public function store(Request $request){
        
        $request->validate([
            'posicion' => 'required|integer|min:1',
            'nombre' => 'required|string|max:30',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        Galeria::where('posicion', '>=', $request->posicion)->increment('posicion');

        $imagen = new Galeria($request->all());
        $imagen->posicion = $request->posicion;
        $imagen->nombre = $request->nombre;

        if($request->hasFile('imagen')){
            $file = $request->file('imagen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $ruta = public_path("/img/galeria/");
            $file->move($ruta, $filename);
            $imagen->imagen = $filename;
        }

        $imagen->save();

        return redirect('admin/galeria')->with('success', 'Imagen creada exitosamente.');
    }

    public function edit($id)
    {
        $posiciones = Galeria::pluck('posicion');
        $galeria = Galeria::findOrFail($id);
        return view('admin.galeria.edit', compact('galeria', 'posiciones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'posicion' => 'required|integer|min:1',
            'nombre' => 'required|string|max:30',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $galeria = Galeria::findOrFail($id);
        $posicionVieja = $galeria->posicion;
        $posicionNueva = $request->posicion;

        if ($posicionNueva != $posicionVieja) {
            if ($posicionNueva < $posicionVieja) {
                Galeria::whereBetween('posicion', [$posicionNueva, $posicionVieja - 1])
                ->increment('posicion');
            } else {
                Galeria::whereBetween('posicion', [$posicionVieja + 1, $posicionNueva])
                ->decrement('posicion');
            }
        }

        $galeria->posicion = $posicionNueva;
        $galeria->nombre = $request->nombre;

        $imagen_anterior = $galeria->imagen;
        $galeria->fill($request->all());

        if($request->hasFile('imagen')){
            $rutaAnterior = public_path("img/galeria/".$imagen_anterior);
            if($imagen_anterior && file_exists($rutaAnterior) && is_file($rutaAnterior)){
                unlink($rutaAnterior);
            }
            $file = $request->file('imagen');
            $filename = time() . '_' . $file->getClientOriginalName();
            $ruta = public_path("/img/galeria/");
            if (!file_exists($ruta)) {
                mkdir($ruta, 0755, true);
            }
            $file->move($ruta, $filename);
            $galeria->imagen = $filename;
        }
        $galeria->save();
        return redirect('admin/galeria')->with('success', 'Imagen actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $galeria = Galeria::findOrFail($id);
        $posicionEliminada = $galeria->posicion;
        $rutaImagen = public_path("img/galeria/".$galeria->imagen);
        if($galeria->imagen && file_exists($rutaImagen) && is_file($rutaImagen)){
            unlink($rutaImagen);
        }
        $galeria->delete();
        Galeria::where('posicion', '>', $posicionEliminada)->decrement('posicion');
        return redirect('admin/galeria')->with('success', 'Imagen eliminada exitosamente.');
    }
}
