<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::with(['vehicle:id,placa', 'driver.user:id,name', 'car_body:id,placa'])->paginate(20);

        $trips->getCollection()->transform(function ($trip) {
            return [
                'id' => $trip->id,
                'empresa' => $trip->empresa,
                'destino' => $trip->destino,
                'carga' => $trip->carga,
                'conductor' => $trip->driver?->user?->name,
                'vehiculo' => $trip->vehicle?->placa,
                'carroceria' => $trip->car_body?->placa,
                'monto_cobrar' => $trip->monto_cobrar,
                'estado_pago' => $trip->estado_pago,
                'fecha_carga' => $trip->fecha_carga,
                'estado_viaje' => $trip->estado_viaje,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Lista de viajes',
            'data' => $trips
        ]);
    }

    public function index_all()
    {
        $trips = Trip::with(['vehicle', 'driver.user', 'car_body', 'expenses'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Lista de viajes sin paginación',
            'data' => $trips
        ]);
    }

    public function show($id)
    {
        $trip = Trip::select([
            'id',
            'factura',
            'guia',
            'fecha_carga',
            'empresa',
            'contacto',
            'telefono',
            'ruc',
            'destino',
            'carga',
            'detalles',
            'permisos',
            'fecha_estimada_entrega',
            'monto_cobrar',
            'estado_pago',
            'fecha_pago',
            'conductor_id',
            'vehiculo_id',
            'carroceria_id',
            'created_at',
            'updated_at',
            'estado_viaje'
        ])
            ->with([
                'vehicle:id,placa,tipo,marca,modelo',
                'car_body:id,placa,capacidad,descripcion',
                'driver:id,user_id,licencia,numero_licencia',
                'driver.user:id,name,email',
                'expenses' // 👈 este sí completo como quieres
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detalle del viaje con id: ' . $id,
            'data' => $trip
        ]);
    }

    public function store(Request $request)
    {
        $trip = Trip::create($request->all());

        if ($request->has('expenses')) {
            foreach ($request->expenses as $expenseData) {
                $trip->expenses()->create($expenseData);
            }
        }

        $trip->load(['vehicle', 'driver.user', 'car_body', 'expenses']);

        return response()->json([
            'success' => true,
            'message' => 'Nuevo viaje creado',
            'data' => $trip
        ]);
    }

    public function update(Request $request, $id)
    {
        $trip = Trip::findOrFail($id);

        $trip->update($request->except('expenses'));

        if ($request->has('expenses')) {
            $expenses = collect($request->expenses);
            $incomingIds = $expenses->pluck('id')->filter()->toArray();
            $trip->expenses()->whereNotIn('id', $incomingIds)->delete();

            foreach ($expenses as $expenseData) {
                if (!empty($expenseData['id'])) {

                    // 🟡 actualizar existente
                    $trip->expenses()
                        ->where('id', $expenseData['id'])
                        ->update([
                            'descripcion' => $expenseData['descripcion'],
                            'precio' => $expenseData['precio'],
                        ]);
                } else {
                    // 🟢 crear nuevo
                    $trip->expenses()->create([
                        'descripcion' => $expenseData['descripcion'],
                        'precio' => $expenseData['precio'],
                    ]);
                }
            }
        }

        // 🔵 Recargar relaciones
        $trip->load(['vehicle', 'driver.user', 'car_body', 'expenses']);

        return response()->json([
            'success' => true,
            'message' => 'Viaje actualizado correctamente',
            'data' => $trip
        ]);
    }

    public function destroy($id)
    {
        $trip = Trip::findOrFail($id);
        $trip->delete(); // Esto hará soft delete

        return response()->json([
            'success' => true,
            'message' => 'Viaje ' . $id . ' eliminado correctamente'
        ]);
    }
}
