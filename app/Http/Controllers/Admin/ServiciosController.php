<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Servicios;
use Illuminate\Support\Str;

class ServiciosController extends Controller
{
    public function index(){
        $servicios = Servicios::orderBy('posicion', 'asc')->get();
        return view('admin.servicios.index', compact('servicios'));
    }

    public function create(){
        $posiciones = Servicios::pluck('posicion');
        return view('admin.servicios.create', compact('posiciones'));
    }

    public function store(Request $request){
        $request->validate([
            'posicion' => 'required|integer|min:1',
            'nombre' => 'required|string|max:30',
            'descripcion' => 'required|max:200',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'elementos' => 'required|string|max:300'
        ]);

        Servicios::where('posicion', '>=', $request->posicion)->increment('posicion');

        $servicio = new Servicios();
        $servicio->fill($request->all());
        $servicio->posicion = $request->posicion;

        if($request->hasFile('imagen')){
            $imagen = $request->file('imagen');
            $nombreImagen = Str::slug($request->nombre).'.'.$imagen->guessExtension();
            $ruta = public_path("img/servicios/");
            if(!file_exists($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen->move($ruta, $nombreImagen);
            $servicio->imagen = $nombreImagen;
        }
        $servicio->slug = Str::slug($request->nombre);
        $servicio->save();
        return redirect('admin/servicios')->with('success', '¡Servicio creado exitosamente!');
    }

    public function edit($id){
        $posiciones = Servicios::pluck('posicion');
        $servicio = Servicios::findorFail($id);
        return view('admin.servicios.edit', compact('servicio', 'posiciones'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'posicion' => 'required|integer|min:1',
            'nombre' => 'required|string|max:30', 
            'descripcion' => 'required|max:200',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'elementos' => 'required|string|max:300'
        ]);
        $servicio = Servicios::findorFail($id);
        $posicionAnterior = $servicio->posicion;
        $posicionNueva = $request->posicion;

        if ($posicionNueva != $posicionAnterior) {
            if ($posicionNueva < $posicionAnterior) {
                Servicios::whereBetween('posicion', [$posicionNueva, $posicionAnterior - 1])->increment('posicion');
            } else {
                Servicios::whereBetween('posicion', [$posicionAnterior + 1, $posicionNueva])->decrement('posicion');
            }
        }

        $servicio->fill($request->all());
        $servicio->posicion = $posicionNueva;

        $imagen_anterior = $servicio->imagen;
        
        if($request->hasFile('imagen')){
            $rutaAnterior = public_path("img/servicios/".$imagen_anterior);
            if($imagen_anterior && file_exists($rutaAnterior) && is_file($rutaAnterior)){
                unlink($rutaAnterior);
            }
            $imagen = $request->file('imagen');
            $nombreImagen = Str::slug($request->nombre).'.'.$imagen->guessExtension();
            $ruta = public_path("img/servicios/");
            if(!file_exists($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen->move($ruta, $nombreImagen);
            $servicio->imagen = $nombreImagen;
        }
        $servicio->slug = Str::slug($request->nombre);
        $servicio->save();
        return redirect('admin/servicios')->with('success', '¡Servicio actualizado exitosamente!');
    }

    public function destroy($id){
        $servicio = Servicios::findorFail($id);
        $posicionEliminada = $servicio->posicion;
        $rutaAnterior = public_path("img/servicios/".$servicio->imagen);
        if($servicio->imagen && file_exists($rutaAnterior) && is_file($rutaAnterior)){
            unlink($rutaAnterior);
        }
        $servicio->delete();
        Servicios::where('posicion', '>', $posicionEliminada)->decrement('posicion');
        return redirect('admin/servicios')->with('success', '¡Servicio eliminado exitosamente!');
    }
}
