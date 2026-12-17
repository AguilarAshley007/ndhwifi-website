<?php

namespace App\Http\ViewComposers;
use App\Models\Paginas;
use Illuminate\Contracts\View\View;
use App\Models\Ajustes;

class MenuComposer
{
    public function compose(View $view){
        $menu = Paginas::all(["slug", "nombre"]);
        $ajustes = Ajustes::find(1);
        $view->with("menu", $menu)->with("ajustes", $ajustes);
    }
}