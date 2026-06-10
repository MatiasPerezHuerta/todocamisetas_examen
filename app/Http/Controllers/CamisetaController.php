<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class CamisetaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Camiseta::with('tallas')->where('activo', true);

            foreach (['club', 'pais', 'tipo'] as $filter) {
                if ($request->filled($filter)) {
                    $query->where($filter, $request->input($filter));
                }
            }

            if ($request->filled('talla')) {
                $query->whereHas('tallas', fn ($q) => $q->where('nombre', $request->input('talla')));
            }

            return $this->successResponse($query->orderBy('club')->paginate($this->perPage($request)));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible listar las camisetas.', 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), $this->rules());

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            $data = $validator->validated();
            $tallas = $data['tallas'] ?? [];
            unset($data['tallas']);

            $camiseta = DB::transaction(function () use ($data, $tallas) {
                $camiseta = Camiseta::create($data);
                $camiseta->tallas()->sync($tallas);

                return $camiseta;
            });

            return $this->successResponse($camiseta->load('tallas'), 201);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible crear la camiseta.', 500);
        }
    }

    public function show(Request $request, string $camiseta): JsonResponse
    {
        try {
            $model = Camiseta::with('tallas')->find($camiseta);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $cliente = null;
            if ($request->filled('cliente_id')) {
                $cliente = Cliente::where('activo', true)->find($request->input('cliente_id'));

                if (!$cliente) {
                    return $this->errorResponse('Cliente no encontrado.', 404);
                }
            }

            return $this->successResponse($model->conPrecioFinal($cliente));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible obtener la camiseta.', 500);
        }
    }

    public function update(Request $request, string $camiseta): JsonResponse
    {
        try {
            $model = Camiseta::find($camiseta);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), $this->rules($model->id, true));

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            $data = $validator->validated();
            $tallas = $data['tallas'] ?? null;
            unset($data['tallas']);

            DB::transaction(function () use ($model, $data, $tallas) {
                $model->update($data);

                if (is_array($tallas)) {
                    $model->tallas()->sync($tallas);
                }
            });

            return $this->successResponse($model->fresh()->load('tallas'));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible actualizar la camiseta.', 500);
        }
    }

    public function listarTallas(string $camiseta): JsonResponse
    {
        try {
            $model = Camiseta::with('tallas')->where('activo', true)->find($camiseta);

            if (!$model) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            return $this->successResponse($model->tallas);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible listar tallas de la camiseta.', 500);
        }
    }

    public function sincronizarTallas(Request $request, string $camiseta): JsonResponse
    {
        try {
            $model = Camiseta::where('activo', true)->find($camiseta);

            if (!$model) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), [
                'tallas' => ['required', 'array'],
                'tallas.*' => ['uuid', 'exists:tallas,id'],
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            DB::transaction(fn () => $model->tallas()->sync($validator->validated()['tallas']));

            return $this->successResponse($model->fresh()->load('tallas'));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible asociar tallas a la camiseta.', 500);
        }
    }

    public function destroy(string $camiseta): JsonResponse
    {
        try {
            $model = Camiseta::find($camiseta);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            $model->update(['activo' => false]);

            return $this->successResponse(['message' => 'Camiseta desactivada exitosamente.']);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible eliminar la camiseta.', 500);
        }
    }

    public function precioFinal(Request $request, string $camiseta): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'cliente_id' => ['required', 'uuid', 'exists:clientes,id'],
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            $model = Camiseta::with('tallas')->where('activo', true)->find($camiseta);
            $cliente = Cliente::where('activo', true)->find($request->input('cliente_id'));

            if (!$model) {
                return $this->errorResponse('Camiseta no encontrada.', 404);
            }

            if (!$cliente) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            return $this->successResponse($model->conPrecioFinal($cliente));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible calcular el precio final.', 500);
        }
    }

    private function rules(?string $camisetaId = null, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return [
            'titulo' => [$required, 'string', 'max:255'],
            'club' => [$required, 'string', 'max:150'],
            'pais' => [$required, 'string', 'max:100'],
            'tipo' => [$required, 'string', 'max:100'],
            'color' => [$required, 'string', 'max:100'],
            'precio' => [$required, 'integer', 'min:1'],
            'precio_oferta' => ['nullable', 'integer', 'min:1', 'lte:precio'],
            'stock' => [$required, 'integer', 'min:0'],
            'detalles' => ['nullable', 'string'],
            'codigo_producto' => [$required, 'string', 'max:60', Rule::unique('camisetas', 'codigo_producto')->ignore($camisetaId)],
            'tallas' => ['nullable', 'array'],
            'tallas.*' => ['uuid', 'exists:tallas,id'],
        ];
    }

    private function perPage(Request $request): int
    {
        return max(1, min((int) $request->integer('per_page', 15), 50));
    }
}
