<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'Lista de vehículos',
            'data' => $vehicles
        ]);
    }

    public function index_all()
    {
        $vehicles = Vehicle::withTrashed()->select('id', 'placa', 'deleted_at')->get();

        return response()->json([
            'success' => true,
            'message' => 'Lista de vehículos sin paginar',
            'data' => $vehicles
        ]);
    }

    public function existePlaca(Request $request)
    {
        $request->validate([
            'placa' => 'required|string',
            'id' => 'nullable|integer'
        ]);

        $query = Vehicle::withTrashed()
            ->where('placa', $request->placa);

        if ($request->id) {
            $query->where('id', '!=', $request->id);
        }

        $exists = $query->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'exists' => $exists
            ]
        ]);
    }

    public function show(string $id)
    {
        $vehicle = Vehicle::with([
            'soats',
            'fines'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detalle del vehiculo con id: ' . $id,
            'data' =>  $vehicle
        ]);
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::with(['soats', 'fines'])->findOrFail($id);

        $validator = Validator::make($request->all(), [

            'placa' => [
                'required',
                'string',
                'min:6',
                'max:7',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('vehicles', 'placa')->ignore($vehicle->id)
            ],

            'tipo' => 'required|string',

        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'data' => $validator->errors()
            ], 422);
        }

        $vehicle->update($request->only([
            'placa',
            'tipo',
            'marca',
            'modelo',
            'anio',
            'gps',
            'numero_ejes',
            'capacidad_carga',
            'peso_seco',
            'estado_vehiculo',
            'observaciones'
        ]));

        $this->syncHasMany(
            $vehicle->soats(),
            $request->soats ?? [],
            ['fecha_vencimiento', 'estado']
        );

        $this->syncHasMany(
            $vehicle->fines(),
            $request->fines ?? [],
            ['descripcion', 'monto', 'pagada']
        );

        return response()->json([
            'success' => true,
            'message' => 'Vehículo actualizado correctamente',
            'data' => $vehicle->load(['soats', 'fines'])
        ]);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'placa' => [
                'required',
                'string',
                'min:6',
                'max:7',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('vehicles', 'placa')
            ],
            'tipo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'data' => $validator->errors()
            ], 422);
        }

        // 1️⃣ Crear vehículo principal
        $vehicle = Vehicle::create($request->only([
            'placa',
            'tipo',
            'marca',
            'modelo',
            'anio',
            'gps',
            'numero_ejes',
            'capacidad_carga',
            'peso_seco',
            'estado_vehiculo',
            'observaciones'
        ]));

        // 2️⃣ Crear relaciones (SOATs y Fines)
        $this->syncHasMany($vehicle->soats(), $request->soats ?? [], ['fecha_vencimiento', 'estado']);
        $this->syncHasMany($vehicle->fines(), $request->fines ?? [], ['descripcion', 'monto', 'pagada']);

        // 3️⃣ Respuesta
        return response()->json([
            'success' => true,
            'message' => 'Vehículo creado correctamente',
            'data' => $vehicle->load(['soats', 'fines'])
        ]);
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $placa = $vehicle->placa;
        $vehicle->delete(); // Esto hará soft delete

        return response()->json([
            'success' => true,
            'message' => 'Vehículo eliminado ' . $placa . ' correctamente'
        ]);
    }

    private function syncHasMany($relation, array $items, array $fields)
    {
        $existingIds = $relation->pluck('id')->toArray();
        $incomingIds = [];

        foreach ($items as $item) {

            $data = collect($item)->only($fields)->toArray();

            if (!empty($item['id'])) {

                $record = $relation->where('id', $item['id'])
                    ->first();

                if ($record) {
                    $record->update($data);
                    $incomingIds[] = $record->id;
                }
            } else {

                $created = $relation->create($data);
                $incomingIds[] = $created->id;
            }
        }

        $toDelete = array_diff($existingIds, $incomingIds);

        if (!empty($toDelete)) {
            $relation->whereIn('id', $toDelete)->delete();
        }
    }
}
