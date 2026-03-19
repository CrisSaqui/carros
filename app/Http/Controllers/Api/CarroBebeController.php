<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarroBebe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CarroBebeController extends Controller
{
    public function index()
    {
        $carrosBebe = CarroBebe::all();

        $data = [
            'carrosBebe' => $carrosBebe,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Marca' => 'required|max:255',
            'Modelo' => 'required|max:255',
            'Color' => 'required|max:255',
            'Tipo' => 'required|max:255',
            'sku' => 'required|max:255|unique:carros_bebe,sku',
            'Precio' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $carroBebe = CarroBebe::create([
            'Marca' => $request->Marca,
            'Modelo' => $request->Modelo,
            'Color' => $request->Color,
            'Tipo' => $request->Tipo,
            'sku' => $request->sku,
            'Precio' => $request->Precio,
        ]);

        if (!$carroBebe) {
            $data = [
                'message' => 'Error al crear el carro de bebe',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }

        $data = [
            'carroBebe' => $carroBebe,
            'status' => 201,
        ];

        return response()->json($data, 201);
    }

    public function show($id)
    {
        $carroBebe = CarroBebe::find($id);

        if (!$carroBebe) {
            $data = [
                'message' => 'Carro de bebe no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $data = [
            'carroBebe' => $carroBebe,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    public function destroy($id)
    {
        $carroBebe = CarroBebe::find($id);

        if (!$carroBebe) {
            $data = [
                'message' => 'Carro de bebe no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $carroBebe->delete();

        $data = [
            'message' => 'Carro de bebe eliminado',
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    public function update(Request $request, $id)
    {
        $carroBebe = CarroBebe::find($id);

        if (!$carroBebe) {
            $data = [
                'message' => 'Carro de bebe no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'Marca' => 'required|max:255',
            'Modelo' => 'required|max:255',
            'Color' => 'required|max:255',
            'Tipo' => 'required|max:255',
            'sku' => 'required|max:255|unique:carros_bebe,sku,' . $id,
            'Precio' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        $carroBebe->Marca = $request->Marca;
        $carroBebe->Modelo = $request->Modelo;
        $carroBebe->Color = $request->Color;
        $carroBebe->Tipo = $request->Tipo;
        $carroBebe->sku = $request->sku;
        $carroBebe->Precio = $request->Precio;

        $carroBebe->save();

        $data = [
            'message' => 'Carro de bebe actualizado',
            'carroBebe' => $carroBebe,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }

    public function updatePartial(Request $request, $id)
    {
        $carroBebe = CarroBebe::find($id);

        if (!$carroBebe) {
            $data = [
                'message' => 'Carro de bebe no encontrado',
                'status' => 404,
            ];

            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'Marca' => 'sometimes|required|max:255',
            'Modelo' => 'sometimes|required|max:255',
            'Color' => 'sometimes|required|max:255',
            'Tipo' => 'sometimes|required|max:255',
            'sku' => 'sometimes|required|max:255|unique:carros_bebe,sku,' . $id,
            'Precio' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400,
            ];

            return response()->json($data, 400);
        }

        if ($request->has('Marca')) {
            $carroBebe->Marca = $request->Marca;
        }

        if ($request->has('Modelo')) {
            $carroBebe->Modelo = $request->Modelo;
        }

        if ($request->has('Color')) {
            $carroBebe->Color = $request->Color;
        }

        if ($request->has('Tipo')) {
            $carroBebe->Tipo = $request->Tipo;
        }

        if ($request->has('sku')) {
            $carroBebe->sku = $request->sku;
        }

        if ($request->has('Precio')) {
            $carroBebe->Precio = $request->Precio;
        }

        $carroBebe->save();

        $data = [
            'message' => 'Carro de bebe actualizado',
            'carroBebe' => $carroBebe,
            'status' => 200,
        ];

        return response()->json($data, 200);
    }
}
