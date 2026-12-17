<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ajustes;
use Illuminate\Support\Str;

class AjustesController extends Controller
{
    public function index()
    {
        $ajustes = Ajustes::find(1);
        return view('admin.ajustes.index', compact('ajustes'));
    }

    public function update(Request $request, $id){
    $request->validate([
        'titulo' => 'required|string|max:20',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'nombre' => 'required|string|max:20',
        'slogan' => 'required|string|max:50',
        'descripcion' => 'nullable|string|max:200',
        'direccion' => 'required|string|max:100',
        'horario' => 'required|string|max:100',
        'telefono_1' => 'required|string|max:20',
        'telefono_2' => 'required|string|max:20',
        'email' => 'required|email|max:35',
        'favicon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'facebook' => 'nullable|url|max:100',
        'instagram' => 'nullable|url|max:100',
    ]);

    $ajustes = Ajustes::findOrFail($id);
    $ruta = public_path('img/ajustes/');

    if ($request->hasFile('logo')) {

        if ($ajustes->logo && file_exists($ruta.$ajustes->logo)) {
            unlink($ruta.$ajustes->logo);
        }

        $logo = $request->file('logo');
        $nombreLogo = 'logo-'.time().'.'.$logo->guessExtension();
        $logo->move($ruta, $nombreLogo);

        $ajustes->logo = $nombreLogo;
    }

    if ($request->hasFile('favicon')) {

        if ($ajustes->favicon && file_exists($ruta.$ajustes->favicon)) {
            unlink($ruta.$ajustes->favicon);
        }

        $favicon = $request->file('favicon');
        $nombreFavicon = 'favicon-'.time().'.'.$favicon->guessExtension();
        $favicon->move($ruta, $nombreFavicon);

        $ajustes->favicon = $nombreFavicon;
    }

    $ajustes->fill($request->except(['logo','favicon']));
    $ajustes->save();

    return redirect()->back()->with('success','¡Ajustes actualizados correctamente!');
    }
}
