<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class ComposerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        View::composer(['*'], 'App\Http\ViewComposers\MenuComposer');
    }
}
