<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paginas;
use Illuminate\Support\Str;

class PaginasController extends Controller
{
    public function index(){
        $paginas = Paginas::orderBy('posicion', 'asc')->get();
        return view('admin.paginas.index', compact('paginas'));
    }

    public function create(){
        return view('admin.paginas.create');
    }

    public function store(Request $request){
        $request->validate([
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $pagina = new Paginas();
        $pagina->fill($request->all());

        if($request->hasFile('imagen')){
            $imagen = $request->file('imagen');
            $nombreImagen = Str::slug($request->nombre).'.'.$imagen->guessExtension();
            $ruta = public_path("img/paginas/");
            if(!file_exists($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen->move($ruta, $nombreImagen);
            $pagina->imagen = $nombreImagen;
        }
        $pagina->slug = Str::slug($request->nombre);
        $pagina->save();
        return redirect('admin/paginas');
    }

    public function edit($id){
        $pagina = Paginas::findorFail($id);
        return view('admin.paginas.edit', compact('pagina'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        $pagina = Paginas::findorFail($id);
        $imagen_anterior = $pagina->imagen;
        $pagina->fill($request->all());
        if($request->hasFile('imagen')){
            $rutaAnterior = public_path("img/paginas/".$imagen_anterior);
            if($imagen_anterior && file_exists($rutaAnterior) && is_file($rutaAnterior)){
                unlink($rutaAnterior);
            }
            $imagen = $request->file('imagen');
            $nombreImagen = Str::slug($request->nombre).'.'.$imagen->guessExtension();
            $ruta = public_path("img/paginas/");
            if(!file_exists($ruta)){
                mkdir($ruta, 0755, true);
            }
            $imagen->move($ruta, $nombreImagen);
            $pagina->imagen = $nombreImagen;
        }
        $pagina->slug = Str::slug($request->nombre);
        $pagina->save();
        return redirect('admin/paginas');
    }

    public function destroy($id){
        $pagina = Paginas::findorFail($id);
        $rutaAnterior = public_path("img/paginas/".$pagina->imagen);
        if($pagina->imagen && file_exists($rutaAnterior) && is_file($rutaAnterior)){
            unlink($rutaAnterior);
        }
        $pagina->delete();
        return redirect('admin/paginas')->with('success', 'Imagen eliminada exitosamente.');;
    }  
}
