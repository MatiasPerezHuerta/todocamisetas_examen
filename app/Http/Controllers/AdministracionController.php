<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\Cliente;
use App\Models\Talla;
use Illuminate\Http\JsonResponse;
use Throwable;

class AdministracionController extends Controller
{
    public function estadisticas(): JsonResponse
    {
        try {
            return $this->successResponse([
                'total_camisetas' => Camiseta::count(),
                'camisetas_activas' => Camiseta::where('activo', true)->count(),
                'stock_total' => Camiseta::where('activo', true)->sum('stock'),
                'camisetas_con_oferta' => Camiseta::whereNotNull('precio_oferta')->where('activo', true)->count(),
                'total_clientes' => Cliente::count(),
                'clientes_activos' => Cliente::where('activo', true)->count(),
                'clientes_preferenciales' => Cliente::where('categoria', 'Preferencial')->where('activo', true)->count(),
                'total_tallas' => Talla::count(),
                'tallas_activas' => Talla::where('activo', true)->count(),
            ]);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible obtener estadisticas.', 500);
        }
    }
}
