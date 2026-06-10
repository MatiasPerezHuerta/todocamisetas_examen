<?php

namespace App\Http\Controllers;

use App\Models\Talla;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class TallaController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            return $this->successResponse(Talla::where('activo', true)->orderBy('nombre')->get());
        } catch (Throwable) {
            return $this->errorResponse('No fue posible listar las tallas.', 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), $this->rules());

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            return $this->successResponse(Talla::create($validator->validated()), 201);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible crear la talla.', 500);
        }
    }

    public function show(string $talla): JsonResponse
    {
        try {
            $model = Talla::with('camisetas')->find($talla);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }

            return $this->successResponse($model);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible obtener la talla.', 500);
        }
    }

    public function update(Request $request, string $talla): JsonResponse
    {
        try {
            $model = Talla::find($talla);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }

            $validator = Validator::make($request->all(), $this->rules($model->id, true));

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            $model->update($validator->validated());

            return $this->successResponse($model->fresh());
        } catch (Throwable) {
            return $this->errorResponse('No fue posible actualizar la talla.', 500);
        }
    }

    public function destroy(string $talla): JsonResponse
    {
        try {
            $model = Talla::find($talla);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Talla no encontrada.', 404);
            }

            if ($model->camisetas()->exists()) {
                return $this->errorResponse('No se puede eliminar una talla asociada a camisetas.', 409);
            }

            $model->update(['activo' => false]);

            return $this->successResponse(['message' => 'Talla desactivada exitosamente.']);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible eliminar la talla.', 500);
        }
    }

    private function rules(?string $tallaId = null, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return [
            'nombre' => [$required, 'string', 'max:20', Rule::unique('tallas', 'nombre')->ignore($tallaId)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
