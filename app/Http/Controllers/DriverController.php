<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user')->paginate(5);

        return response()->json([
            'success' => true,
            'message' => 'Lista de conductores',
            'data' => $drivers
        ]);
    }

    public function index_all()
    {
        $drivers = Driver::withTrashed('user:id,name,email')
            ->get()
            ->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->user->name,
                    'deleted_at' => $driver->deleted_at
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Lista de conductores sin paginar',
            'data' => $drivers
        ]);
    }

    public function store(Request $request)
    {
        // ================= VALIDACIÓN =================
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'licencia' => 'required|string|max:255',
            'numero_licencia' => 'nullable|string|max:255',
            'vencimiento_licencia' => 'nullable|date',
            'estado_conductor' => 'required|in:Activo,Inactivo',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // ================= CREAR DRIVER =================
        $driver = Driver::create([
            'user_id' => $request->user_id,
            'licencia' => $request->licencia,
            'numero_licencia' => $request->numero_licencia,
            'vencimiento_licencia' => $request->vencimiento_licencia,
            'estado_conductor' => $request->estado_conductor,
        ]);

        // ================= RESPONSE =================
        return response()->json([
            'success' => true,
            'message' => 'Conductor creado correctamente',
            'data' => $driver->load('user')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        // ================= VALIDACIÓN =================
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'licencia' => 'required|string|max:255',
            'numero_licencia' => 'nullable|string|max:255',
            'vencimiento_licencia' => 'nullable|date',
            'estado_conductor' => 'required|in:Activo,Inactivo',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // ================= BUSCAR DRIVER =================
        $driver = Driver::findOrFail($id);

        // ================= ACTUALIZAR =================
        $driver->update([
            'user_id' => $request->user_id,
            'licencia' => $request->licencia,
            'numero_licencia' => $request->numero_licencia,
            'vencimiento_licencia' => $request->vencimiento_licencia,
            'estado_conductor' => $request->estado_conductor,
        ]);

        // ================= RESPONSE =================
        return response()->json([
            'success' => true,
            'message' => 'Conductor actualizado correctamente',
            'data' => $driver->load('user')
        ]);
    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $name = $driver->user->name;
        $driver->delete();

        return response()->json([
            'success' => true,
            'message' => '¡Conductor eliminado ' . $name . ' correctamente!'
        ]);
    }

    public function show($id)
    {
        $driver = Driver::with('user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detalle del conductor con id: ' . $id,
            'data' => $driver
        ]);
    }
}
