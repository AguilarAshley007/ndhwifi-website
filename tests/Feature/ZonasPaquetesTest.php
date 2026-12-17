<?php

namespace Tests\Feature;

use App\Models\Paquete;
use App\Models\User;
use App\Models\Zona;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZonasPaquetesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_zone_and_a_package_for_it(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('zonas.store'), [
            'posicion' => 1,
            'nombre' => 'Centro',
            'descripcion' => 'Cobertura del centro',
        ])->assertRedirect(route('zonas.index'));

        $zona = Zona::firstOrFail();
        $this->assertSame('bi bi-geo-alt', $zona->icono);

        $this->post(route('paquetes.store'), [
            'zona_id' => $zona->id,
            'posicion' => 1,
            'nombre' => 'Hogar 100',
            'megas' => 100,
            'precio' => '499.00',
            'caracteristicas' => "Instalación incluida\nSin límite de datos",
        ])->assertRedirect(route('paquetes.index'));

        $this->assertDatabaseHas('paquetes', [
            'zona_id' => $zona->id,
            'nombre' => 'Hogar 100',
            'megas' => 100,
            'precio' => '499.00',
        ]);
        $this->assertCount(1, $zona->paquetes);
    }

    public function test_moving_a_package_reorders_both_zones_and_deleting_a_zone_removes_its_packages(): void
    {
        $this->actingAs(User::factory()->create());
        $zonaOrigen = Zona::create([
            'posicion' => 1,
            'nombre' => 'Norte',
            'slug' => 'norte',
            'icono' => 'bi bi-geo-alt',
        ]);
        $zonaDestino = Zona::create([
            'posicion' => 2,
            'nombre' => 'Sur',
            'slug' => 'sur',
            'icono' => 'bi bi-geo-alt',
        ]);
        $primero = $zonaOrigen->paquetes()->create([
            'posicion' => 1,
            'nombre' => 'Plan inicial',
            'megas' => 50,
            'precio' => 300,
        ]);
        $segundo = $zonaOrigen->paquetes()->create([
            'posicion' => 2,
            'nombre' => 'Plan avanzado',
            'megas' => 100,
            'precio' => 500,
        ]);

        $this->put(route('paquetes.update', $primero), [
            'zona_id' => $zonaDestino->id,
            'posicion' => 1,
            'nombre' => $primero->nombre,
            'megas' => $primero->megas,
            'precio' => $primero->precio,
        ])->assertRedirect(route('paquetes.index'));

        $this->assertSame(1, $segundo->fresh()->posicion);
        $this->assertSame($zonaDestino->id, $primero->fresh()->zona_id);

        $this->delete(route('zonas.destroy', $zonaDestino))->assertRedirect(route('zonas.index'));
        $this->assertDatabaseMissing('paquetes', ['id' => $primero->id]);
    }
}
