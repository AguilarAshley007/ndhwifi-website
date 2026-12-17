<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Servicios;
use App\Models\Promociones;
use App\Models\Galeria;
use App\Models\Zona;

class FrontController extends Controller{

    public function index(){
        $servicios = Servicios::orderBy('posicion','asc')->get();
        return view('welcome', compact('servicios'));
    }

    public function servicios(){
        $servicios = Servicios::orderBy('posicion','asc')->get();
        return view('front.servicios', compact('servicios'));
    }

    public function planes(){
        $zonas = Zona::withCount('paquetes')->orderBy('posicion')->orderBy('id')->get();

        return view('front.planes', compact('zonas'));
    }

    public function zonaPlanes(string $slug){
        $zona = Zona::with('paquetes')->where('slug', $slug)->firstOrFail();

        return view('front.planes-zona', compact('zona'));
    }

    public function contratar(){
        return view('front.contratar');
    }

    public function nosotros(){
        return view('front.nosotros');
    }

    public function contacto(){
        return view('front.contacto');
    }

    public function galeria(){
        $imagenes = Galeria::orderBy('posicion','asc')->get();
        return view('front.galeria', compact('imagenes'));
    }
}