<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Expenses;

class GastosController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_id' => 'required|integer',
            'type' => 'required|string|max:200',
            'description' => 'nullable|string|max:600',
            'amount' => 'required|numeric|default:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ]);
        }

        $gasto = Expenses::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $gasto
        ]);
    }

    public function show($id) {
        $gastos = Expenses::where('purchase_id', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $gastos
        ]);
    }

    public function update(Request $request, $id)
    {
        $gasto = Expenses::find($id);

        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|required|string|max:200',
            'description' => 'sometimes|nullable|string|max:600',
            'amount' => 'sometimes|required|numeric|default:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ]);
        }

        $gasto->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $gasto
        ]);
    }

    public function destroy($id)
    {
        $gasto = Expenses::find($id);
        $gasto->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Gasto eliminado correctamente'
        ]);
    }
}
