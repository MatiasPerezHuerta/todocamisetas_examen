<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class ClienteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Cliente::query()->where('activo', true);

            if ($request->filled('categoria')) {
                $query->where('categoria', $request->input('categoria'));
            }

            return $this->successResponse($query->orderBy('nombre_comercial')->paginate($this->perPage($request)));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible listar los clientes.', 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), $this->rules());

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            return $this->successResponse(Cliente::create($validator->validated()), 201);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible crear el cliente.', 500);
        }
    }

    public function show(string $cliente): JsonResponse
    {
        try {
            $model = Cliente::with('camisetas.tallas')->find($cliente);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            return $this->successResponse($model);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible obtener el cliente.', 500);
        }
    }

    public function update(Request $request, string $cliente): JsonResponse
    {
        try {
            $model = Cliente::find($cliente);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            $validator = Validator::make($request->all(), $this->rules($model->id, true));

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            $model->update($validator->validated());

            return $this->successResponse($model->fresh());
        } catch (Throwable) {
            return $this->errorResponse('No fue posible actualizar el cliente.', 500);
        }
    }

    public function destroy(string $cliente): JsonResponse
    {
        try {
            $model = Cliente::find($cliente);

            if (!$model || !$model->activo) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            if ($model->camisetas()->exists()) {
                return $this->errorResponse('No se puede eliminar un cliente con camisetas asociadas.', 409);
            }

            $model->update(['activo' => false]);

            return $this->successResponse(['message' => 'Cliente desactivado exitosamente.']);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible eliminar el cliente.', 500);
        }
    }

    public function camisetas(string $cliente): JsonResponse
    {
        try {
            $model = Cliente::where('activo', true)->find($cliente);

            if (!$model) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            $camisetas = $model->camisetas()
                ->with('tallas')
                ->where('activo', true)
                ->get()
                ->map(fn ($camiseta) => $camiseta->conPrecioFinal($model));

            return $this->successResponse($camisetas);
        } catch (Throwable) {
            return $this->errorResponse('No fue posible listar camisetas por cliente.', 500);
        }
    }

    public function sincronizarCamisetas(Request $request, string $cliente): JsonResponse
    {
        try {
            $model = Cliente::where('activo', true)->find($cliente);

            if (!$model) {
                return $this->errorResponse('Cliente no encontrado.', 404);
            }

            $validator = Validator::make($request->all(), [
                'camisetas' => ['required', 'array'],
                'camisetas.*' => ['uuid', 'exists:camisetas,id'],
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Los datos enviados no son validos.', 422, $validator->errors()->toArray());
            }

            DB::transaction(fn () => $model->camisetas()->sync($validator->validated()['camisetas']));

            return $this->successResponse($model->fresh()->load('camisetas.tallas'));
        } catch (Throwable) {
            return $this->errorResponse('No fue posible asociar camisetas al cliente.', 500);
        }
    }

    private function rules(?string $clienteId = null, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return [
            'nombre_comercial' => [$required, 'string', 'max:150'],
            'rut_comercial' => [$required, 'string', 'max:20', Rule::unique('clientes', 'rut_comercial')->ignore($clienteId), function ($attribute, $value, $fail) {
                if (!$this->rutValido($value)) {
                    $fail('El RUT comercial no es valido.');
                }
            }],
            'direccion' => [$required, 'string', 'max:255'],
            'categoria' => [$required, 'in:Regular,Preferencial'],
            'contacto_nombre' => [$required, 'string', 'max:120'],
            'contacto_email' => [$required, 'email', 'max:255'],
            'contacto_telefono' => ['nullable', 'string', 'max:20'],
            'porcentaje_oferta' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    private function rutValido(string $rut): bool
    {
        $rut = preg_replace('/[^0-9kK]/', '', $rut);

        if (!$rut || strlen($rut) < 2) {
            return false;
        }

        $dv = strtoupper(substr($rut, -1));
        $numero = substr($rut, 0, -1);
        $factor = 2;
        $suma = 0;

        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $suma += (int) $numero[$i] * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }

        $esperado = 11 - ($suma % 11);
        $esperado = $esperado === 11 ? '0' : ($esperado === 10 ? 'K' : (string) $esperado);

        return $dv === $esperado;
    }

    private function perPage(Request $request): int
    {
        return max(1, min((int) $request->integer('per_page', 15), 50));
    }
}
