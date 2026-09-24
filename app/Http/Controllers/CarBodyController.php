<?php

namespace App\Http\Controllers;

use App\Models\CarBody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CarBodyController extends Controller
{
    public function index()
    {
        $carBodies = CarBody::paginate(3);

        return response()->json([
            'success' => true,
            'message' => 'Lista de carrocerías con paginación',
            'data' => $carBodies
        ]);
    }

    public function index_all()
    {
        $carBodies = CarBody::withTrashed()->select('id', 'placa', 'deleted_at')->get();

        return response()->json([
            'success' => true,
            'message' => 'Lista de carrocerías sin paginar',
            'data' => $carBodies
        ]);
    }

    public function existePlaca(Request $request)
    {
        $request->validate([
            'placa' => 'required|string',
            'id' => 'nullable|integer'
        ]);

        $query = CarBody::withTrashed()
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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'placa' => [
                'required',
                'string',
                'min:6',
                'max:7',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('car_bodies', 'placa') // 🔥 incluye soft deletes
            ],
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $imagenPath = null;

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('car_bodies', 'public');
        }

        $carBody = CarBody::create([
            'placa' => $request->placa,
            'capacidad' => $request->capacidad,
            'descripcion' => $request->descripcion,
            'estado_carbody' => $request->estado_carbody,
            'imagen' => $imagenPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Carrocería creada correctamente',
            'data' => $carBody
        ]);
    }

    public function update(Request $request, $id)
    {
        $carBody = CarBody::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'placa' => [
                'required',
                'string',
                'min:6',
                'max:7',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('car_bodies', 'placa')->ignore($carBody->id)
            ]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        $carBody->update($request->only([
            'placa',
            'capacidad',
            'descripcion',
            'estado_carbody'
        ]));

        return response()->json([
            'success' => true,
            'message' => "Carrocería {$id} actualizada correctamente",
            'data' => $carBody->fresh()
        ]);
    }

    public function show($id)
    {
        $carBody = CarBody::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detalle de la carrocería',
            'data' => $carBody
        ]);
    }

    public function destroy($id)
    {
        $carBody = CarBody::findOrFail($id);
        $placa = $carBody->placa;
        $carBody->delete();

        return response()->json([
            'success' => true,
            'message' => '¡Carrocería con placa ' . $placa . ' eliminada correctamente!'
        ]);
    }
}
