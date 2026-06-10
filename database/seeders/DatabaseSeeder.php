<?php

namespace Database\Seeders;

use App\Models\Camiseta;
use App\Models\Cliente;
use App\Models\Talla;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tallas = collect(['S', 'M', 'L', 'XL'])->mapWithKeys(fn (string $nombre) => [
            $nombre => Talla::firstOrCreate(['nombre' => $nombre], ['descripcion' => 'Talla '.$nombre]),
        ]);

        $camisetaChile = Camiseta::firstOrCreate([
            'codigo_producto' => 'SCL2025L',
        ], [
            'titulo' => 'Camiseta Local 2025 - Seleccion Chilena',
            'club' => 'Seleccion Chilena',
            'pais' => 'Chile',
            'tipo' => 'Local',
            'color' => 'Rojo y Azul',
            'precio' => 45000,
            'precio_oferta' => 39990,
            'stock' => 35,
            'detalles' => 'Edicion aniversario 2025.',
        ]);

        $camisetaMadrid = Camiseta::firstOrCreate([
            'codigo_producto' => 'RMA2025V',
        ], [
            'titulo' => 'Camiseta Visita 2025 - Real Madrid',
            'club' => 'Real Madrid',
            'pais' => 'Espana',
            'tipo' => 'Visita',
            'color' => 'Negro y Dorado',
            'precio' => 52000,
            'precio_oferta' => null,
            'stock' => 20,
            'detalles' => 'Modelo internacional temporada 2025.',
        ]);

        $camisetaChile->tallas()->sync($tallas->only(['M', 'L', 'XL'])->pluck('id')->all());
        $camisetaMadrid->tallas()->sync($tallas->only(['S', 'M', 'L'])->pluck('id')->all());

        $noventa = Cliente::firstOrCreate([
            'rut_comercial' => '76086428-5',
        ], [
            'nombre_comercial' => '90minutos',
            'direccion' => 'Providencia, Santiago',
            'categoria' => 'Preferencial',
            'contacto_nombre' => 'Carolina Rojas',
            'contacto_email' => 'compras@90minutos.cl',
            'contacto_telefono' => '+56911112222',
            'porcentaje_oferta' => 15,
        ]);

        $tdeportes = Cliente::firstOrCreate([
            'rut_comercial' => '76123456-0',
        ], [
            'nombre_comercial' => 'tdeportes',
            'direccion' => 'La Serena, Coquimbo',
            'categoria' => 'Regular',
            'contacto_nombre' => 'Felipe Torres',
            'contacto_email' => 'compras@tdeportes.cl',
            'contacto_telefono' => '+56933334444',
            'porcentaje_oferta' => 0,
        ]);

        $noventa->camisetas()->sync([$camisetaChile->id, $camisetaMadrid->id]);
        $tdeportes->camisetas()->sync([$camisetaChile->id]);
    }
}
