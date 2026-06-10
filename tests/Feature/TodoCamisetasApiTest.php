<?php

namespace Tests\Feature;

use App\Models\Camiseta;
use App\Models\Cliente;
use App\Models\Talla;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoCamisetasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_precio_final_respeta_regla_de_cliente_y_oferta(): void
    {
        $preferencial = Cliente::create([
            'nombre_comercial' => '90minutos',
            'rut_comercial' => '76086428-5',
            'direccion' => 'Providencia, Santiago',
            'categoria' => 'Preferencial',
            'contacto_nombre' => 'Carolina Rojas',
            'contacto_email' => 'compras@90minutos.cl',
            'porcentaje_oferta' => 15,
        ]);

        $regular = Cliente::create([
            'nombre_comercial' => 'tdeportes',
            'rut_comercial' => '76123456-0',
            'direccion' => 'La Serena, Coquimbo',
            'categoria' => 'Regular',
            'contacto_nombre' => 'Felipe Torres',
            'contacto_email' => 'compras@tdeportes.cl',
            'porcentaje_oferta' => 0,
        ]);

        $conOferta = Camiseta::create([
            'titulo' => 'Camiseta Local 2025 - Seleccion Chilena',
            'club' => 'Seleccion Chilena',
            'pais' => 'Chile',
            'tipo' => 'Local',
            'color' => 'Rojo y Azul',
            'precio' => 45000,
            'precio_oferta' => 39990,
            'stock' => 35,
            'codigo_producto' => 'SCL2025L',
        ]);

        $sinOferta = Camiseta::create([
            'titulo' => 'Camiseta Visita 2025 - Real Madrid',
            'club' => 'Real Madrid',
            'pais' => 'Espana',
            'tipo' => 'Visita',
            'color' => 'Negro y Dorado',
            'precio' => 52000,
            'stock' => 20,
            'codigo_producto' => 'RMA2025V',
        ]);

        $this->getJson("/api/camisetas/{$conOferta->id}/precio-final?cliente_id={$preferencial->id}")
            ->assertOk()
            ->assertJsonPath('data.precio_final', 39990);

        $this->getJson("/api/camisetas/{$sinOferta->id}/precio-final?cliente_id={$preferencial->id}")
            ->assertOk()
            ->assertJsonPath('data.precio_final', 52000);

        $this->getJson("/api/camisetas/{$conOferta->id}/precio-final?cliente_id={$regular->id}")
            ->assertOk()
            ->assertJsonPath('data.precio_final', 45000);
    }

    public function test_no_permite_eliminar_cliente_con_camisetas_asociadas(): void
    {
        $cliente = Cliente::create([
            'nombre_comercial' => '90minutos',
            'rut_comercial' => '76086428-5',
            'direccion' => 'Providencia, Santiago',
            'categoria' => 'Preferencial',
            'contacto_nombre' => 'Carolina Rojas',
            'contacto_email' => 'compras@90minutos.cl',
            'porcentaje_oferta' => 15,
        ]);

        $camiseta = Camiseta::create([
            'titulo' => 'Camiseta Local 2025 - Seleccion Chilena',
            'club' => 'Seleccion Chilena',
            'pais' => 'Chile',
            'tipo' => 'Local',
            'color' => 'Rojo y Azul',
            'precio' => 45000,
            'precio_oferta' => 39990,
            'stock' => 35,
            'codigo_producto' => 'SCL2025L',
        ]);

        $cliente->camisetas()->sync([$camiseta->id]);

        $this->deleteJson("/api/clientes/{$cliente->id}")
            ->assertStatus(409)
            ->assertJsonPath('message', 'No se puede eliminar un cliente con camisetas asociadas.');
    }

    public function test_permite_sincronizar_tallas_de_una_camiseta(): void
    {
        $camiseta = Camiseta::create([
            'titulo' => 'Camiseta Local 2025 - Seleccion Chilena',
            'club' => 'Seleccion Chilena',
            'pais' => 'Chile',
            'tipo' => 'Local',
            'color' => 'Rojo y Azul',
            'precio' => 45000,
            'precio_oferta' => 39990,
            'stock' => 35,
            'codigo_producto' => 'SCL2025L',
        ]);

        $m = Talla::create(['nombre' => 'M', 'descripcion' => 'Talla M']);
        $l = Talla::create(['nombre' => 'L', 'descripcion' => 'Talla L']);

        $this->patchJson("/api/camisetas/{$camiseta->id}/tallas", [
            'tallas' => [$m->id, $l->id],
        ])->assertOk()
            ->assertJsonCount(2, 'data.tallas');

        $this->getJson("/api/camisetas/{$camiseta->id}/tallas")
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }
}
