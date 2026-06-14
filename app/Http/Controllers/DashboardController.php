<?php

namespace App\Http\Controllers;

use App\Models\CarBody;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function info_cards()
    {
        $drivers_total = Driver::count();
        $drivers_activos = Driver::where('estado_conductor', 'Activo')->count();

        $vehicles_total = Vehicle::count();
        $vehicles_activos = Vehicle::where('estado_vehiculo', 'Activo')->count();

        $carbodies_total = CarBody::count();
        $carbodies_activos = CarBody::where('estado_carbody', 'Activo')->count();

        $trips_total = Trip::count();

        $trips_mes = Trip::whereMonth('fecha_carga', now()->month)
            ->whereYear('fecha_carga', now()->year)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'información de Cards obtenida correctamente',
            'data' => [
                [
                    'concepto' => 'Conductores',
                    'total' => $drivers_total,
                    'detalle' => "{$drivers_activos} activos",
                ],
                [
                    'concepto' => 'Vehículos',
                    'total' => $vehicles_total,
                    'detalle' => "{$vehicles_activos} activos",
                ],
                [
                    'concepto' => 'Carrocerías',
                    'total' => $carbodies_total,
                    'detalle' => "{$carbodies_activos} activos",
                ],
                [
                    'concepto' => 'Viajes',
                    'total' => $trips_total,
                    'detalle' => "{$trips_mes} viajes este mes de " . Str::ucfirst(now()->locale('es')->translatedFormat('F')),
                ]
            ]
        ]);
    }

    public function licencias_vencer()
    {
        $hoy = Carbon::today();

        $drivers = Driver::with('user')->whereDate('vencimiento_licencia', '<=', $hoy->copy()->addDays(30))->orderBy('vencimiento_licencia', 'asc')->get();
        $data = $drivers->map(function ($driver) {
            return [
                'conductor' => $driver->user->name,
                'licencia' => $driver->numero_licencia,
                'fecha_vencimiento' => $driver->vencimiento_licencia,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Licencias obtenidas correctamente',
            'data' => $data
        ]);
    }

    public function estado_viajes()
    {
        $trips = Trip::with(['driver', 'vehicle'])
            ->select('id', 'conductor_id', 'vehiculo_id', 'destino', 'fecha_carga', 'estado_viaje')
            ->whereIn('estado_viaje', ['EnRuta', 'Retrasado'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($trip) {
                return [
                    'id' => $trip->id,
                    'conductor' => $trip->driver->licencia ?? null,
                    'vehiculo' => $trip->vehicle->placa ?? null,
                    'destino' => $trip->destino,
                    'fecha' => $trip->fecha_carga,
                    'estado' => $trip->estado_viaje,
                ];
            })
            ->values(); // 🔥 evita los índices 1,4,5

        return response()->json([
            'success' => true,
            'message' => 'Listado de viajes obtenido correctamente',
            'data' => $trips
        ]);
    }

    public function estado_viajes_resumen()
    {
        $trips = Trip::selectRaw('estado_viaje, count(*) as total')
            ->groupBy('estado_viaje')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Estado de viajes obtenidos correctamente',
            'data' => $trips
        ]);
    }

    public function top_conductores()
    {
        $topConductores = Driver::withCount('trips')
            ->orderByDesc('trips_count')
            ->take(4)
            ->get();

        $maxViajes = $topConductores->max('trips_count');

        $data = $topConductores->map(function ($driver) use ($maxViajes) {

            return [
                'id' => $driver->id,
                'nombre' => $driver->nombre,
                'total_viajes' => $driver->trips_count,
                'porcentaje' => $maxViajes > 0
                    ? round(($driver->trips_count / $maxViajes) * 100, 2)
                    : 0
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
